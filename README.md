# pdf-enricher — README

## 1) Overview
This project enables **text extraction from PDF files** and **content enrichment via the OpenAI API** (gpt-4o-mini). The output is structured JSON files containing product title, description, attributes, and features.

It is implemented as:
- **Artisan command** (CLI execution)
- **REST API endpoint**
- Tested with **Pest** using a FakeOpenAiClient

## 2) Requirements
- PHP 8.3
- Composer
- Laravel 11
- Extensions: `mbstring`, `json`
- Packages:
  - `guzzlehttp/guzzle:^8`
  - `smalot/pdfparser:^2`
  - (dev) `pestphp/pest`, `pestphp/pest-plugin-laravel`, `nunomaduro/collision`

## 3) Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
```
Set `.env` parameters:
```
OPENAI_API_KEY=sk-your-key
OPENAI_MODEL=gpt-4o-mini
OPENAI_TEMPERATURE=0.2
OPENAI_BASE_URL=https://api.openai.com/v1/
```

## 4) Folders
- **public/files/** — input PDF files
- **storage/app/enriched/** — output JSON files

## 5) Commands
### Artisan CLI
```bash
# Dry-run (no files saved)
php artisan products:enrich-pdfs --lang=en --dry

# Generate JSON files in storage/app/enriched
php artisan products:enrich-pdfs --lang=sr
```

### REST API
`POST /api/enrich-pdfs`

Body:
```json
{
  "lang": "en",
  "dry": true
}
```

Example:
```bash
curl -X POST http://localhost:8000/api/enrich-pdfs \
  -H "Content-Type: application/json" \
  -d '{"lang":"en","dry":true}'
```

## 6) Tests
Install dev dependencies:
```bash
composer require --dev pestphp/pest pestphp/pest-plugin-laravel nunomaduro/collision --with-all-dependencies
php artisan pest:install
```
Run tests:
```bash
php artisan test
# or
./vendor/bin/pest
```

## 7) What was done
- **PdfTextExtractor** — reads plain text from PDFs
- **EnrichmentService** — sends a strict JSON prompt to the OpenAI API
- **RunEnrichment** — orchestrates file scanning, API calls, and result saving
- **Artisan command** and **REST API endpoint** for running the process
- **Pest tests** with **FakeOpenAiClient** for isolated testing without real API calls

## 8) Example output
```json
{
  "scanned_files": ["example_1.pdf"],
  "language": "en",
  "results": [
    {
      "file": "example_1.pdf",
      "language": "en",
      "product": {
        "title": "string",
        "short_description": "string <= 200 chars",
        "description": "string <= 1200 chars"
      },
      "attributes": [{"name":"","value":""}],
      "features": ["feature 1", "feature 2"]
    }
  ]
}
```

---
👉 In short: This project converts PDF files into structured JSON product data, accessible via Artisan CLI or REST API, and is fully test-covered using a fake OpenAI client.
