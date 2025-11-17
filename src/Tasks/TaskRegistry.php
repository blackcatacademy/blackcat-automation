<?php

declare(strict_types=1);

namespace BlackCat\Automation\Tasks;

use BlackCat\Automation\Runner\ExecutionContext;

final class TaskRegistry
{
    /**
     * @var array<string, callable(ExecutionContext):TaskHandler>
     */
    private array $factories = [];

    public function __construct()
    {
        // Register core factories lazily to avoid constructing unused dependencies.
        $this->factories = [
            'http.request' => static fn () => new HttpRequestTask(),
            'shell.exec' => static fn () => new ShellTask(),
            'message.emit' => static fn () => new MessageTask(),
        ];
    }

    public function register(string $type, callable $factory): void
    {
        $this->factories[$type] = $factory;
    }

    public function get(string $type, ExecutionContext $context): ?TaskHandler
    {
        if (!isset($this->factories[$type])) {
            return null;
        }

        $factory = $this->factories[$type];

        return $factory($context);
    }
}
