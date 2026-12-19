<?php

namespace App\Http\Controllers;

use App\Models\AiPrompt;
use App\Repositories\AiPromptRepository;
use Symfony\Component\HttpFoundation\Response;

class AiPromptController extends Controller
{
    public function __construct(private readonly AiPromptRepository $prompts) {}

    public function use(AiPrompt $aiPrompt): Response
    {
        abort_unless($aiPrompt->is_active, 404);
        $this->prompts->recordUse($aiPrompt);
        return response()->noContent();
    }
}
