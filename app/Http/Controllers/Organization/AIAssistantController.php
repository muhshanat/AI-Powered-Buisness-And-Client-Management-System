<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;

class AIAssistantController extends Controller
{
    public function index()
    {
        return view('organization.ai-assistant.index');
    }
}
