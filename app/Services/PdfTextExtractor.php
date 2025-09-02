<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class PdfTextExtractor
{
    /**
     * Extracts plain text from a PDF file.
     *
     * @param  string  $path  Path to the PDF file
     * @return string  Cleaned plain text
     */
    public function extract(string $path): string
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($path);

        $text = $pdf->getText();

        // Normalize whitespace (remove extra spaces/tabs/newlines)
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }
}