<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Services\AI\AIAssistantService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AIAssistantController extends Controller
{
    private function currentOrganization()
    {
        return auth('organization')->user()
            ->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();
    }

    public function index()
    {
        $organization = $this->currentOrganization();

        $aiSetting = $organization->aiSetting;

        $trainingExamples = $organization->aiTrainingExamples()
            ->latest()
            ->get();

        $knowledgeEntries = $organization->aiKnowledgeEntries()
            ->latest()
            ->get();

        $selectedProvider = $aiSetting?->provider
            ?? config('services.ai.provider', 'gemini');

        $selectedProviderMode = $aiSetting?->provider_mode ?? 'auto';

        $readinessItems = [
            filled($selectedProvider),
            filled($aiSetting?->welcome_message),
            filled($aiSetting?->instructions),
            $trainingExamples->isNotEmpty(),
            $knowledgeEntries->isNotEmpty(),
        ];

        $readiness = (int) round(
            count(array_filter($readinessItems))
            / count($readinessItems)
            * 100
        );

        return view(
            'organization.ai-assistant.index',
            compact(
                'selectedProvider',
                'selectedProviderMode',
                'aiSetting',
                'trainingExamples',
                'knowledgeEntries',
                'readiness'
            )
        );
    }

    public function saveProvider(Request $request)
    {
        $validated = $request->validate([
            'provider' => [
                'required',
                Rule::in(['gemini', 'groq']),
            ],
            'provider_mode' => [
                'required',
                Rule::in(['auto', 'manual']),
            ],
            'return_panel' => [
                'nullable',
                Rule::in(['trainer', 'providers']),
            ],
        ]);

        $organization = $this->currentOrganization();

        $organization->aiSetting()->updateOrCreate(
            [],
            [
                'provider' => $validated['provider'],
                'provider_mode' => $validated['provider_mode'],
            ]
        );

        $panel = $validated['return_panel'] ?? 'providers';

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#' . $panel)
            ->with('success', 'AI provider settings saved successfully.');
    }

    public function saveInstructions(Request $request)
    {
        $validated = $request->validate([
            'assistant_name' => ['nullable', 'string', 'max:100'],
            'welcome_message' => ['nullable', 'string', 'max:1000'],
            'instructions' => ['nullable', 'string', 'max:10000'],
            'response_language' => [
                'required',
                Rule::in(['auto', 'bn', 'en', 'both']),
            ],
        ]);

        $organization = $this->currentOrganization();

        $organization->aiSetting()->updateOrCreate(
            [],
            $validated
        );

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#instructions')
            ->with('success', 'AI instructions saved successfully.');
    }

    public function storeTrainingExample(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:5000'],
            'answer' => ['required', 'string', 'max:5000'],
        ]);

        $organization = $this->currentOrganization();

        $organization->aiTrainingExamples()->create($validated);

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#examples')
            ->with('success', 'Training example saved successfully.');
    }

    public function destroyTrainingExample(int $exampleId)
    {
        $organization = $this->currentOrganization();

        $example = $organization->aiTrainingExamples()
            ->findOrFail($exampleId);

        $example->delete();

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#examples')
            ->with('success', 'Training example deleted successfully.');
    }

    public function storeKnowledgeEntry(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:20000'],
        ]);

        $organization = $this->currentOrganization();

        $organization->aiKnowledgeEntries()->create($validated);

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#knowledge')
            ->with('success', 'Knowledge entry saved successfully.');
    }

    public function destroyKnowledgeEntry(int $entryId)
    {
        $organization = $this->currentOrganization();

        $entry = $organization->aiKnowledgeEntries()
            ->findOrFail($entryId);

        $entry->delete();

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#knowledge')
            ->with('success', 'Knowledge entry deleted successfully.');
    }

    public function testAssistant(
        Request $request,
        AIAssistantService $aiAssistant
    ) {
        $validated = $request->validate([
            'test_message' => ['required', 'string', 'max:5000'],
        ]);

        $organization = $this->currentOrganization();

        try {
            $answer = $aiAssistant->chat(
                $organization->id,
                $validated['test_message']
            );
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->to(route('organization.ai-assistant.index') . '#test')
                ->withInput()
                ->withErrors([
                    'test_message' => 'The AI test failed. Check the Laravel log for details.',
                ]);
        }

        return redirect()
            ->to(route('organization.ai-assistant.index') . '#test')
            ->with('ai_test_question', $validated['test_message'])
            ->with('ai_test_response', $answer);
    }
}