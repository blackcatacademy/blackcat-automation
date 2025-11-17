<?php

declare(strict_types=1);

namespace BlackCat\Automation\Playbook;

use InvalidArgumentException;

final class PlaybookValidator
{
    /**
     * @param array<string,mixed> $payload
     */
    public function assertValid(array $payload, string $context = ''): void
    {
        foreach (['id', 'name', 'steps'] as $required) {
            if (!array_key_exists($required, $payload)) {
                throw new InvalidArgumentException("Playbook missing {$required} in {$context}");
            }
        }

        if (!is_array($payload['steps'])) {
            throw new InvalidArgumentException("Playbook steps must be array in {$context}");
        }

        foreach ($payload['steps'] as $index => $step) {
            if (!is_array($step)) {
                throw new InvalidArgumentException("Playbook step {$index} invalid in {$context}");
            }
            foreach (['id', 'type'] as $required) {
                if (!array_key_exists($required, $step)) {
                    throw new InvalidArgumentException("Step {$index} missing {$required} in {$context}");
                }
            }
        }
    }
}
