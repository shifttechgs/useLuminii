<?php

namespace App\Support;

/**
 * Articles (guides) for the Resources menu. Each body is a Blade view at
 * resources/views/articles/posts/{slug}.blade.php; newest first.
 *
 * Copy rules: practical advice only, no invented statistics or customer stories.
 */
class Articles
{
    public static function all(): array
    {
        return [
            'write-a-quote-that-gets-accepted' => [
                'title'    => 'How to write a quote that gets accepted',
                'excerpt'  => 'Most quotes are lost before the client reads the price. Seven habits that make a quote easy to say yes to.',
                'topic'    => 'Quoting',
                'icon'     => 'ph-file-text',
                'date'     => '2026-12-03',
                'minutes'  => 5,
            ],
            'reply-to-enquiries-first' => [
                'title'    => 'Why the first reply usually wins the job',
                'excerpt'  => 'Clients ask three businesses and book the one that answers. How to reply fast without living on your phone.',
                'topic'    => 'Enquiries',
                'icon'     => 'ph-chat-circle-text',
                'date'     => '2026-12-03',
                'minutes'  => 4,
            ],
            'get-paid-faster' => [
                'title'    => 'Get paid faster: six invoicing habits',
                'excerpt'  => 'Late payment is rarely about money. It is usually about friction. Six habits that shorten the wait.',
                'topic'    => 'Invoicing',
                'icon'     => 'ph-receipt',
                'date'     => '2026-12-03',
                'minutes'  => 5,
            ],
            'keep-records-as-you-go' => [
                'title'    => 'Keep your business records as you go, not at tax time',
                'excerpt'  => 'A shoebox of slips costs you more than an evening. A simple routine for expenses and records that holds up.',
                'topic'    => 'Expenses',
                'icon'     => 'ph-wallet',
                'date'     => '2026-12-03',
                'minutes'  => 4,
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        return static::all()[$slug] ?? null;
    }
}
