<?php

declare(strict_types=1);

namespace BlackCat\Automation\Tasks;

use BlackCat\Automation\Runner\ExecutionContext;
use RuntimeException;

final class ShellTask implements TaskHandler
{
    /**
     * @param array<string,mixed> $config
     */
    public function handle(array $config, ExecutionContext $context): array
    {
        if (!$context->config()->allowShell()) {
            throw new RuntimeException('Shell tasks disabled by configuration');
        }

        $command = (string) ($config['command'] ?? '');
        if ($command === '') {
            throw new RuntimeException('Shell task requires command');
        }

        $context->log(sprintf('Shell exec (dry-run) %s', $command));
        $context->metrics()->increment('task_shell_exec_total');

        return [
            'status' => 'dry-run',
            'command' => $command,
        ];
    }
}
