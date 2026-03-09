<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TelegramAuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function callback(Request $request)
    {
        $data = $request->all();

        if (!$this->checkTelegramAuthorization($data)) {
            abort(403, 'Unauthorized request');
        }

        $user = User::updateOrCreate(
            ['telegram_id' => $data['id']],
            [
                'name' => trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
                'tg_first_name' => $data['first_name'] ?? null,
                'tg_last_name' => $data['last_name'] ?? null,
                'tg_username' => $data['username'] ?? null,
                'photo_url' => $data['photo_url'] ?? null,
            ]
        );

        // If user was just created, they might not have an email/phone yet.
        // Status defaults to 'pending' in database.

        Auth::login($user);

        if ($user->status === 'pending') {
            return redirect()->route('pending.approval');
        }

        return redirect('/admin');
    }

    protected function checkTelegramAuthorization($auth_data)
    {
        $check_hash = $auth_data['hash'];
        unset($auth_data['hash']);

        $data_check_arr = [];
        foreach ($auth_data as $key => $value) {
            $data_check_arr[] = $key . '=' . $value;
        }
        sort($data_check_arr);
        $data_check_string = implode("\n", $data_check_arr);

        $secret_key = hash('sha256', config('services.telegram.bot_token'), true);
        $hash = hash_hmac('sha256', $data_check_string, $secret_key);

        if (strcmp($hash, $check_hash) !== 0) {
            Log::warning('Telegram Auth Hash Mismatch', ['data' => $auth_data]);
            return false;
        }

        if ((time() - $auth_data['auth_date']) > 86400) {
            Log::warning('Telegram Auth Date Expired', ['data' => $auth_data]);
            return false;
        }

        return true;
    }
}
