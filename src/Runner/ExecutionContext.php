<?php

declare(strict_types=1);

namespace BlackCat\Automation\Runner;

use BlackCat\Automation\Config\AutomationConfig;
use BlackCat\Automation\Telemetry\MetricsCollector;

final class ExecutionContext
{
    private AutomationConfig $config;
    private MetricsCollector $metrics;
    /**
     * @var callable(string):void
     */
    private $logger;
    /**
     * @var array<string,mixed>
     */
    private array $variables;

    /**
     * @param callable(string):void|null $logger
     * @param array<string,mixed> $variables
     */
    public function __construct(
        AutomationConfig $config,
        MetricsCollector $metrics,
        ?callable $logger = null,
        array $variables = []
    ) {
        $this->config = $config;
        $this->metrics = $metrics;
        $this->logger = $logger ?? static function (string $message): void {
            fwrite(STDERR, $message . PHP_EOL);
        };
        $this->variables = $variables;
    }

    public function config(): AutomationConfig
    {
        return $this->config;
    }

    public function metrics(): MetricsCollector
    {
        return $this->metrics;
    }

    public function log(string $message): void
    {
        ($this->logger)('[automation] ' . $message);
    }

    /**
     * @return array<string,mixed>
     */
    public function variables(): array
    {
        return $this->variables;
    }

    /**
     * @param array<string,mixed> $vars
     */
    public function withVariables(array $vars): self
    {
        return new self($this->config, $this->metrics, $this->logger, $vars);
    }
}
