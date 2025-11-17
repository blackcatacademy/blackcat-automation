<?php

declare(strict_types=1);

namespace BlackCat\Automation\Playbook;

use InvalidArgumentException;

final class PlaybookRepository
{
    private string $directory;
    private PlaybookValidator $validator;

    public function __construct(string $directory, ?PlaybookValidator $validator = null)
    {
        $this->directory = $directory;
        $this->validator = $validator ?? new PlaybookValidator();
    }

    /**
     * @return Playbook[]
     */
    public function all(): array
    {
        if (!is_dir($this->directory)) {
            return [];
        }

        $playbooks = [];
        $files = glob($this->directory . '/*.{' . implode(',', ['yml', 'yaml', 'json', 'php']) . '}', GLOB_BRACE) ?: [];

        foreach ($files as $file) {
            $playbook = $this->loadFromFile($file);
            $playbooks[$playbook->id()] = $playbook;
        }

        ksort($playbooks);

        return array_values($playbooks);
    }

    public function get(string $id): Playbook
    {
        $file = $this->directory . '/' . $id;
        foreach (['.yml', '.yaml', '.json', '.php'] as $ext) {
            if (is_file($file . $ext)) {
                return $this->loadFromFile($file . $ext);
            }
        }

        throw new InvalidArgumentException("Playbook {$id} not found in {$this->directory}");
    }

    private function loadFromFile(string $path): Playbook
    {
        $payload = $this->parseFile($path);
        $this->validator->assertValid($payload, $path);

        return new Playbook(
            $payload['id'],
            $payload['name'],
            $payload['description'] ?? '',
            $payload['steps'],
            $payload['tags'] ?? []
        );
    }

    /**
     * @return array<string,mixed>
     */
    private function parseFile(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $data = match ($ext) {
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'php' => require $path,
            'yaml', 'yml' => $this->parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported playbook format: {$path}"),
        };

        if (!is_array($data)) {
            throw new InvalidArgumentException("Playbook file must return array: {$path}");
        }

        return $data;
    }

    private function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('yaml extension is required to read playbooks');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML in {$path}");
        }

        return $parsed;
    }
}
