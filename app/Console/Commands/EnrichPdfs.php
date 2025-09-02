<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RunEnrichment;

class EnrichPdfs extends Command
{
    protected $signature = 'products:enrich-pdfs {--lang=} {--dry}';
    protected $description = 'Parse PDFs in public/files and enrich via ChatGPT (strict JSON).';

    public function handle(RunEnrichment $runner): int
    {
        $lang = $this->option('lang') ?: 'en';
        $dry  = (bool) $this->option('dry');

        $result = $runner->handle($lang, $dry);

        $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}