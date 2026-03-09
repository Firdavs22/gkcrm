<?php

namespace App\Services;

use BushlanovDev\MaxMessengerBot\Api;
use Illuminate\Support\Facades\Log;

class MaxService
{
    private ?Api $api = null;

    private function getApi(): Api
    {
        if (!$this->api) {
            $token = config('services.max.bot_token');
            if (empty($token)) {
                throw new \RuntimeException('MAX_BOT_TOKEN is not configured');
            }
            $this->api = new Api($token);
        }
        return $this->api;
    }

    /**
     * Send a verification code to a user via MAX bot.
     * The user must have previously started a conversation with the bot.
     */
    public function sendCode(int $userId, string $code): bool
    {
        try {
            $this->getApi()->sendMessage(
                userId: $userId,
                text: "🔐 Ваш код для входа в 22GK CRM: **{$code}**\n\nКод действителен 5 минут.",
            );

            Log::info("MAX: verification code sent to user {$userId}");
            return true;
        } catch (\Exception $e) {
            Log::error("MAX: failed to send code to user {$userId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a message to a user by chat ID.
     */
    public function sendMessageToChat(int $chatId, string $text): bool
    {
        try {
            $this->getApi()->sendMessage(
                chatId: $chatId,
                text: $text,
            );
            return true;
        } catch (\Exception $e) {
            Log::error("MAX: failed to send message to chat {$chatId}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get bot info (useful for testing connection).
     */
    public function getBotInfo(): ?array
    {
        try {
            $info = $this->getApi()->getBotInfo();
            return (array) $info;
        } catch (\Exception $e) {
            Log::error("MAX: failed to get bot info: " . $e->getMessage());
            return null;
        }
    }
}
