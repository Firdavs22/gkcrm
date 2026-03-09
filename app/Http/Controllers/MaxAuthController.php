<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MaxService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MaxAuthController extends Controller
{
    public function __construct(
        private MaxService $maxService
    ) {
    }

    /**
     * Step 1: User submits their phone number.
     * We find the user, generate a code, send it via MAX bot.
     */
    public function sendCode(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|min:7|max:20',
        ]);

        $phone = $this->normalizePhone($request->input('phone'));

        // Find user by phone
        $user = User::where('phone', $phone)->first();

        if (!$user) {
            // Also try matching last 10 digits
            $suffix = substr(preg_replace('/\D/', '', $phone), -10);
            $user = User::whereNotNull('phone')
                ->whereRaw("REPLACE(REPLACE(REPLACE(phone, '+', ''), '-', ''), ' ', '') LIKE ?", ['%' . $suffix])
                ->first();
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Пользователь с таким номером не найден. Обратитесь к администратору.',
            ], 404);
        }

        if (!$user->telegram_id && !$user->max_user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Для входа через MAX, напишите /start нашему боту в MAX, затем попробуйте снова.',
            ], 400);
        }

        // Generate 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store code in cache for 5 minutes
        $cacheKey = 'max_auth_code_' . $phone;
        Cache::put($cacheKey, [
            'code' => $code,
            'user_id' => $user->id,
            'attempts' => 0,
        ], now()->addMinutes(5));

        // Send code via MAX bot
        $maxUserId = $user->max_user_id;
        if (!$maxUserId) {
            return response()->json([
                'success' => false,
                'message' => 'У пользователя не привязан MAX. Напишите /start нашему боту в MAX.',
            ], 400);
        }

        $sent = $this->maxService->sendCode((int) $maxUserId, $code);

        if (!$sent) {
            return response()->json([
                'success' => false,
                'message' => 'Не удалось отправить код. Убедитесь, что вы написали /start нашему боту в MAX.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Код отправлен в MAX. Проверьте сообщения от бота.',
        ]);
    }

    /**
     * Step 2: User submits the code they received.
     */
    public function verifyCode(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'code' => 'required|string|size:6',
        ]);

        $phone = $this->normalizePhone($request->input('phone'));
        $code = $request->input('code');

        $cacheKey = 'max_auth_code_' . $phone;
        $cached = Cache::get($cacheKey);

        if (!$cached) {
            return response()->json([
                'success' => false,
                'message' => 'Код истёк. Запросите новый.',
            ], 400);
        }

        // Rate limit: max 5 attempts
        if ($cached['attempts'] >= 5) {
            Cache::forget($cacheKey);
            return response()->json([
                'success' => false,
                'message' => 'Превышено количество попыток. Запросите новый код.',
            ], 429);
        }

        // Increment attempts
        $cached['attempts']++;
        Cache::put($cacheKey, $cached, now()->addMinutes(5));

        if ($cached['code'] !== $code) {
            return response()->json([
                'success' => false,
                'message' => 'Неверный код. Осталось попыток: ' . (5 - $cached['attempts']),
            ], 400);
        }

        // Code matches — authenticate
        Cache::forget($cacheKey);

        $user = User::find($cached['user_id']);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Пользователь не найден.',
            ], 404);
        }

        Auth::login($user, true);

        Log::info("MAX Auth: user #{$user->id} ({$user->name}) logged in via MAX OTP");

        if ($user->status === 'pending') {
            return response()->json([
                'success' => true,
                'redirect' => route('pending.approval'),
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect' => '/admin',
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $phone = trim($phone);
        $hasPlus = str_starts_with($phone, '+');
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7' . substr($digits, 1);
        }
        return ($hasPlus ? '+' : '') . $digits;
    }
}
