<?php

return [
    // An empty address hides the topic box and stops the sync.
    'url' => rtrim((string) env('ARTICLE_ENGINE_URL', ''), '/'),
    'token' => (string) env('ARTICLE_ENGINE_TOKEN', ''),
];
