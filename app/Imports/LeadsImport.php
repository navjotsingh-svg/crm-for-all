<?php

namespace App\Imports;

use App\Services\LeadService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class LeadsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $leadService = app(LeadService::class);
        $companyId = auth()->user()?->company_id;

        foreach ($rows as $index => $row) {
            $name = trim($row[0] ?? '');
            $phone = trim($row[1] ?? '');
            $location = trim($row[2] ?? '');
            $email = trim($row[3] ?? '');
            $defaultStatus = app()->bound('leads.import_to_data_pool')
                ? config('data_statuses.default', 'New')
                : config('meta.default_status', 'New');
            $status = trim($row[4] ?? '') ?: $defaultStatus;
            $project = trim($row[5] ?? '');
            $defaultOrigin = app()->bound('leads.import_origin')
                ? app('leads.import_origin')
                : 'Excel Import';
            $source = trim($row[6] ?? '') ?: 'Website';
            $note = trim($row[7] ?? '');
            $origin = trim($row[8] ?? '') ?: $defaultOrigin;

            if (! $name || ! $phone || strtolower($phone) === 'phone') {
                continue;
            }

            $phone = $leadService->normalizePhone($phone);
            if (strlen($phone) < 10) {
                continue;
            }

            if ($leadService->phoneExists($phone, $companyId)) {
                continue;
            }

            try {
                $payload = [
                    'name' => $name,
                    'email' => $email ?: null,
                    'location' => $location ?: null,
                    'project' => $project ?: null,
                    'phone' => $phone,
                    'status' => $status,
                    'notes' => $note ?: null,
                    'source' => $source,
                    'lead_origin' => $origin,
                ];
                if (app()->bound('leads.import_to_data_pool')) {
                    $leadService->createInDataPool($payload, 'import');
                } else {
                    $leadService->create($payload, 'import');
                }
            } catch (\InvalidArgumentException) {
                continue;
            }
        }
    }
}
