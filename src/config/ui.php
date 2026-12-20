<?php

return [
    'files_disk' => env('UI_FILES_DISK', 'public'),
    'add_cache_buster' => env('UI_ADD_CACHE_BUSTER', false),

    /**
     * Dev mode: publishes example routes, views and migrations
     * from the examples/ directory. Never enable in production.
     */
    'dev_examples' => env('UI_DEV_EXAMPLES', false),
];