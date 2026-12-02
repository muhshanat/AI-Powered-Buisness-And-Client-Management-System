<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    // Meta webhook verification
  
public function verify(Request $request)
{
    $mode = $request->query('hub.mode');
    $token = $request->query('hub.verify_token');
    $challenge = $request->query('hub.challenge');

    if (
        $mode === 'subscribe' &&
        $token === config('services.whatsapp.verify_token')
    ) {
        return response($challenge, 200);
    }

    return response('Verification failed', 403);
}


    // Receive incoming WhatsApp messages
    public function receive(Request $request)
    {
        $data = $request->all();

        Log::info('WhatsApp Webhook Received', $data);

        return response()->json([
            'success' => true,
        ], 200);
    }
}
