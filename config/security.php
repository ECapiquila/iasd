<?php
return [
    'csrf_token_name' => '_token',
    'session_name' => 'iasd_session',
    'rate_limit' => [
        'enabled' => true,
        'attempts' => 10,
        'decay' => 60,
    ],
    'allowed_uploads' => [
        'image' => ['jpg','jpeg','png','gif'],
        'video' => ['mp4','mov','avi'],
        'audio' => ['mp3','wav'],
        'document' => ['pdf'],
    ],
    'max_upload_size' => 5242880,
];
