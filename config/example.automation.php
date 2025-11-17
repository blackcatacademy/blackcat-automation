<?php

declare(strict_types=1);

return [
    'playbooks_path' => __DIR__ . '/../playbooks',
    'tasks' => [
        'allow_shell' => false,
        'allow_http' => true,
    ],
    'secrets' => [
        'slack_webhook' => '${env:SLACK_WEBHOOK}',
    ],
    'context' => [
        'tenant' => 'demo',
        'environment' => 'local',
    ],
];
