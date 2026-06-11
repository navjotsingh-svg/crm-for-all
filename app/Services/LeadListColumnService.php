<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class LeadListColumnService
{
    public function preferenceKey(): string
    {
        return 'lead_list_columns';
    }

    /**
     * @return array<string, array{key: string, label: string, required: bool, mobile: bool}>
     */
    public function catalog(bool $canManageLeads): array
    {
        $catalog = [];

        foreach (config('lead_list_columns.columns', []) as $key => $meta) {
            if (! empty($meta['manager_only']) && ! $canManageLeads) {
                continue;
            }

            $catalog[$key] = [
                'key' => $key,
                'label' => $meta['label'] ?? ucfirst(str_replace('_', ' ', $key)),
                'required' => (bool) ($meta['required'] ?? false),
                'mobile' => (bool) ($meta['mobile'] ?? false),
            ];
        }

        return $catalog;
    }

    /**
     * @return list<string>
     */
    public function defaultKeys(bool $canManageLeads): array
    {
        $bucket = $canManageLeads ? 'manager' : 'agent';
        $defaults = config("lead_list_columns.defaults.{$bucket}", []);

        return $this->sanitizeKeys($defaults, $canManageLeads);
    }

    /**
     * @return list<array{key: string, label: string, required: bool, mobile: bool}>
     */
    public function resolvedColumns(User $user, bool $canManageLeads): array
    {
        $catalog = $this->catalog($canManageLeads);
        $keys = $this->savedKeys($user, $canManageLeads);

        $columns = [];
        foreach ($keys as $key) {
            if (isset($catalog[$key])) {
                $columns[] = $catalog[$key];
            }
        }

        return $columns;
    }

    /**
     * @return list<string>
     */
    public function savedKeys(User $user, bool $canManageLeads): array
    {
        $stored = $user->preferences[$this->preferenceKey()] ?? null;

        if (! is_array($stored) || $stored === []) {
            return $this->defaultKeys($canManageLeads);
        }

        return $this->sanitizeKeys($stored, $canManageLeads);
    }

    /**
     * @param  list<string>  $keys
     * @return list<string>
     */
    public function save(User $user, array $keys, bool $canManageLeads): array
    {
        $sanitized = $this->sanitizeKeys($keys, $canManageLeads);

        if ($sanitized === []) {
            throw ValidationException::withMessages([
                'columns' => 'Select at least one column to display.',
            ]);
        }

        $preferences = $user->preferences ?? [];
        $preferences[$this->preferenceKey()] = $sanitized;

        $user->preferences = $preferences;
        $user->save();

        return $sanitized;
    }

    public function reset(User $user, bool $canManageLeads): array
    {
        $preferences = $user->preferences ?? [];
        unset($preferences[$this->preferenceKey()]);
        $user->preferences = $preferences;
        $user->save();

        return $this->defaultKeys($canManageLeads);
    }

    /**
     * @param  list<string>  $keys
     * @return list<string>
     */
    private function sanitizeKeys(array $keys, bool $canManageLeads): array
    {
        $catalog = $this->catalog($canManageLeads);
        $required = array_keys(array_filter($catalog, fn ($col) => $col['required']));
        $allowed = array_keys($catalog);

        $ordered = [];
        foreach ($keys as $key) {
            if (! is_string($key) || ! in_array($key, $allowed, true)) {
                continue;
            }
            if (! in_array($key, $ordered, true)) {
                $ordered[] = $key;
            }
        }

        foreach ($required as $key) {
            if (! in_array($key, $ordered, true)) {
                if ($key === 'actions') {
                    $ordered[] = $key;
                } else {
                    array_unshift($ordered, $key);
                }
            }
        }

        if (! in_array('actions', $ordered, true) && isset($catalog['actions'])) {
            $ordered[] = 'actions';
        }

        $ordered = array_values(array_filter(
            $ordered,
            fn ($key) => in_array($key, $allowed, true)
        ));

        if (! in_array('name', $ordered, true)) {
            array_unshift($ordered, 'name');
        }

        if (($actionsIndex = array_search('actions', $ordered, true)) !== false) {
            unset($ordered[$actionsIndex]);
            $ordered[] = 'actions';
            $ordered = array_values($ordered);
        }

        return $ordered;
    }
}
