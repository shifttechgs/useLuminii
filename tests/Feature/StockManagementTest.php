<?php

namespace Tests\Feature;

use App\Filament\Resources\JobResource;
use App\Filament\Resources\StockItemResource;
use App\Models\BusinessSetup;
use App\Models\Job;
use App\Models\JobItem;
use App\Models\Notification;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use App\Support\CurrentBusiness;
use App\Support\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        CurrentBusiness::set(null);
        $this->owner = $this->makeUser('BUS-A', 'owner@a.test');
        $this->actingAs($this->owner);
    }

    protected function tearDown(): void
    {
        CurrentBusiness::set(null);
        parent::tearDown();
    }

    private function makeUser(string $businessId, string $email): User
    {
        return User::allBusinesses()->create([
            'business_id' => $businessId, 'name' => $email, 'email' => $email,
            'password' => bcrypt('password-for-tests'), 'role' => 'Admin', 'is_active' => true,
        ]);
    }

    private function item(float $onHand = 10, ?float $reorder = null): StockItem
    {
        $item = StockItem::create(['name' => 'Copper pipe 15mm', 'unit' => 'metre', 'unit_cost' => 40, 'sell_price' => 65, 'reorder_level' => $reorder]);
        StockService::move($item, $onHand, 'received', null, 'Opening stock');
        return $item->fresh();
    }

    private function job(string $status = 'InProgress'): Job
    {
        return Job::create(['job_title' => 'Geyser install', 'client_id' => 'CLI-1', 'job_status' => $status, 'job_date_time' => now()]);
    }

    private function line(Job $job, StockItem $item, int $qty): JobItem
    {
        return JobItem::create(['job_id' => $job->job_id, 'stock_item_id' => $item->id, 'description' => $item->name, 'quantity' => $qty, 'unit_price' => 65]);
    }

    public function test_stock_comes_off_only_when_the_job_is_completed(): void
    {
        $item = $this->item(10);
        $job = $this->job();
        $this->line($job, $item, 3);

        $this->assertEquals(10, (float) $item->fresh()->quantity_on_hand);

        $job->update(['job_status' => 'Completed']);
        $this->assertEquals(7, (float) $item->fresh()->quantity_on_hand);

        // saving the completed job again doesn't take it twice
        $job->update(['job_title' => 'Geyser install, done']);
        StockService::syncJob($job);
        $this->assertEquals(7, (float) $item->fresh()->quantity_on_hand);
    }

    public function test_reopening_or_cancelling_a_completed_job_puts_stock_back(): void
    {
        $item = $this->item(10);
        $job = $this->job('Completed');
        $this->line($job, $item, 4);
        $this->assertEquals(6, (float) $item->fresh()->quantity_on_hand);

        $job->update(['job_status' => 'Cancelled']);
        $this->assertEquals(10, (float) $item->fresh()->quantity_on_hand);
    }

    public function test_editing_a_completed_line_posts_only_the_difference(): void
    {
        $item = $this->item(10);
        $other = StockItem::create(['name' => 'Elbow 15mm', 'unit' => 'each', 'unit_cost' => 5]);
        StockService::move($other, 20, 'received');
        $job = $this->job('Completed');
        $line = $this->line($job, $item, 2);

        $line->update(['quantity' => 5]);
        $this->assertEquals(5, (float) $item->fresh()->quantity_on_hand);

        $line->update(['quantity' => 1]);
        $this->assertEquals(9, (float) $item->fresh()->quantity_on_hand);

        // switching the line to another item returns the first and takes the second
        $line->update(['stock_item_id' => $other->id]);
        $this->assertEquals(10, (float) $item->fresh()->quantity_on_hand);
        $this->assertEquals(19, (float) $other->fresh()->quantity_on_hand);

        $line->delete();
        $this->assertEquals(20, (float) $other->fresh()->quantity_on_hand);
    }

    public function test_every_change_is_logged_with_the_balance(): void
    {
        $item = $this->item(10);
        StockService::adjust($item, 'received', 5, 'Supplier invoice 123');
        StockService::adjust($item, 'used', 2, 'Damaged');
        StockService::adjust($item, 'correction', 12, 'Monthly count');

        $this->assertEquals(12, (float) $item->fresh()->quantity_on_hand);
        $this->assertSame(
            [['received', 10.0, 10.0], ['received', 5.0, 15.0], ['used', -2.0, 13.0], ['correction', -1.0, 12.0]],
            StockMovement::where('stock_item_id', $item->id)->orderBy('id')->get()
                ->map(fn ($m) => [$m->type, (float) $m->quantity, (float) $m->balance_after])->all()
        );
    }

    public function test_dropping_to_the_reorder_level_notifies_once(): void
    {
        $item = $this->item(10, 3);
        $job = $this->job('Completed');
        $this->line($job, $item, 7);   // 10 -> 3: at the reorder level
        StockService::adjust($item, 'used', 1);   // still low: no second alert

        $alerts = Notification::where('title', 'like', 'Low stock:%')->get();
        $this->assertCount(1, $alerts);
        $this->assertSame('BUS-A', $alerts->first()->business_id);
    }

    public function test_stock_is_business_plan_only(): void
    {
        $this->assertTrue(Plan::hasStock());
        $this->get(StockItemResource::getUrl('index'))->assertOk();

        BusinessSetup::current()->forceFill(['plan' => 'core'])->save();
        $this->assertFalse(Plan::hasStock());
        $this->get(StockItemResource::getUrl('index'))->assertForbidden();
    }

    public function test_one_business_cannot_see_anothers_stock(): void
    {
        $item = $this->item(10);
        $this->actingAs($this->makeUser('BUS-B', 'owner@b.test'));

        $this->assertNull(StockItem::find($item->id));
        $this->get(StockItemResource::getUrl('edit', ['record' => $item->id]))->assertNotFound();
    }
    public function test_job_form_and_stock_screens_render(): void
    {
        $item = $this->item(10);
        $this->get(StockItemResource::getUrl('create'))->assertOk();
        $this->get(StockItemResource::getUrl('edit', ['record' => $item->id]))->assertOk()->assertSee('Adjust stock');
        $this->get(JobResource::getUrl('create'))->assertOk()->assertSee('From stock');
    }
}
