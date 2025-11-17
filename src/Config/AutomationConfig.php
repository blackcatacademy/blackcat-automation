<?php

declare(strict_types=1);

namespace BlackCat\Automation\Config;

use InvalidArgumentException;

final class AutomationConfig
{
    private string $basePath;
    private string $playbooksPath;
    private bool $allowShell;
    private bool $allowHttp;
    private array $secrets;
    private array $defaultContext;

    private function __construct(
        string $basePath,
        string $playbooksPath,
        bool $allowShell,
        bool $allowHttp,
        array $secrets,
        array $defaultContext
    ) {
        $this->basePath = $basePath;
        $this->playbooksPath = $playbooksPath;
        $this->allowShell = $allowShell;
        $this->allowHttp = $allowHttp;
        $this->secrets = $secrets;
        $this->defaultContext = $defaultContext;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Automation config file not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $data = match ($ext) {
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'php' => require $path,
            'yaml', 'yml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$path}"),
        };

        if (!is_array($data)) {
            throw new InvalidArgumentException("Automation config must yield array payload: {$path}");
        }

        return self::fromArray($data, dirname($path));
    }

    public static function fromArray(array $data, string $basePath): self
    {
        $resolver = new SecretsResolver($data['secrets'] ?? []);

        $playbooksPath = $data['playbooks_path'] ?? ($basePath . '/playbooks');
        $allowShell = (bool) ($data['tasks']['allow_shell'] ?? false);
        $allowHttp = (bool) ($data['tasks']['allow_http'] ?? true);
        $defaultContext = $data['context'] ?? [];

        return new self(
            $basePath,
            $playbooksPath,
            $allowShell,
            $allowHttp,
            $resolver->resolveAll(),
            $defaultContext
        );
    }

    public function basePath(): string
    {
        return $this->basePath;
    }

    public function playbooksPath(): string
    {
        return $this->playbooksPath;
    }

    public function allowShell(): bool
    {
        return $this->allowShell;
    }

    public function allowHttp(): bool
    {
        return $this->allowHttp;
    }

    public function secrets(): array
    {
        return $this->secrets;
    }

    public function defaultContext(): array
    {
        return $this->defaultContext;
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('yaml extension is required to parse configuration');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML in {$path}");
        }

        return $parsed;
    }
}
