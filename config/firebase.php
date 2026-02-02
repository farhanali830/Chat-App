<?php

return [
    'credentials' => [
        'file' => base_path(env('FIREBASE_CREDENTIALS', 'storage/app/firebase-credentials.json')),
    ],
    'project_id' => env('FIREBASE_PROJECT_ID'),
];
