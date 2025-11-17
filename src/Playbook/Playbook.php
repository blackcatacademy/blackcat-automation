<?php

declare(strict_types=1);

namespace BlackCat\Automation\Playbook;

final class Playbook
{
    private string $id;
    private string $name;
    private string $description;
    /**
     * @var array<int,array<string,mixed>>
     */
    private array $steps;
    /**
     * @var string[]
     */
    private array $tags;

    /**
     * @param array<int,array<string,mixed>> $steps
     * @param string[] $tags
     */
    public function __construct(string $id, string $name, string $description, array $steps, array $tags = [])
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->steps = $steps;
        $this->tags = $tags;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function steps(): array
    {
        return $this->steps;
    }

    /**
     * @return string[]
     */
    public function tags(): array
    {
        return $this->tags;
    }
}
