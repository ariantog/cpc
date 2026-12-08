<?php

return [
    'webhook' => [
        'timestamp_skew_seconds' => (int) env('RACE_WEBHOOK_TIMESTAMP_SKEW', 60),
        'dedupe_seconds' => (int) env('RACE_WEBHOOK_DEDUPE_SECONDS', 4),
        'signature_header' => 'X-Race-Signature',
        'timestamp_header' => 'X-Race-Timestamp',
        'key_id_header' => 'X-Race-Key-Id',
    ],
    'leaderboard_poll_seconds' => (int) env('RACE_LEADERBOARD_POLL_SECONDS', 3),
];