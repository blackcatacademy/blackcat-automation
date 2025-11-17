<?php

declare(strict_types=1);

namespace BlackCat\Automation;

/**
 * Auto-generated descriptor stub to anchor blackcat-automation source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-automation';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'RPA/workflow automation.',
            'integrations' => 'Scripted automations that complement orchestrator/governance workflows.',
            'status' => 'bootstrap',
        ];
    }
}
