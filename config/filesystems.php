<?php

return [
    'default' => 'local',
    'disks' => [
        'local' => ['driver' => 'local', 'root' => storage_path('app/private'), 'throw' => true],
        'article_images' => ['driver' => 'local', 'root' => storage_path('app/article-images'), 'throw' => true],
    ],
];
