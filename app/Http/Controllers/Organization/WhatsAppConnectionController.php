<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppConnection;
use Illuminate\Http\Request;

class WhatsAppConnectionController extends Controller
{
    public function show(Request $request)
    {
        $organization = $request->user()->organization;

        $connection = $organization->whatsappConnection;

        return response()->json([
            'connected' => $connection?->is_connected ?? false,
            'connection' => $connection,
        ]);
    }

    public function disconnect(Request $request)
    {
        $organization = $request->user()->organization;

        $connection = $organization->whatsappConnection;

        if ($connection) {
            $connection->update([
                'is_connected' => false,
                'access_token' => null,
                'connected_at' => null,
            ]);
        }

        return response()->json([
            'message' => 'WhatsApp disconnected successfully.',
        ]);
    }
}
