<?php

declare(strict_types=1);

namespace BlackCat\Automation\Tasks;

use BlackCat\Automation\Runner\ExecutionContext;

interface TaskHandler
{
    /**
     * @param array<string,mixed> $config
     * @return array<string,mixed>
     */
    public function handle(array $config, ExecutionContext $context): array;
}
