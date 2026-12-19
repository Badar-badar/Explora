<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAiPromptRequest;
use App\Http\Requests\Admin\UpdateAiPromptRequest;
use App\Models\AiPrompt;
use App\Repositories\AiPromptRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AiPromptController extends Controller
{
    public function __construct(private readonly AiPromptRepository $prompts) {}

    public function index(): View
    {
        return view('admin.prompts.index', ['title' => 'AI Prompts', 'prompts' => $this->prompts->allForAdmin()]);
    }

    public function store(StoreAiPromptRequest $request): RedirectResponse
    {
        $this->prompts->create($request->validated());
        return to_route('admin.prompts')->with('status', 'Prompt added.');
    }

    public function edit(string $slug): View
    {
        $prompt = $this->prompts->findBySlug($slug);
        return view('admin.prompts.edit', ['title' => 'Edit Prompt', 'prompt' => $prompt]);
    }

    public function update(UpdateAiPromptRequest $request, AiPrompt $aiPrompt): RedirectResponse
    {
        $this->prompts->update($aiPrompt, $request->validated());
        return to_route('admin.prompts')->with('status', 'Prompt updated.');
    }

    public function destroy(AiPrompt $aiPrompt): RedirectResponse
    {
        $this->prompts->delete($aiPrompt);
        return to_route('admin.prompts')->with('status', 'Prompt deleted.');
    }

}
