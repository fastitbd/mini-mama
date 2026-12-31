<?php

namespace App\Console\Commands;

use App\Services\MiniMamaDataImporter;
use Illuminate\Console\Command;

class ImportMiniMamaData extends Command
{
    protected $signature = 'import:minimama-data {--branch=2 : Target branch ID to attach imported records to}';

    protected $description = 'Import categories, brands, units, colors, sizes, products, variations, customers & suppliers from extracted Mini & Mama SQL data into the specified branch';

    public function handle(MiniMamaDataImporter $importer): int
    {
        $branchId = max(1, (int) $this->option('branch'));

        $this->info("Importing Mini & Mama catalog, customers & suppliers into Branch ID: {$branchId} ...");

        try {
            $summary = $importer->import($branchId);
        } catch (\Throwable $e) {
            $this->error('Import failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        $rows = [];
        foreach ($summary as $key => $stats) {
            if ($key === 'branch_id' || !is_array($stats)) {
                continue;
            }
            $rows[] = [
                $key,
                $stats['inserted'] ?? 0,
                $stats['existing'] ?? 0,
                $stats['linked_branch'] ?? '-',
            ];
        }

        $this->table(['Entity', 'Inserted', 'Already Existed', 'Linked to Branch ' . $branchId], $rows);
        $this->info("Import completed cleanly for Branch ID {$branchId}!");

        return self::SUCCESS;
    }
}
