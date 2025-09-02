<?php

use App\Services\PdfTextExtractor;

it('extracts text from pdf', function () {
    $pdfPath = base_path('tests/stubs/test.pdf');

    $extractor = new PdfTextExtractor();
    $text = $extractor->extract($pdfPath);

    expect($text)->toBeString();
    expect($text)->not->toBeEmpty();
});