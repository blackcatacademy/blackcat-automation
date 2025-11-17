<?php

declare(strict_types=1);

return [
    'id' => 'onboard-tenant',
    'name' => 'New Tenant Onboarding',
    'description' => 'Creates baseline configuration, emits audit message, and notifies stakeholders.',
    'tags' => ['tenant', 'governance'],
    'steps' => [
        [
            'id' => 'emit.start',
            'type' => 'message.emit',
            'config' => [
                'channel' => 'governance.audit',
                'payload' => [
                    'event' => 'tenant_onboarding_started',
                    'tenant' => '${tenant}',
                ],
            ],
        ],
        [
            'id' => 'http.seed',
            'type' => 'http.request',
            'config' => [
                'method' => 'POST',
                'url' => 'https://api.internal/config/bootstrap',
                'headers' => [
                    'X-Env' => '${environment}',
                ],
                'body' => [
                    'tenant' => '${tenant}',
                    'profile' => 'standard',
                ],
            ],
        ],
    ],
];
