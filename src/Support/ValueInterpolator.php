<?php

declare(strict_types=1);

namespace BlackCat\Automation\Support;

final class ValueInterpolator
{
    /**
     * Replace ${var} placeholders with values from provided map.
     *
     * @param array<string,string|int|float> $vars
     */
    public static function interpolate(string $input, array $vars): string
    {
        return preg_replace_callback('/\\$\\{([^}]+)}/', static function (array $matches) use ($vars) {
            $key = $matches[1];
            return (string) ($vars[$key] ?? $matches[0]);
        }, $input) ?? $input;
    }

    /**
     * @param array<string,mixed> $payload
     * @param array<string,string|int|float> $vars
     * @return array<string,mixed>
     */
    public static function interpolateArray(array $payload, array $vars): array
    {
        $walker = static function ($value) use (&$walker, $vars) {
            if (is_string($value)) {
                return self::interpolate($value, $vars);
            }

            if (is_array($value)) {
                $result = [];
                foreach ($value as $key => $inner) {
                    $result[$key] = $walker($inner);
                }

                return $result;
            }

            return $value;
        };

        return $walker($payload);
    }
}
