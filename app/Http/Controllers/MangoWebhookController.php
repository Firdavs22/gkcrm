<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadActivity;
use App\Services\MangoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MangoWebhookController extends Controller
{
    private MangoService $mango;

    public function __construct(MangoService $mango)
    {
        $this->mango = $mango;
    }

    /**
     * events/summary — call completed.
     * Mango sends: vpbx_api_key, sign, json
     */
    public function handleSummary(Request $request): JsonResponse
    {
        $json = $request->input('json', '');
        $sign = $request->input('sign', '');

        // Verify signature
        if (!$this->mango->verifySign($json, $sign)) {
            Log::warning('Mango summary: invalid signature');
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        $data = json_decode($json, true);
        if (!$data) {
            return response()->json(['status' => 'error', 'message' => 'Invalid JSON'], 400);
        }

        Log::info('Mango summary event', $data);

        // Extract call data
        $entryId = $data['entry_id'] ?? null;
        $callDirection = (int) ($data['call_direction'] ?? 0); // 1=in, 2=out, 3=internal
        $fromNumber = $data['from']['number'] ?? null;
        $toNumber = $data['to']['number'] ?? null;
        $createTime = $data['create_time'] ?? null;
        $talkTime = $data['talk_time'] ?? null;
        $endTime = $data['end_time'] ?? null;
        $callResult = $data['call_result'] ?? null;

        // Calculate duration in seconds
        $duration = 0;
        if ($talkTime && $endTime && $talkTime > 0) {
            $duration = (int) $endTime - (int) $talkTime;
        }

        // Collect recording IDs from call participants
        $recordingIds = [];
        if (!empty($data['calls'])) {
            foreach ($data['calls'] as $call) {
                if (!empty($call['recording'])) {
                    $recordingIds[] = $call['recording'];
                }
            }
        }

        // Try to find lead by phone number (external number)
        $externalNumber = null;
        if ($callDirection === 1) {
            // Incoming: external caller is 'from'
            $externalNumber = $fromNumber;
        } elseif ($callDirection === 2) {
            // Outgoing: external receiver is 'to'
            $externalNumber = $toNumber;
        }

        $lead = null;
        if ($externalNumber) {
            $lead = $this->findLeadByPhone($externalNumber);
        }

        if (!$lead) {
            Log::info('Mango summary: no lead found for phone', [
                'from' => $fromNumber,
                'to' => $toNumber,
                'direction' => $callDirection,
            ]);
            return response()->json(['status' => 'ok', 'matched' => false]);
        }

        // Determine description
        $dirLabel = match ($callDirection) {
            1 => 'Входящий звонок',
            2 => 'Исходящий звонок',
            3 => 'Внутренний звонок',
            default => 'Звонок',
        };

        $resultLabel = match ((int) $callResult) {
            1 => 'успешный',
            0 => 'без ответа',
            default => '',
        };

        $durationText = $duration > 0 ? $this->formatDuration($duration) : 'без разговора';
        $description = "{$dirLabel} ({$resultLabel}, {$durationText})";

        // Create activity
        $activity = LeadActivity::create([
            'lead_id' => $lead->id,
            'type' => 'call',
            'description' => $description,
            'entry_id' => $entryId,
            'recording_id' => $recordingIds[0] ?? null,
            'call_duration' => $duration,
            'call_direction' => $callDirection,
            'caller_number' => $fromNumber,
            'called_number' => $toNumber,
            'payload' => [
                'entry_id' => $entryId,
                'call_result' => $callResult,
                'recording_ids' => $recordingIds,
                'create_time' => $createTime,
                'talk_time' => $talkTime,
                'end_time' => $endTime,
                'raw' => $data,
            ],
        ]);

        Log::info("Mango: activity #{$activity->id} created for lead #{$lead->id}");

        return response()->json([
            'status' => 'ok',
            'matched' => true,
            'lead_id' => $lead->id,
            'activity_id' => $activity->id,
        ]);
    }

    /**
     * events/record/added — recording is ready for download.
     * Updates the existing activity with the recording_id.
     */
    public function handleRecordAdded(Request $request): JsonResponse
    {
        $json = $request->input('json', '');
        $sign = $request->input('sign', '');

        if (!$this->mango->verifySign($json, $sign)) {
            Log::warning('Mango record/added: invalid signature');
            return response()->json(['status' => 'error'], 403);
        }

        $data = json_decode($json, true);
        if (!$data) {
            return response()->json(['status' => 'error'], 400);
        }

        Log::info('Mango record/added event', $data);

        $entryId = $data['entry_id'] ?? null;
        $recordingId = $data['recording_id'] ?? null;

        if ($entryId && $recordingId) {
            // Find existing activity by entry_id and update recording_id
            $activity = LeadActivity::where('entry_id', $entryId)
                ->where('type', 'call')
                ->first();

            if ($activity) {
                $activity->update(['recording_id' => $recordingId]);
                Log::info("Mango: recording {$recordingId} linked to activity #{$activity->id}");
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Proxy endpoint: stream/redirect recording playback to the browser.
     */
    public function playRecording(Request $request, int $activityId)
    {
        $activity = LeadActivity::findOrFail($activityId);

        if (!$activity->recording_id) {
            abort(404, 'No recording available');
        }

        $url = $this->mango->getRecordingUrl($activity->recording_id, 'play');

        if (!$url) {
            abort(502, 'Could not fetch recording URL from Mango');
        }

        return redirect($url);
    }

    /**
     * Find a lead by phone number (normalized matching).
     */
    private function findLeadByPhone(string $phone): ?Lead
    {
        $normalized = MangoService::normalizePhone($phone);

        if (strlen($normalized) < 7) {
            return null;
        }

        // Try exact match first
        $lead = Lead::whereNotNull('phone')
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', ''), '(', '') LIKE ?", ['%' . substr($normalized, -10)])
            ->first();

        return $lead;
    }

    /**
     * Format seconds into "Xм Yс" human-readable string.
     */
    private function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}с";
        }
        $m = intdiv($seconds, 60);
        $s = $seconds % 60;
        return "{$m}м {$s}с";
    }
}
