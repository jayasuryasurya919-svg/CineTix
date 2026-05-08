<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cache Optimization Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for optimized caching strategies throughout the application.
    |
    */

    // TTL in seconds for different cache types
    'ttl' => [
        'events' => 300,           // 5 minutes
        'jadwals' => 60,           // 1 minute (frequently changing)
        'bookings' => 60,          // 1 minute
        'user_bookings' => 120,    // 2 minutes
        'stats' => 3600,           // 1 hour
        'venues' => 1800,          // 30 minutes
        'search_results' => 180,   // 3 minutes
    ],

    // Cache tags for grouped invalidation
    'tags' => [
        'events' => ['events', 'public'],
        'jadwals' => ['jadwals', 'schedules', 'public'],
        'bookings' => ['bookings', 'private'],
        'users' => ['users', 'private'],
        'stats' => ['stats', 'admin'],
    ],

    // Query cache settings
    'query_cache' => [
        'enabled' => true,
        'ttl' => 60,
        'prefix' => 'query_',
    ],

    // View fragment cache
    'view_cache' => [
        'enabled' => true,
        'ttl' => 3600,
    ],

    // Remember lock settings for race condition prevention
    'lock' => [
        'enabled' => true,
        'timeout' => 10,           // seconds to wait for lock
        'sleep' => 100,          // milliseconds between attempts
    ],
];
