<?php

namespace App\Http\Controllers;

use App\Http\Requests\AiRecommendationRequest;
use App\Models\AiPrompt;
use App\Repositories\AiRecommendationRepository;
use App\Repositories\AiPromptRepository;
use App\Repositories\SiteSettingRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AiPromptController extends Controller
{
    public function __construct(private readonly AiPromptRepository $prompts, private readonly SiteSettingRepository $settings) {}

    public function recommend(AiRecommendationRequest $request, AiRecommendationRepository $recommendations): JsonResponse
    {
        abort_unless($this->settings->publicValues()['enable_ai'], 404);

        return response()->json($recommendations->recommend($request->validated('query')));
    }

    public function use(AiPrompt $aiPrompt): Response
    {
        abort_unless($this->settings->publicValues()['enable_ai'], 404);
        abort_unless($aiPrompt->is_active, 404);
        $this->prompts->recordUse($aiPrompt);
        return response()->noContent();
    }
}
