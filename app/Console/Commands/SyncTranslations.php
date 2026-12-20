<?php

namespace App\Console\Commands;

use App\Services\TranslationSync;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use RuntimeException;

/**
 * Import default UI strings (resources/js/i18n/messages.js) into the
 * translations table for every configured locale (en, mk, sr, tr, sq).
 */
class SyncTranslations extends Command
{
    protected $signature = 'translations:sync
        {--export : Re-generate the JSON snapshot first (runs `node scripts/export-messages.mjs`)}
        {--overwrite : Overwrite existing database values with the defaults}
        {--path= : Custom snapshot path (defaults to database/data/i18n-defaults.json)}';

    protected $description = 'Import the default UI translations (messages.js snapshot) into the database';

    public function handle(TranslationSync $sync): int
    {
        if ($this->option('export')) {
            $result = Process::path(base_path())->run(['node', 'scripts/export-messages.mjs']);

            if (! $result->successful()) {
                $this->error('Export failed: '.trim($result->errorOutput() ?: $result->output()));

                return self::FAILURE;
            }

            $this->line(trim($result->output()));
        }

        try {
            $stats = $sync->sync($this->option('path') ?: null, (bool) $this->option('overwrite'));
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("Translations synced: {$stats['created']} created, {$stats['updated']} updated, {$stats['unchanged']} unchanged.");

        return self::SUCCESS;
    }
}
