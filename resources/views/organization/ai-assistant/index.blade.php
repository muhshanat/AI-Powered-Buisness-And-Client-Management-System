@extends('organization.layouts.app')

@section('title', 'AI Assistant')
@section('heading', 'AI Assistant')

@push('styles')
<style>
    .trainer-page {
        color: #243b53;
        width: 100%;
    }

    .trainer-layout {
        display: grid;
        width: 100%;
        grid-template-columns: 190px minmax(0, 1fr) 245px;
        gap: 16px;
        align-items: start;
        box-sizing: border-box;
    }

    .trainer-menu,
    .trainer-main,
    .trainer-side {
        background: #fff;
        border: 1px solid #e1e8f0;
        border-radius: 12px;
        box-sizing: border-box;
    }

    .trainer-menu {
        padding: 14px 10px;
    }

    .menu-heading {
        padding: 8px 10px;
        color: #9aa9b8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .trainer-menu button {
        width: 100%;
        margin-bottom: 3px;
        padding: 11px 10px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #62778c;
        cursor: pointer;
        font-size: 12px;
        text-align: left;
    }

    .trainer-menu button:hover,
    .trainer-menu button.active {
        background: #eaf3fc;
        color: #216cb1;
        font-weight: 700;
    }

    .trainer-main {
        min-width: 0;
        padding: 22px;
    }

    .trainer-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf1f5;
    }

    .trainer-title h3 {
        margin-bottom: 5px;
        color: #153b60;
        font-size: 17px;
    }

    .trainer-title p,
    .trainer-section > p {
        color: #8394a7;
        font-size: 11px;
        line-height: 1.6;
    }

    .live-label {
        padding: 7px 11px;
        border-radius: 20px;
        background: #e8f8ef;
        color: #21834d;
        font-size: 10px;
        font-weight: 700;
    }

    .trainer-panel {
        display: none;
        width: 100%;
        min-width: 0;
    }

    .trainer-panel.active {
        display: block;
    }

    .trainer-section {
        margin-bottom: 23px;
    }

    .trainer-section h4 {
        margin-bottom: 7px;
        color: #294d70;
        font-size: 13px;
    }

    .trainer-section > p {
        margin-bottom: 13px;
        color: #8798aa;
    }

    .trainer-field {
        margin-bottom: 15px;
    }

    .trainer-field label {
        display: block;
        margin-bottom: 7px;
        color: #405b75;
        font-size: 11px;
        font-weight: 700;
    }

    .trainer-field input,
    .trainer-field select,
    .trainer-field textarea,
    .provider-select {
        width: 100%;
        max-width: 100%;
        padding: 11px 12px;
        border: 1px solid #dce5ee;
        border-radius: 7px;
        background: #fff;
        box-sizing: border-box;
        color: #34495e;
        font-size: 12px;
    }

    .trainer-field textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.6;
    }

    .trainer-button {
        padding: 10px 16px;
        border: 0;
        border-radius: 7px;
        background: #287bd1;
        color: #fff;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
    }

    .trainer-button:hover {
        background: #1b64ae;
    }

    .trainer-button.secondary {
        background: #edf4fb;
        color: #2871b6;
    }

    .training-example {
        width: 100%;
        margin-bottom: 12px;
        padding: 15px;
        border: 1px solid #e2eaf2;
        border-radius: 9px;
        background: #fbfdff;
        box-sizing: border-box;
    }

    .training-example label {
        display: block;
        margin-bottom: 7px;
        color: #8798aa;
        font-size: 10px;
        font-weight: 700;
    }

    .training-example p {
        margin-bottom: 12px;
        color: #405b75;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .training-example p:last-child {
        margin-bottom: 0;
    }

    .provider-box {
        margin-bottom: 18px;
        padding: 16px;
        border: 1px solid #dce9f7;
        border-radius: 9px;
        background: #f4f8fd;
    }

    .provider-box h4 {
        margin-bottom: 7px;
        color: #245b91;
        font-size: 13px;
    }

    .provider-box p {
        margin-bottom: 13px;
        color: #748ba2;
        font-size: 11px;
        line-height: 1.6;
    }

    .provider-select {
        border-color: #cfdeed;
        color: #294d70;
        font-weight: 600;
    }

    .mode-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 12px 0;
    }

    .mode-option {
        padding: 12px;
        border: 1px solid #dce5ee;
        border-radius: 8px;
        color: #526b83;
        cursor: pointer;
        font-size: 11px;
    }

    .mode-option input {
        margin-right: 5px;
        accent-color: #287bd1;
    }

    .provider-list {
        margin-top: 12px;
    }

    .provider-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        padding: 11px;
        border: 1px solid #e4ebf2;
        border-radius: 8px;
    }

    .provider-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #eaf3fc;
        color: #287bd1;
        font-size: 13px;
        font-weight: 700;
    }

    .provider-info {
        flex: 1;
        min-width: 0;
    }

    .provider-info strong {
        display: block;
        margin-bottom: 4px;
        color: #36536f;
        font-size: 11px;
    }

    .provider-info span {
        color: #91a0af;
        font-size: 9px;
    }

    .priority-number {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #edf3f9;
        color: #55718e;
        font-size: 10px;
        font-weight: 700;
    }

    .ui-notice {
        margin-top: 14px;
        padding: 11px;
        border: 1px solid #f4e2b8;
        border-radius: 8px;
        background: #fff8e8;
        color: #98752d;
        font-size: 10px;
        line-height: 1.6;
    }

    #panel-providers .ui-notice + .trainer-field {
        margin-top: 18px;
    }

    .trainer-side {
        padding: 16px;
    }

    .readiness {
        padding: 12px 0 20px;
        border-bottom: 1px solid #edf1f5;
        text-align: center;
    }

    .readiness-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 86px;
        height: 86px;
        margin: 0 auto 10px;
        border: 7px solid #dceafa;
        border-top-color: #287bd1;
        border-right-color: #287bd1;
        border-radius: 50%;
        color: #216cb1;
        font-size: 19px;
        font-weight: 700;
    }

    .readiness p {
        color: #8294a8;
        font-size: 10px;
    }

    .side-heading {
        margin: 17px 0 10px;
        color: #8a9bad;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
    }

    .side-item {
        padding: 12px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .side-item:last-child {
        border-bottom: 0;
    }

    .side-item strong {
        display: block;
        margin-bottom: 5px;
        color: #36536f;
        font-size: 11px;
    }

    .side-item span {
        color: #8a9bad;
        font-size: 10px;
    }

    .status-pill {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 20px;
        background: #e8f8ef;
        color: #21834d !important;
        font-size: 9px !important;
        font-weight: 700;
    }

    .ai-test-response p {
        white-space: pre-line;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .ai-test-response a {
        color: #1769aa;
        text-decoration: underline;
    }

    .readiness-circle {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 86px;
    height: 86px;
    margin: 0 auto 10px;
    border: 0;
    border-radius: 50%;
    background: conic-gradient(
        #287bd1 var(--readiness),
        #dceafa var(--readiness)
    );
    color: #216cb1;
    font-size: 19px;
    font-weight: 700;
}

.readiness-circle::before {
    position: absolute;
    inset: 7px;
    border-radius: 50%;
    background: #fff;
    content: "";
}

.readiness-circle span {
    position: relative;
    z-index: 1;
}

#panel-instructions > .trainer-section:first-child > h4,
#panel-instructions > .trainer-section:first-child > p,
#panel-examples > .trainer-section:first-child > h4,
#panel-examples > .trainer-section:first-child > p,
#panel-knowledge > .trainer-section:first-child > h4,
#panel-knowledge > .trainer-section:first-child > p,
#panel-products > .trainer-section:first-child > h4,
#panel-products > .trainer-section:first-child > p,
#panel-providers > .trainer-section:first-child > h4,
#panel-providers > .trainer-section:first-child > p,
#panel-trainer > .trainer-section:first-child > h4,
#panel-trainer > .trainer-section:first-child > p,
#panel-test > .trainer-section:first-child > h4,
#panel-test > .trainer-section:first-child > p {
    display: none;
}

    @media (max-width: 650px) {
        .trainer-layout {
            grid-template-columns: 150px minmax(0, 1fr);
        }

        .trainer-side {
            grid-column: 2;
        }
    }

    @media (max-width: 480px) {
        .trainer-layout {
            grid-template-columns: 1fr;
        }

        .trainer-side {
            grid-column: auto;
        }

        .trainer-menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .menu-heading {
            grid-column: 1 / -1;
        }

        .mode-options {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="trainer-page">
    <div class="trainer-layout">

        <div class="trainer-menu">
            <div class="menu-heading">AI MANAGEMENT</div>

            <button type="button" class="active" data-panel="trainer">✧ &nbsp; AI Trainer</button>
            <button type="button" data-panel="instructions">⚙ &nbsp; Instructions</button>
            <button type="button" data-panel="examples">◈ &nbsp; Q&amp;A Training</button>
            <button type="button" data-panel="knowledge">▤ &nbsp; Knowledgebase</button>
            <button type="button" data-panel="products">▣ &nbsp; Product Knowledge</button>
            <button type="button" data-panel="providers">✦ &nbsp; AI Providers</button>
            <button type="button" data-panel="test">⌕ &nbsp; Test AI</button>
        </div>

        <div class="trainer-main">
            <div class="trainer-title">
                <div>
                    <h3 id="panel-heading">AI Trainer</h3>
                    <p id="panel-description">Teach your AI assistant how to communicate with customers.</p>
                </div>
                <span class="live-label">● AI ENGINE CONNECTED</span>
            </div>

            <div class="trainer-panel active" id="panel-trainer">
                <div class="trainer-section">
                    <h4>Welcome to AI Trainer</h4>
                    <p>
                        Customize how your AI assistant interacts with customers.
                        Add instructions, teach it common questions and test its responses.
                    </p>
                </div>

                <div class="provider-box">
                    <h4>✦ Choose your AI Agent</h4>
                    <p>Select which AI provider should power your customer assistant.</p>

                    <form action="{{ route('organization.ai-assistant.provider.save') }}" method="POST">
                        @csrf

                        <input type="hidden"
                               name="provider_mode"
                               value="{{ $selectedProviderMode }}">

                               <input type="hidden" name="return_panel" value="trainer">

                        <select class="provider-select" id="main-provider" name="provider">
                            <option value="gemini" {{ $selectedProvider === 'gemini' ? 'selected' : '' }}>
                                Google Gemini
                            </option>
                            <option value="groq" {{ $selectedProvider === 'groq' ? 'selected' : '' }}>
                                Groq
                            </option>
                        </select>

                        <button type="submit" class="trainer-button" style="margin-top: 12px;">
                            Save Provider
                        </button>
                    </form>
                </div>

                <div class="trainer-section">
                    <h4>Training Progress</h4>
                    <p>These are the main areas you can configure for your assistant.</p>

                    <div class="training-example">
                        <label>STEP 01 — GREETING CUSTOMERS</label>
                        <p>Set how your AI welcomes new customers.</p>
                        <button type="button" class="trainer-button secondary" onclick="showPanel('instructions')">
                            Configure greeting
                        </button>
                    </div>

                    <div class="training-example">
                        <label>STEP 02 — BUSINESS INSTRUCTIONS</label>
                        <p>Teach the AI your business rules, tone and response style.</p>
                        <button type="button" class="trainer-button secondary" onclick="showPanel('instructions')">
                            Add instructions
                        </button>
                    </div>

                    <div class="training-example">
                        <label>STEP 03 — CUSTOMER QUESTIONS</label>
                        <p>Add questions and the answers your AI should learn to give.</p>
                        <button type="button" class="trainer-button secondary" onclick="showPanel('examples')">
                            Add Q&amp;A examples
                        </button>
                    </div>

                    <div class="training-example">
                        <label>STEP 04 — PRODUCT KNOWLEDGE</label>
                        <p>Use your organization's product catalog and live inventory.</p>
                        <button type="button" class="trainer-button secondary" onclick="showPanel('products')">
                            View product knowledge
                        </button>
                    </div>
                </div>
            </div>

            <div class="trainer-panel" id="panel-instructions">
                <div class="trainer-section">
                    <h4>Business Instructions</h4>

                    <form action="{{ route('organization.ai-assistant.instructions.save') }}" method="POST">
                        @csrf

                      <input type="hidden" name="return_panel" value="instructions">
                        <div class="trainer-field">
                            <label for="assistant_name">Assistant Name</label>
                            <input
                                id="assistant_name"
                                name="assistant_name"
                                type="text"
                                value="{{ old('assistant_name', $aiSetting?->assistant_name) }}"
                                placeholder="e.g. Tanova Assistant"
                            >
                        </div>

                        <div class="trainer-field">
                            <label for="welcome_message">Welcome Message</label>
                            <textarea
                                id="welcome_message"
                                name="welcome_message"
                                placeholder="Hello! Welcome to our store. How can I help you today?"
                            >{{ old('welcome_message', $aiSetting?->welcome_message) }}</textarea>
                        </div>

                        <div class="trainer-field">
                            <label for="instructions">Business Instructions</label>
                            <textarea
                                id="instructions"
                                name="instructions"
                                placeholder="Tell the AI how it should reply to customers."
                            >{{ old('instructions', $aiSetting?->instructions) }}</textarea>
                        </div>

                        @php
                            $language = old(
                                'response_language',
                                $aiSetting?->response_language ?? 'auto'
                            );
                        @endphp

                        <div class="trainer-field">
                            <label for="response_language">Preferred Response Language</label>
                            <select id="response_language" name="response_language">
                                <option value="auto" @selected($language === 'auto')>Automatically detect customer language</option>
                                <option value="bn" @selected($language === 'bn')>Bangla</option>
                                <option value="en" @selected($language === 'en')>English</option>
                                <option value="both" @selected($language === 'both')>Both Bangla and English</option>
                            </select>
                        </div>

                        <button type="submit" class="trainer-button">Save Instructions</button>
                    </form>
                </div>
            </div>

            <div class="trainer-panel" id="panel-examples">
                <div class="trainer-section">
                    <h4>Question &amp; Answer Training</h4>
                    <p>Add a customer question and the answer your assistant should use.</p>

                    <form action="{{ route('organization.ai-assistant.training-examples.store') }}" method="POST">
                        @csrf

                        <div class="trainer-field">
                            <label for="training-question">Customer Question</label>
                            <textarea
                                id="training-question"
                                name="question"
                                required
                                maxlength="5000"
                                placeholder="Example: Do you deliver outside Dhaka?"
                            >{{ old('question') }}</textarea>
                        </div>

                        <div class="trainer-field">
                            <label for="training-answer">Expected AI Answer</label>
                            <textarea
                                id="training-answer"
                                name="answer"
                                required
                                maxlength="5000"
                                placeholder="Write the answer your assistant should give."
                            >{{ old('answer') }}</textarea>
                        </div>

                        <button type="submit" class="trainer-button">Save Training Example</button>
                    </form>
                </div>

                <div class="trainer-section">
                    <h4>Saved Training Examples</h4>

                    @forelse ($trainingExamples as $example)
                        <div class="training-example">
                            <label>CUSTOMER QUESTION</label>
                            <p>{{ $example->question }}</p>

                            <label>EXPECTED ANSWER</label>
                            <p>{{ $example->answer }}</p>

                            <form
                                action="{{ route('organization.ai-assistant.training-examples.destroy', $example->id) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this training example?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="trainer-button">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @empty
                        <p>No training examples saved yet.</p>
                    @endforelse
                </div>
            </div>

           <div class="trainer-panel" id="panel-knowledge">
    <div class="trainer-section">
        <h4>AI Knowledgebase</h4>
        <p>Add business information your assistant can use when answering customers.</p>

        <form action="{{ route('organization.ai-assistant.knowledge-entries.store') }}"
              method="POST">
            @csrf

            <div class="trainer-field">
                <label for="knowledge-title">Knowledge Title</label>
                <input id="knowledge-title"
                       type="text"
                       name="title"
                       value="{{ old('title') }}"
                       maxlength="255"
                       required
                       placeholder="e.g. Delivery Policy">

                @error('title')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="trainer-field">
                <label for="knowledge-content">Knowledge Content</label>
                <textarea id="knowledge-content"
                          name="content"
                          maxlength="20000"
                          required
                          placeholder="Write your business policy or information.">{{ old('content') }}</textarea>

                @error('content')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="trainer-button">Save Knowledge</button>
        </form>
    </div>

    <div class="trainer-section">
        <h4>Saved Knowledge</h4>

        @forelse ($knowledgeEntries as $entry)
            <div class="training-example">
                <label>{{ $entry->title }}</label>
                <p>{{ $entry->content }}</p>

                <form action="{{ route('organization.ai-assistant.knowledge-entries.destroy', $entry->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this knowledge entry?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="trainer-button">Delete</button>
                </form>
            </div>
        @empty
            <p>No knowledge entries saved yet.</p>
        @endforelse
    </div>
</div>

            <div class="trainer-panel" id="panel-products">
                <div class="trainer-section">
                    <h4>Product Knowledge</h4>
                    <p>
                        Your AI assistant can use your organization's existing product
                        database to answer customer questions.
                    </p>

                    <div class="training-example">
                        <label>PRODUCT DATABASE</label>
                        <p>Product names, descriptions, brands and categories.</p>
                    </div>

                    <div class="training-example">
                        <label>LIVE INVENTORY</label>
                        <p>Product variants, colors, sizes, prices and available stock.</p>
                    </div>

                    <div class="training-example">
                        <label>DATA SECURITY</label>
                        <p>Only products belonging to the current organization will be used.</p>
                    </div>

                    <span class="status-pill">DATABASE SERVICE AVAILABLE</span>
                </div>
            </div>

            <div class="trainer-panel" id="panel-providers">
                <div class="trainer-section">
                    <h4>AI Provider Configuration</h4>
                    <p>Choose your primary AI provider.</p>

                    <form action="{{ route('organization.ai-assistant.provider.save') }}" method="POST">
                        @csrf

                        <div class="trainer-field">
                            <label for="provider-choice">Primary AI Provider</label>
                            <select class="provider-select" id="provider-choice" name="provider">
                                <option value="gemini" {{ $selectedProvider === 'gemini' ? 'selected' : '' }}>
                                    Google Gemini
                                </option>
                                <option value="groq" {{ $selectedProvider === 'groq' ? 'selected' : '' }}>
                                    Groq
                                </option>
                            </select>
                        </div>

                        <div class="ui-notice">
                            Select your primary provider and save your settings.
                        </div>

                        <div class="trainer-field">
                            <label for="provider-mode">Provider Mode</label>

                            <select class="provider-select"
                                    id="provider-mode"
                                    name="provider_mode">
                                <option value="auto"
                                    {{ old('provider_mode', $selectedProviderMode) === 'auto' ? 'selected' : '' }}>
                                    Automatic — switch providers if one fails
                                </option>

                                <option value="manual"
                                    {{ old('provider_mode', $selectedProviderMode) === 'manual' ? 'selected' : '' }}>
                                    Manual — use only the selected provider
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="trainer-button" style="margin-top: 15px;">
                            Save Provider Settings
                        </button>
                    </form>
                </div>
            </div>

            <div class="trainer-panel" id="panel-test">
                <div class="trainer-section">
                    <h4>Test Your AI Assistant</h4>
                    <p>Try a question without creating a customer chat.</p>

                    <form action="{{ route('organization.ai-assistant.test') }}" method="POST">
                        @csrf

                        <div class="trainer-field" style="margin-top: 18px;">
                            <label for="test-message">Customer Message</label>
                            <textarea
                                id="test-message"
                                name="test_message"
                                required
                                maxlength="5000"
                                placeholder="Ask something about your products or business..."
                            >{{ old('test_message', session('ai_test_question')) }}</textarea>

                            @error('test_message')
                                <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="trainer-button">Run Test</button>
                    </form>

                    @if (session('ai_test_response'))
                        @php
                            $responseText = e(session('ai_test_response'));

                            $responseText = preg_replace_callback(
                                '~https?://[^\s<]+~',
                                function ($matches) {
                                    $url = $matches[0];

                                    return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">'
                                        . $url
                                        . '</a>';
                                },
                                $responseText
                            );
                        @endphp

                        <div class="training-example ai-test-response" style="margin-top: 18px;">
                            <label>AI RESPONSE</label>
                            <p>{!! nl2br($responseText) !!}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="trainer-side">
            <div class="readiness">
              <div class="readiness-circle" style="--readiness: {{ $readiness }}%;">
    <span>{{ $readiness }}%</span>
</div>
                <p>AI TRAINING READINESS</p>
            </div>

            <div class="side-heading">YOUR AI ASSISTANT</div>

            <div class="side-item">
                <strong>◉ Assistant Status</strong>
                <span>Configuration preview</span>
            </div>

            <div class="side-item">
                <strong>✦ Selected Provider</strong>
                <span id="selected-provider-label">
                    {{ $selectedProvider === 'groq' ? 'Groq' : 'Google Gemini' }}
                </span>
            </div>

            <div class="side-item">
                <strong>▤ Knowledgebase</strong>
                <span>Not configured yet</span>
            </div>

            <div class="side-item">
                <strong>▣ Product Database</strong>
                <span>Connected to organization products</span>
            </div>

            <div class="side-item">
                <strong>♡ Human Support</strong>
                <span>Organization inbox available</span>
            </div>

            <div class="ui-notice">
                Training progress and readiness will be calculated from saved configurations in a future update.
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const panelTitles = {
        trainer: [
            'AI Trainer',
            'Teach your AI assistant how to communicate with customers.'
        ],
        instructions: [
            'Business Instructions',
            'Configure your assistant personality and behavior.'
        ],
        examples: [
            'Question & Answer Training',
            'Teach your AI with real customer questions and expected answers.'
        ],
        knowledge: [
            'Knowledgebase',
            'Add business policies and information.'
        ],
        products: [
            'Product Knowledge',
            'Manage how your assistant uses product information.'
        ],
        providers: [
            'AI Providers',
            'Choose and configure your AI service providers.'
        ],
        test: [
            'Test AI',
            'Preview how your assistant responds to customer questions.'
        ]
    };

    function showPanel(name) {
        document.querySelectorAll('.trainer-panel').forEach(panel => {
            panel.classList.remove('active');
        });

        document.querySelectorAll('.trainer-menu button').forEach(button => {
            button.classList.remove('active');
        });

        const selectedPanel = document.getElementById('panel-' + name);
        const selectedButton = document.querySelector(
            '.trainer-menu button[data-panel="' + name + '"]'
        );

        if (selectedPanel) {
            selectedPanel.classList.add('active');
        }

        if (selectedButton) {
            selectedButton.classList.add('active');
        }

        if (panelTitles[name]) {
            document.getElementById('panel-heading').textContent = panelTitles[name][0];
            document.getElementById('panel-description').textContent = panelTitles[name][1];
        }

        document.querySelector('.trainer-main').scrollTop = 0;
    }

    document.querySelectorAll('.trainer-menu button').forEach(button => {
        button.addEventListener('click', function () {
            showPanel(this.dataset.panel);
        });
    });

    const providerNames = {
        gemini: 'Google Gemini',
        groq: 'Groq'
    };

    function updateProvider(value) {
        document.getElementById('selected-provider-label').textContent =
            providerNames[value] || 'Google Gemini';

        document.getElementById('main-provider').value = value;
        document.getElementById('provider-choice').value = value;
    }

    document.getElementById('main-provider').addEventListener('change', function () {
        updateProvider(this.value);
    });

    document.getElementById('provider-choice').addEventListener('change', function () {
        updateProvider(this.value);
    });

    updateProvider(@json($selectedProvider));

   const panelFromHash = window.location.hash.substring(1);

if (panelTitles[panelFromHash]) {
    showPanel(panelFromHash);
}
</script>
@endpush