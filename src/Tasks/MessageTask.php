<?php

declare(strict_types=1);

namespace BlackCat\Automation\Tasks;

use BlackCat\Automation\Runner\ExecutionContext;

final class MessageTask implements TaskHandler
{
    /**
     * @param array<string,mixed> $config
     */
    public function handle(array $config, ExecutionContext $context): array
    {
        $channel = (string) ($config['channel'] ?? 'default');
        $payload = $config['payload'] ?? [];

        $context->log(sprintf('Emit message channel=%s', $channel));
        $context->metrics()->increment('task_message_emit_total');

        return [
            'status' => 'queued',
            'channel' => $channel,
            'payload' => $payload,
        ];
    }
}
