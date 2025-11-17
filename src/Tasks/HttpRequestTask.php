<?php

declare(strict_types=1);

namespace BlackCat\Automation\Tasks;

use BlackCat\Automation\Runner\ExecutionContext;
use RuntimeException;

final class HttpRequestTask implements TaskHandler
{
    /**
     * @param array<string,mixed> $config
     */
    public function handle(array $config, ExecutionContext $context): array
    {
        if (!$context->config()->allowHttp()) {
            throw new RuntimeException('HTTP tasks disabled by configuration');
        }

        $method = strtoupper((string) ($config['method'] ?? 'GET'));
        $url = (string) ($config['url'] ?? '');
        $body = $config['body'] ?? null;
        $headers = (array) ($config['headers'] ?? []);

        $context->log(sprintf('HTTP %s %s (stubbed)', $method, $url));
        $context->metrics()->increment('task_http_request_total');

        // Stage 1 implementation is dry-run; we only provide a signed preview.
        return [
            'status' => 'stubbed',
            'method' => $method,
            'url' => $url,
            'headers' => $headers,
            'body_preview' => is_scalar($body) ? substr((string) $body, 0, 512) : null,
        ];
    }
}
