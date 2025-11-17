<?php

declare(strict_types=1);

namespace BlackCat\Automation\Runner;

use BlackCat\Automation\Playbook\Playbook;
use BlackCat\Automation\Support\ValueInterpolator;
use BlackCat\Automation\Tasks\TaskRegistry;
use RuntimeException;

final class AutomationRunner
{
    private TaskRegistry $tasks;

    public function __construct(TaskRegistry $tasks)
    {
        $this->tasks = $tasks;
    }

    /**
     * @param array<string,mixed> $vars
     */
    public function run(Playbook $playbook, ExecutionContext $context, array $vars = []): array
    {
        $variables = array_merge($context->variables(), $vars);
        $context->log(sprintf('Starting playbook %s (%s)', $playbook->id(), $playbook->name()));

        $results = [];

        foreach ($playbook->steps() as $step) {
            $context->log(sprintf('Executing step %s (%s)', $step['id'], $step['type']));
            $handler = $this->tasks->get($step['type'], $context);
            if ($handler === null) {
                throw new RuntimeException('Unknown step type: ' . $step['type']);
            }

            $config = ValueInterpolator::interpolateArray($step['config'] ?? [], $variables);
            $results[$step['id']] = $handler->handle($config, $context);
        }

        $context->log(sprintf('Finished playbook %s', $playbook->id()));

        return $results;
    }
}
