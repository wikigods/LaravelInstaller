<?php

namespace Wikigods\LaravelInstaller\Support;

class PermissionsChecker
{
    /**
     * Check that each folder exists and has at least the given permission.
     *
     * @param  array<string, string>  $folders  folder => octal permission
     * @return array{permissions: array<int, array{folder: string, permission: string, isSet: bool}>, errors: bool|null}
     */
    public function check(array $folders): array
    {
        $results = ['permissions' => [], 'errors' => null];

        foreach ($folders as $folder => $permission) {
            $isSet = $this->hasPermission($folder, (string) $permission);

            $results['permissions'][] = [
                'folder' => $folder,
                'permission' => (string) $permission,
                'isSet' => $isSet,
            ];

            if (! $isSet) {
                $results['errors'] = true;
            }
        }

        return $results;
    }

    protected function hasPermission(string $folder, string $permission): bool
    {
        $path = base_path($folder);

        if (! file_exists($path)) {
            return false;
        }

        $current = @fileperms($path);

        if ($current === false) {
            return false;
        }

        $required = octdec($permission);

        return (($current & 0777) & $required) === $required;
    }
}
