<?php

namespace Wikigods\LaravelInstaller\Support;

class RequirementsChecker
{
    public const DEFAULT_MIN_PHP_VERSION = '8.3.0';

    /**
     * Check PHP extensions and, when detectable, Apache modules.
     *
     * @param  array<string, array<int, string>>  $requirements
     * @return array{requirements?: array<string, array<string, bool>>, errors?: bool}
     */
    public function check(array $requirements): array
    {
        $results = [];

        foreach ($requirements as $type => $items) {
            if ($type === 'php') {
                foreach ($items as $extension) {
                    $loaded = extension_loaded($extension);
                    $results['requirements'][$type][$extension] = $loaded;

                    if (! $loaded) {
                        $results['errors'] = true;
                    }
                }
            }

            if ($type === 'apache' && function_exists('apache_get_modules')) {
                $modules = apache_get_modules();

                foreach ($items as $module) {
                    $loaded = in_array($module, $modules, true);
                    $results['requirements'][$type][$module] = $loaded;

                    if (! $loaded) {
                        $results['errors'] = true;
                    }
                }
            }
        }

        return $results;
    }

    /**
     * @return array{full: string, current: string, minimum: string, supported: bool}
     */
    public function checkPHPversion(?string $minPhpVersion = null): array
    {
        $minimum = $minPhpVersion ?: self::DEFAULT_MIN_PHP_VERSION;

        preg_match('#^\d+(\.\d+)*#', PHP_VERSION, $matches);
        $current = $matches[0];

        return [
            'full' => PHP_VERSION,
            'current' => $current,
            'minimum' => $minimum,
            'supported' => version_compare($current, $minimum, '>='),
        ];
    }
}
