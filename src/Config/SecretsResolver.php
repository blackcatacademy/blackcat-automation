<?php

declare(strict_types=1);

namespace BlackCat\Automation\Config;

final class SecretsResolver
{
    /**
     * @var array<string,mixed>
     */
    private array $definitions;

    /**
     * @param array<string,mixed> $definitions
     */
    public function __construct(array $definitions)
    {
        $this->definitions = $definitions;
    }

    /**
     * @return array<string,mixed>
     */
    public function resolveAll(): array
    {
        $resolved = [];

        foreach ($this->definitions as $key => $value) {
            $resolved[$key] = $this->resolve((string) $value);
        }

        return $resolved;
    }

    public function resolve(string $value): string
    {
        if (preg_match('/^\\$\\{env:([^}]+)}/', $value, $match) === 1) {
            return (string) getenv($match[1]);
        }

        if (preg_match('/^\\$\\{file:(.+)}/', $value, $match) === 1) {
            $path = $match[1];

            return trim((string) @file_get_contents($path));
        }

        return $value;
    }
}
