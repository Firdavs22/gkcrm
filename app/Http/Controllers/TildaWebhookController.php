<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TildaWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $data = $request->all();
            Log::info('Tilda Webhook Received', $data);

            // Basic Tilda mapping
            // Tilda sends fields like 'name', 'phone', 'email', 'formid', etc.
            // Custom fields might be 'cookies', 'utm_source', etc.

            $lead = Lead::create([
                'organization_id' => 1, // Default to first organization
                'status' => 'new',
                'parent_name' => $data['name'] ?? 'Unknown',
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'source' => 'website', // Tilda
                'utm_source' => $data['utm_source'] ?? null,
                'utm_medium' => $data['utm_medium'] ?? null,
                'utm_campaign' => $data['utm_campaign'] ?? null,
                'utm_term' => $data['utm_term'] ?? null,
                'utm_content' => $data['utm_content'] ?? null,
                'notes' => json_encode($data), // Save raw data for reference
            ]);

            return response()->json(['status' => 'success', 'lead_id' => $lead->id], 200);

        } catch (\Exception $e) {
            Log::error('Tilda Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
