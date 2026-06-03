<?php

if (! function_exists('post_categories')) {
    function post_categories(): array
    {
        return [
            'announcement' => 'Announcement',
            'event'        => 'Event',
            'lost_found'   => 'Lost & Found',
            'academic'     => 'Academic',
            'general'      => 'General',
        ];
    }
}

if (! function_exists('category_label')) {
    function category_label(string $slug): string
    {
        return post_categories()[$slug] ?? 'General';
    }
}

if (! function_exists('category_badge_class')) {
    function category_badge_class(string $slug): string
    {
        return 'badge badge-' . preg_replace('/[^a-z_]/', '', $slug);
    }
}

if (! function_exists('post_excerpt')) {
    function post_excerpt(string $body, int $length = 140): string
    {
        $text = strip_tags($body);
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length) . '…';
    }
}

if (! function_exists('category_stripe_class')) {
    function category_stripe_class(string $slug): string
    {
        $slug = preg_replace('/[^a-z_]/', '', $slug);

        return 'notice-card--' . ($slug !== '' ? $slug : 'general');
    }
}

if (! function_exists('format_notice_date')) {
    function format_notice_date(?string $datetime): string
    {
        if ($datetime === null || $datetime === '') {
            return '';
        }

        $ts = strtotime($datetime);
        if ($ts === false) {
            return $datetime;
        }

        $today    = strtotime('today');
        $yesterday = strtotime('yesterday');

        if ($ts >= $today) {
            return 'Today at ' . date('g:i A', $ts);
        }
        if ($ts >= $yesterday) {
            return 'Yesterday at ' . date('g:i A', $ts);
        }

        return date('M j, Y · g:i A', $ts);
    }
}
