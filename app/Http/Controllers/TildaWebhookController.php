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

            // ── Parse UTMs from COOKIES ──────────────────────
            $utmData = $this->parseUtmFromCookies($data['COOKIES'] ?? '');

            // ── Normalize phone: try multiple fields ─────────
            $phone = $data['Phone'] ?? $data['phone'] ?? null;
            if (!$phone) {
                // Tilda messenger forms send phone as messenger-id
                $messengerId = $data['messenger-id'] ?? $data['Messenger-id'] ?? null;
                $messengerType = $data['messenger-type'] ?? $data['Messenger-type'] ?? null;
                if ($messengerId && in_array($messengerType, ['phone', 'whatsapp', 'telegram', null])) {
                    $phone = $messengerId;
                }
            }

            // ── Parse child name ─────────────────────────────
            $rawName = $data['Name'] ?? $data['name'] ?? 'Неизвестно';
            $childName = $data['child_name'] ?? $data['ИМЯ_РЕБЕНКА'] ?? $data['Имя_ребенка'] ?? null;

            // If no separate child name and name looks like "Child Parent", use as parent
            $parentName = $rawName;

            // ── Parse child age / birthdate ──────────────────
            $childAge = $data['ВОЗРАСТ_РЕБЕНКА'] ?? $data['Возраст_ребенка'] ?? $data['child_age'] ?? $data['age'] ?? null;
            $childBirthdate = null;
            if ($childAge && is_numeric($childAge)) {
                // Approximate birthdate from age
                $childBirthdate = now()->subYears((int) $childAge)->format('Y-m-d');
            }

            // ── Messenger info ───────────────────────────────
            $messengerType = $data['messenger-type'] ?? $data['Messenger-type'] ?? null;
            $messengerId = $data['messenger-id'] ?? $data['Messenger-id'] ?? null;

            // ── Source page / form ID ────────────────────────
            $formId = $data['formid'] ?? null;
            $tranId = $data['tranid'] ?? null;

            // ── Build extra fields (everything not standard) ─
            $standardKeys = [
                'Name',
                'name',
                'Phone',
                'phone',
                'Email',
                'email',
                'messenger-type',
                'Messenger-type',
                'messenger-id',
                'Messenger-id',
                'ВОЗРАСТ_РЕБЕНКА',
                'Возраст_ребенка',
                'child_age',
                'age',
                'child_name',
                'ИМЯ_РЕБЕНКА',
                'Имя_ребенка',
                'formid',
                'tranid',
                'COOKIES',
                'utm_source',
                'utm_medium',
                'utm_campaign',
                'utm_content',
                'utm_term',
            ];
            $extraFields = [];
            foreach ($data as $key => $value) {
                if (!in_array($key, $standardKeys) && $value !== '' && $value !== null) {
                    $extraFields[$key] = $value;
                }
            }

            // ── Build structured notes JSON ──────────────────
            $notes = json_encode([
                'raw' => $data,
                'messenger_type' => $messengerType,
                'messenger_id' => $messengerId,
                'child_age' => $childAge,
                'form_id' => $formId,
                'tran_id' => $tranId,
                'extra_fields' => $extraFields,
            ], JSON_UNESCAPED_UNICODE);

            // ── Determine source label ───────────────────────
            $source = 'tilda';
            $utmSource = $data['utm_source'] ?? $utmData['utm_source'] ?? null;
            $utmMedium = $data['utm_medium'] ?? $utmData['utm_medium'] ?? null;
            $utmCampaign = $data['utm_campaign'] ?? $utmData['utm_campaign'] ?? null;
            $utmContent = $data['utm_content'] ?? $utmData['utm_content'] ?? null;
            $utmTerm = $data['utm_term'] ?? $utmData['utm_term'] ?? null;

            // Determine organization from webhook token or default
            $organizationId = $data['organization_id']
                ?? $request->query('org')
                ?? 1; // fallback — TODO: require explicit org identification

            $lead = Lead::create([
                'organization_id' => (int) $organizationId,
                'status' => 'new',
                'parent_name' => $parentName,
                'child_name' => $childName,
                'child_birthdate' => $childBirthdate,
                'phone' => $phone ? $this->cleanPhone($phone) : null,
                'email' => $data['Email'] ?? $data['email'] ?? null,
                'source' => $source,
                'utm_source' => $utmSource,
                'utm_medium' => $utmMedium,
                'utm_campaign' => $utmCampaign,
                'utm_content' => $utmContent,
                'utm_term' => $utmTerm,
                'notes' => $notes,
            ]);

            // Create initial activity
            $lead->activities()->create([
                'type' => 'created',
                'description' => 'Заявка с Tilda' . ($formId ? " (форма: {$formId})" : ''),
            ]);

            return response()->json(['status' => 'success', 'lead_id' => $lead->id], 200);

        } catch (\Exception $e) {
            Log::error('Tilda Webhook Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Parse UTM parameters from Tilda's COOKIES field.
     * Format: TILDAUTM=utm_source%3Dyandex%7C%7C%7Cutm_medium%3Dcpc...
     */
    private function parseUtmFromCookies(string $cookies): array
    {
        $utms = [];
        if (empty($cookies))
            return $utms;

        $decoded = urldecode($cookies);

        // Find TILDAUTM value
        if (preg_match('/TILDAUTM=(.+?)(?:;|$)/', $decoded, $matches)) {
            $utmString = urldecode($matches[1]);
            // Split by ||| separator
            $parts = explode('|||', $utmString);
            foreach ($parts as $part) {
                $part = trim($part);
                if (str_contains($part, '=')) {
                    [$key, $value] = explode('=', $part, 2);
                    $utms[trim($key)] = trim($value);
                }
            }
        }

        return $utms;
    }

    /**
     * Clean phone number — keep digits and leading +
     */
    private function cleanPhone(string $phone): string
    {
        $phone = trim($phone);
        $hasPlus = str_starts_with($phone, '+');
        $digits = preg_replace('/[^\d]/', '', $phone);
        return ($hasPlus ? '+' : '') . $digits;
    }
}
