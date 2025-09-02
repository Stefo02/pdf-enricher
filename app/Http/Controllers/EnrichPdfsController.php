<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RunEnrichment;

class EnrichPdfsController extends Controller
{
    public function store(Request $request, RunEnrichment $runner)
    {
        $lang = $request->input('lang', 'en');
        $dry  = $request->boolean('dry', false);

        $result = $runner->handle($lang, $dry);

        return response()->json($result);
    }
}