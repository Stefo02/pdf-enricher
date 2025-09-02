<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class RunEnrichment
{
    public function __construct(
        private PdfTextExtractor $pdfs,
        private EnrichmentService $ai,
    ) {}

    /**
     * Process all PDF files from public/files/ and return the cumulative result.
     *
     * @param string $lang  Language (default: en)
     * @param bool   $dry   If true, do not save JSON files to disk.
     */
    public function handle(string $lang = 'en', bool $dry = false): array
    {
        $dir = public_path('files');

        if (!is_dir($dir)) {
            return [
                'scanned_files' => [],
                'language' => $lang,
                'results' => [],
            ];
        }

        $files = glob($dir.'/*.pdf') ?: [];
        $results = [];

        foreach ($files as $path) {
            $base = pathinfo($path, PATHINFO_BASENAME);

            $text = $this->pdfs->extract($path);

            // Skip empty files (scanned PDFs).
            if ($text === '') {
                $results[] = [
                    'file' => $base,
                    'language' => $lang,
                    'error' => 'No extractable text (possibly scanned PDF)',
                ];
                continue;
            }

            $data = $this->ai->enrich($text, $lang);

            $row = [
                'file' => $base,
                'language' => $lang,
                'product' => $data['product'],
                'attributes' => $data['attributes'],
                'features' => $data['features'],
            ];
            $results[] = $row;

            if (!$dry) {
                $out = 'enriched/'.preg_replace('/\\.pdf$/i', '.json', $base);
                Storage::disk('local')->put($out, json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }

        return [
            'scanned_files' => array_map(fn($p) => basename($p), $files),
            'language' => $lang,
            'results' => $results,
        ];
    }
}