<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AIAssistantController extends Controller
{
    public function index()
    {
        $organization = auth('organization')->user();

        $selectedProvider = $organization->aiSetting?->provider
            ?? config('services.ai.provider', 'gemini');

        return view('organization.ai-assistant.index', compact('selectedProvider'));
    }

    public function saveProvider(Request $request)
    {
        $validated = $request->validate([
            'provider' => [
                'required',
                Rule::in(['gemini', 'groq']),
            ],
        ]);

        $organization = auth('organization')->user();

        $organization->aiSetting()->updateOrCreate(
            [],
            [
                'provider' => $validated['provider'],
            ]
        );

        return redirect()
            ->route('organization.ai-assistant.index')
            ->with('success', 'AI provider settings saved successfully.');
    }
}
