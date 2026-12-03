<?php

namespace App\Services;

use App\Models\Job;
use App\Models\JobItem;
use App\Models\Scopes\BusinessScope;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

/**
 * Every change to a stock level goes through here, so it is logged as a movement.
 *
 * Jobs: a job line linked to a stock item takes its quantity off stock while the job is
 * Completed. job_items.stock_deducted records what has been taken, so editing the line,
 * changing its stock item, reopening or cancelling the job, or deleting the line posts
 * only the difference and never double-counts.
 */
class StockService
{
    /**
     * Change a stock level by $quantity (+ in, - out) and log it.
     */
    public static function move(StockItem $item, float $quantity, string $type, ?string $jobId = null, ?string $note = null): ?StockMovement
    {
        if (round($quantity, 2) == 0.0) {
            return null;
        }

        return DB::transaction(function () use ($item, $quantity, $type, $jobId, $note) {
            // re-read under a row lock so two jobs completing together can't lose an update
            $locked = StockItem::withoutGlobalScope(BusinessScope::class)->withTrashed()
                ->lockForUpdate()->findOrFail($item->id);

            $wasLow = $locked->isLow();
            $locked->quantity_on_hand = round((float) $locked->quantity_on_hand + $quantity, 2);
            $locked->save();

            $movement = StockMovement::create([
                'business_id'   => $locked->business_id,
                'stock_item_id' => $locked->id,
                'type'          => $type,
                'quantity'      => round($quantity, 2),
                'balance_after' => $locked->quantity_on_hand,
                'job_id'        => $jobId,
                'user_id'       => auth()->id(),
                'note'          => $note,
            ]);

            if (! $wasLow && $locked->isLow()) {
                NotificationService::notify(
                    "Low stock: {$locked->name}",
                    "{$locked->quantity_on_hand} {$locked->unit} left (reorder at {$locked->reorder_level}).",
                    'warning',
                    'heroicon-o-archive-box',
                    '/useluminii/stock-items',
                    null,
                    $locked->business_id,
                );
            }

            $item->setRawAttributes($locked->getAttributes(), true);

            return $movement;
        });
    }

    /**
     * A manual adjustment from the stock screen.
     *   received:   add $quantity
     *   used:       take $quantity off (breakage, own use, write-off)
     *   correction: set the level to $quantity after a physical count
     */
    public static function adjust(StockItem $item, string $type, float $quantity, ?string $note = null): ?StockMovement
    {
        $delta = match ($type) {
            'received'   => abs($quantity),
            'used'       => -abs($quantity),
            'correction' => $quantity - (float) $item->fresh()->quantity_on_hand,
            default      => throw new \InvalidArgumentException("Unknown stock adjustment: {$type}"),
        };

        return static::move($item, $delta, $type, null, $note);
    }

    /** Bring one job line's stock deduction in line with its job. */
    public static function syncItem(JobItem $line): void
    {
        $job = Job::withoutGlobalScope(BusinessScope::class)->withTrashed()->where('job_id', $line->job_id)->first();
        $deducted = (float) $line->stock_deducted;

        // the line moved to a different stock item: give back what the old one lost
        $originalItemId = $line->getOriginal('stock_item_id');
        if ($deducted > 0 && $originalItemId && (int) $originalItemId !== (int) $line->stock_item_id) {
            if ($old = StockItem::withoutGlobalScope(BusinessScope::class)->withTrashed()->find($originalItemId)) {
                static::move($old, $deducted, 'job_return', $line->job_id, 'Line changed on job');
            }
            $deducted = 0;
        }

        $target = ($line->stock_item_id && $job && $job->job_status === 'Completed') ? (float) $line->quantity : 0.0;
        $diff = round($target - $deducted, 2);

        if ($diff != 0.0 && $line->stock_item_id) {
            $item = StockItem::withoutGlobalScope(BusinessScope::class)->withTrashed()->find($line->stock_item_id);
            if ($item) {
                static::move($item, -$diff, $diff > 0 ? 'job' : 'job_return', $line->job_id,
                    $diff > 0 ? ($job?->job_title ?: null) : 'Job reopened, cancelled or line reduced');
                $deducted = $target;
            }
        }

        if ((float) $line->stock_deducted !== $deducted) {
            $line->stock_deducted = $deducted;
            $line->saveQuietly();
        }
    }

    /** A job line was deleted: put back anything it took. */
    public static function releaseItem(JobItem $line): void
    {
        $deducted = (float) $line->stock_deducted;
        $itemId = $line->getOriginal('stock_item_id') ?: $line->stock_item_id;
        if ($deducted > 0 && $itemId
            && ($item = StockItem::withoutGlobalScope(BusinessScope::class)->withTrashed()->find($itemId))) {
            static::move($item, $deducted, 'job_return', $line->job_id, 'Line removed from job');
        }
    }

    /** The job's status changed: re-check every line. */
    public static function syncJob(Job $job): void
    {
        JobItem::where('job_id', $job->job_id)->get()->each(fn (JobItem $line) => static::syncItem($line));
    }
}
