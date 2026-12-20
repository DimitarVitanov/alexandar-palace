<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Services\LlmsTxt;
use Illuminate\Http\Response;

/**
 * /llms.txt: Markdown overview of the hotel for AI assistants (see App\Services\LlmsTxt).
 */
class LlmsTxtController extends Controller
{
    public function __invoke(LlmsTxt $llms): Response
    {
        return response($llms->render(), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
