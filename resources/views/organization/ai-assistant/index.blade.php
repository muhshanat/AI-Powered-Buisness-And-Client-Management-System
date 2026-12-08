
@extends('organization.layouts.app')

@section('title', 'AI Assistant')
@section('heading', 'AI Assistant')

@push('styles')
<style>
    .trainer-page {
        color: #243b53;
        width: 100%;
    }

    .trainer-header {
    display: block;
    width: 100%;
    margin-bottom: 22px;
}

    .trainer-header h2 {
        font-size: 23px;
        color: #153b60;
        margin-bottom: 6px;
    }

    .trainer-header p {
        font-size: 12px;
        color: #8092a6;
    }

    /* ORIGINAL THREE-COLUMN LAYOUT - RESTORED */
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
        background: white;
        border: 1px solid #e1e8f0;
        border-radius: 12px;
    }

    /* LEFT PANEL - ORIGINAL */
    .trainer-menu {
        padding: 14px 10px;
    }

    .menu-heading {
        font-size: 10px;
        color: #9aa9b8;
        font-weight: 700;
        padding: 8px 10px;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .trainer-menu button {
        width: 100%;
        border: none;
        background: transparent;
        padding: 11px 10px;
        border-radius: 7px;
        text-align: left;
        color: #62778c;
        font-size: 12px;
        cursor: pointer;
        margin-bottom: 3px;
    }

    .trainer-menu button:hover,
    .trainer-menu button.active {
        background: #eaf3fc;
        color: #216cb1;
        font-weight: 700;
    }

    /* MIDDLE PANEL - ONLY PANEL SIZE/SCROLL CHANGED */
    .trainer-main {
    padding: 22px;
    min-width: 0;
    width: 100%;
    height: auto;
    min-height: 0;
    max-height: none;
    overflow: visible;
    box-sizing: border-box;
}

    .trainer-main::-webkit-scrollbar {
        width: 6px;
    }

    .trainer-main::-webkit-scrollbar-thumb {
        background: #dce5ee;
        border-radius: 10px;
    }

    .trainer-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-bottom: 18px;
        border-bottom: 1px solid #edf1f5;
        margin-bottom: 20px;
    }

    .trainer-title h3 {
        font-size: 17px;
        color: #153b60;
        margin-bottom: 5px;
    }

    .trainer-title p {
        font-size: 11px;
        color: #8394a7;
    }

    .live-label {
        background: #e8f8ef;
        color: #21834d;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .trainer-panel {
        display: none;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .trainer-panel.active {
        display: block;
    }

    .trainer-section {
        margin-bottom: 23px;
    }

    .trainer-section h4 {
        color: #294d70;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .trainer-section > p {
        color: #8798aa;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 13px;
    }

    .trainer-field {
        margin-bottom: 15px;
    }

    .trainer-field label {
        display: block;
        color: #405b75;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .trainer-field input,
    .trainer-field select,
    .trainer-field textarea {
        width: 100%;
        max-width: 100%;
        padding: 11px 12px;
        border: 1px solid #dce5ee;
        border-radius: 7px;
        font-size: 12px;
        color: #34495e;
        outline: none;
        background: #fff;
        box-sizing: border-box;
    }

    .trainer-field input:focus,
    .trainer-field select:focus,
    .trainer-field textarea:focus {
        border-color: #287bd1;
    }

    .trainer-field textarea {
        min-height: 105px;
        resize: vertical;
        line-height: 1.6;
    }

    .trainer-button {
        border: none;
        background: #287bd1;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .trainer-button:hover {
        background: #1b64ae;
    }

    .trainer-button.secondary {
        background: #edf4fb;
        color: #2871b6;
    }

    .trainer-button.secondary:hover {
        background: #dceafa;
    }

    .training-example {
        width: 100%;
        border: 1px solid #e2eaf2;
        border-radius: 9px;
        padding: 15px;
        margin-bottom: 12px;
        background: #fbfdff;
        box-sizing: border-box;
    }

    .training-example label {
        display: block;
        font-size: 10px;
        color: #8798aa;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .training-example p {
        font-size: 12px;
        color: #405b75;
        line-height: 1.6;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .training-example p:last-child {
        margin-bottom: 0;
    }

    /* RIGHT PANEL - ORIGINAL */
    .trainer-side {
        padding: 16px;
    }

    .readiness {
        text-align: center;
        padding: 12px 0 20px;
        border-bottom: 1px solid #edf1f5;
    }

    .readiness-circle {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        border: 7px solid #dceafa;
        border-top-color: #287bd1;
        border-right-color: #287bd1;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: #216cb1;
        font-size: 19px;
        font-weight: 700;
    }

    .readiness p {
        color: #8294a8;
        font-size: 10px;
    }

    .side-heading {
        font-size: 10px;
        font-weight: 700;
        color: #8a9bad;
        letter-spacing: .6px;
        margin: 17px 0 10px;
    }

    .side-item {
        padding: 12px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .side-item:last-child {
        border-bottom: none;
    }

    .side-item strong {
        display: block;
        font-size: 11px;
        color: #36536f;
        margin-bottom: 5px;
    }

    .side-item span {
        font-size: 10px;
        color: #8a9bad;
    }

    .status-pill {
        display: inline-block;
        background: #e8f8ef;
        color: #21834d !important;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 9px !important;
        font-weight: 700;
    }

    /* PROVIDER STYLES */
    .provider-box {
        background: #f4f8fd;
        border: 1px solid #dce9f7;
        padding: 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        box-sizing: border-box;
    }

    .provider-box h4 {
        color: #245b91;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .provider-box p {
        font-size: 11px;
        color: #748ba2;
        line-height: 1.6;
        margin-bottom: 13px;
    }

    .provider-select {
        width: 100%;
        max-width: 100%;
        padding: 12px;
        border: 1px solid #cfdeed;
        border-radius: 7px;
        background: white;
        color: #294d70;
        font-size: 12px;
        font-weight: 600;
        outline: none;
        box-sizing: border-box;
    }

    .mode-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 12px 0;
    }

    .mode-option {
        border: 1px solid #dce5ee;
        padding: 12px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 11px;
        color: #526b83;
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
        padding: 11px;
        border: 1px solid #e4ebf2;
        border-radius: 8px;
        margin-bottom: 8px;
        box-sizing: border-box;
    }

    .provider-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf3fc;
        color: #287bd1;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
    }

    .provider-info {
        flex: 1;
        min-width: 0;
    }

    .provider-info strong {
        display: block;
        color: #36536f;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .provider-info span {
        color: #91a0af;
        font-size: 9px;
    }

    .priority-number {
        flex-shrink: 0;
        background: #edf3f9;
        color: #55718e;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
    }

    .ui-notice {
        padding: 11px;
        background: #fff8e8;
        border: 1px solid #f4e2b8;
        border-radius: 8px;
        color: #98752d;
        font-size: 10px;
        line-height: 1.6;
        margin-top: 14px;
        box-sizing: border-box;
    }

    /* ORIGINAL RESPONSIVE LAYOUT */
    @media(max-width: 1150px) {
        .trainer-layout {
            grid-template-columns: 170px minmax(0, 1fr);
        }

        .trainer-side {
            grid-column: 2;
        }
    }

    @media(max-width: 750px) {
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

        .trainer-main {
            height: 720px;
            min-height: 720px;
            max-height: 720px;
        }
    }
</style>
@endpush

@section('content')

<div class="trainer-page">

    <div class="trainer-header">

        <div class="trainer-layout">

            {{-- LEFT MENU --}}
            <div class="trainer-menu">

                <div class="menu-heading">AI MANAGEMENT</div>

                <button type="button" class="active" data-panel="trainer">
                    ✧ &nbsp; AI Trainer
                </button>

                <button type="button" data-panel="instructions">
                    ⚙ &nbsp; Instructions
                </button>

                <button type="button" data-panel="examples">
                    ◈ &nbsp; Q&A Training
                </button>

                <button type="button" data-panel="knowledge">
                    ▤ &nbsp; Knowledgebase
                </button>

                <button type="button" data-panel="products">
                    ▣ &nbsp; Product Knowledge
                </button>

                <button type="button" data-panel="providers">
                    ✦ &nbsp; AI Providers
                </button>

                <button type="button" data-panel="test">
                    ⌕ &nbsp; Test AI
                </button>

            </div>

            {{-- MIDDLE CONTENT --}}
            <div class="trainer-main">

                <div class="trainer-title">
                    <div>
                        <h3 id="panel-heading">AI Trainer</h3>
                        <p id="panel-description">
                            Teach your AI assistant how to communicate with customers.
                        </p>
                    </div>

                    <span class="live-label">● AI ENGINE CONNECTED</span>
                </div>

                {{-- AI TRAINER --}}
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

                        <select class="provider-select" id="main-provider">
                            <option value="gemini">Google Gemini</option>
                            <option value="openai">OpenAI (ChatGPT)</option>
                            <option value="claude">Anthropic (Claude)</option>
                            <option value="openrouter">OpenRouter</option>
                        </select>

                        <div class="ui-notice">
                            Provider selection is a visual preview. API connections and automatic
                            provider switching will be implemented later.
                        </div>
                    </div>

                    <div class="trainer-section">
                        <h4>Training Progress</h4>
                        <p>These are the main areas you can configure for your assistant.</p>

                        <div class="training-example">
                            <label>STEP 01 — GREETING CUSTOMERS</label>
                            <p>Set how your AI welcomes new customers.</p>
                            <button type="button" class="trainer-button secondary"
                                onclick="showPanel('instructions')">
                                Configure greeting
                            </button>
                        </div>

                        <div class="training-example">
                            <label>STEP 02 — BUSINESS INSTRUCTIONS</label>
                            <p>Teach the AI your business rules, tone and response style.</p>
                            <button type="button" class="trainer-button secondary"
                                onclick="showPanel('instructions')">
                                Add instructions
                            </button>
                        </div>

                        <div class="training-example">
                            <label>STEP 03 — CUSTOMER QUESTIONS</label>
                            <p>Add questions and the answers your AI should learn to give.</p>
                            <button type="button" class="trainer-button secondary"
                                onclick="showPanel('examples')">
                                Add Q&A examples
                            </button>
                        </div>

                        <div class="training-example">
                            <label>STEP 04 — PRODUCT KNOWLEDGE</label>
                            <p>Use your organization's product catalog and live inventory.</p>
                            <button type="button" class="trainer-button secondary"
                                onclick="showPanel('products')">
                                View product knowledge
                            </button>
                        </div>
                    </div>

                </div>

                {{-- INSTRUCTIONS --}}
                <div class="trainer-panel" id="panel-instructions">

                    <div class="trainer-section">
                        <h4>Business Instructions</h4>
                        <p>Tell your AI how it should behave when communicating with customers.</p>

                        <div class="trainer-field">
                            <label>Assistant Name</label>
                            <input type="text" placeholder="e.g. Tanova Assistant">
                        </div>

                        <div class="trainer-field">
                            <label>Welcome Message</label>
                            <textarea placeholder="Hello! Welcome to our store. How can I help you today?"></textarea>
                        </div>

                        <div class="trainer-field">
                            <label>Business Instructions</label>
                            <textarea placeholder="Example: Always be polite. Reply in Bangla when customers use Bangla. Never invent product prices or stock. Check the actual product database before answering."></textarea>
                        </div>

                        <div class="trainer-field">
                            <label>Preferred Response Language</label>
                            <select>
                                <option>Automatically detect customer language</option>
                                <option>Bangla</option>
                                <option>English</option>
                                <option>Both Bangla and English</option>
                            </select>
                        </div>

                        <button type="button" class="trainer-button">
                            Save Instructions (UI only)
                        </button>
                    </div>

                </div>

                {{-- Q&A TRAINING --}}
                <div class="trainer-panel" id="panel-examples">

                    <div class="trainer-section">
                        <h4>Question & Answer Training</h4>
                        <p>
                            Provide example customer questions and the correct answers.
                            Your AI can use these examples as guidance.
                        </p>

                        <div class="trainer-field">
                            <label>Customer Question</label>
                            <textarea placeholder="Example: ঢাকার বাইরে ডেলিভারি চার্জ কত?"></textarea>
                        </div>

                        <div class="trainer-field">
                            <label>Expected AI Answer</label>
                            <textarea placeholder="Example: ঢাকার বাইরে ডেলিভারি চার্জ আমাদের নির্ধারিত পলিসি অনুযায়ী প্রযোজ্য হবে।"></textarea>
                        </div>

                        <button type="button" class="trainer-button" id="add-example">
                            + Add Training Example
                        </button>
                    </div>

                    <div class="trainer-section">
                        <h4>Training Examples Preview</h4>

                        <div id="example-list">
                            <div class="training-example">
                                <label>CUSTOMER QUESTION</label>
                                <p>Do you deliver outside Dhaka?</p>
                                <label>EXPECTED ANSWER</label>
                                <p>Yes, delivery is available outside Dhaka according to our delivery policy.</p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- KNOWLEDGEBASE --}}
                <div class="trainer-panel" id="panel-knowledge">

                    <div class="trainer-section">
                        <h4>AI Knowledgebase</h4>
                        <p>Add business information that your assistant can use when answering customers.</p>

                        <div class="trainer-field">
                            <label>Knowledge Title</label>
                            <input type="text" placeholder="e.g. Return and Refund Policy">
                        </div>

                        <div class="trainer-field">
                            <label>Knowledge Content</label>
                            <textarea placeholder="Write your business policies, delivery information, return rules, opening hours and other important details..."></textarea>
                        </div>

                        <button type="button" class="trainer-button">
                            + Add Knowledge (UI only)
                        </button>
                    </div>

                    <div class="training-example">
                        <label>EXAMPLE KNOWLEDGE CATEGORIES</label>
                        <p>Delivery Policy</p>
                        <p>Return and Refund Policy</p>
                        <p>Payment Methods</p>
                        <p>Business Opening Hours</p>
                    </div>

                </div>

                {{-- PRODUCTS --}}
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

                {{-- PROVIDERS --}}
                <div class="trainer-panel" id="panel-providers">

                    <div class="trainer-section">
                        <h4>AI Provider Configuration</h4>
                        <p>Choose an AI provider or configure automatic provider fallback.</p>

                        <div class="trainer-field">
                            <label>Provider Mode</label>

                            <div class="mode-options">
                                <label class="mode-option">
                                    <input type="radio" name="provider-mode" value="auto" checked>
                                    Automatic
                                    <p>Switch providers when limits are reached.</p>
                                </label>

                                <label class="mode-option">
                                    <input type="radio" name="provider-mode" value="manual">
                                    Manual
                                    <p>Use your selected provider.</p>
                                </label>
                            </div>
                        </div>

                        <div class="trainer-field">
                            <label>Primary AI Provider</label>
                            <select class="provider-select" id="provider-choice">
                                <option value="gemini">Google Gemini</option>
                                <option value="openai">OpenAI (ChatGPT)</option>
                                <option value="claude">Anthropic (Claude)</option>
                                <option value="openrouter">OpenRouter</option>
                            </select>
                        </div>

                        <h4 style="margin: 20px 0 10px;">Fallback Priority Preview</h4>

                        <div class="provider-list">

                            <div class="provider-row">
                                <span class="priority-number">1</span>
                                <div class="provider-icon">G</div>
                                <div class="provider-info">
                                    <strong>Google Gemini</strong>
                                    <span>Primary provider</span>
                                </div>
                            </div>

                            <div class="provider-row">
                                <span class="priority-number">2</span>
                                <div class="provider-icon">O</div>
                                <div class="provider-info">
                                    <strong>OpenAI</strong>
                                    <span>First fallback</span>
                                </div>
                            </div>

                            <div class="provider-row">
                                <span class="priority-number">3</span>
                                <div class="provider-icon">C</div>
                                <div class="provider-info">
                                    <strong>Claude</strong>
                                    <span>Second fallback</span>
                                </div>
                            </div>

                            <div class="provider-row">
                                <span class="priority-number">4</span>
                                <div class="provider-icon">R</div>
                                <div class="provider-info">
                                    <strong>OpenRouter</strong>
                                    <span>Additional fallback</span>
                                </div>
                            </div>

                        </div>

                        <div class="ui-notice">
                            This is a UI preview. Provider API keys, model selection,
                            usage tracking and automatic fallback are not connected yet.
                        </div>

                        <button type="button" class="trainer-button" style="margin-top:15px;">
                            Save Provider Settings (UI only)
                        </button>
                    </div>

                </div>

                {{-- TEST AI --}}
                <div class="trainer-panel" id="panel-test">

                    <div class="trainer-section">
                        <h4>Test Your AI Assistant</h4>
                        <p>Try sample customer questions to preview the assistant experience.</p>

                        <div class="trainer-field">
                            <label>Customer Message</label>
                            <textarea placeholder="Ask something about your products or business..."></textarea>
                        </div>

                        <button type="button" class="trainer-button">
                            Run Test (Coming Soon)
                        </button>

                        <div class="ui-notice">
                            The test interface is a preview. Live AI testing will be connected
                            after the trainer configuration is implemented.
                        </div>
                    </div>

                </div>

            </div>

            {{-- RIGHT STATUS PANEL --}}
            <div class="trainer-side">

                <div class="readiness">
                    <div class="readiness-circle">--%</div>
                    <p>AI TRAINING READINESS</p>
                </div>

                <div class="side-heading">YOUR AI ASSISTANT</div>

                <div class="side-item">
                    <strong>◉ Assistant Status</strong>
                    <span>Configuration preview</span>
                </div>

                <div class="side-item">
                    <strong>✦ Selected Provider</strong>
                    <span id="selected-provider-label">Google Gemini</span>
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
                    <strong>♙ Human Support</strong>
                    <span>Organization inbox available</span>
                </div>

                <div class="ui-notice">
                    Training progress and readiness will be calculated
                    from saved configurations in a future update.
                </div>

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

        // Reset scroll when changing tabs
        document.querySelector('.trainer-main').scrollTop = 0;
    }

    document.querySelectorAll('.trainer-menu button').forEach(button => {
        button.addEventListener('click', function () {
            showPanel(this.dataset.panel);
        });
    });

    const providerNames = {
        gemini: 'Google Gemini',
        openai: 'OpenAI (ChatGPT)',
        claude: 'Anthropic (Claude)',
        openrouter: 'OpenRouter'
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

    document.getElementById('add-example').addEventListener('click', function () {
        const fields = document.querySelectorAll('#panel-examples textarea');

        const question = fields[0].value.trim();
        const answer = fields[1].value.trim();

        if (!question || !answer) {
            alert('Please enter both a customer question and an expected answer.');
            return;
        }

        const example = document.createElement('div');
        example.className = 'training-example';

        const questionLabel = document.createElement('label');
        questionLabel.textContent = 'CUSTOMER QUESTION';

        const questionText = document.createElement('p');
        questionText.textContent = question;

        const answerLabel = document.createElement('label');
        answerLabel.textContent = 'EXPECTED ANSWER';

        const answerText = document.createElement('p');
        answerText.textContent = answer;

        example.append(
            questionLabel,
            questionText,
            answerLabel,
            answerText
        );

        document.getElementById('example-list').appendChild(example);

        fields[0].value = '';
        fields[1].value = '';
    });
</script>
@endpush
