<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="antialiased bg-gray-900 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white shadow-xl rounded-lg p-8 text-center">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Welcome to {{ config('app.name') }}</h1>
        <p class="text-gray-600 mb-8">Please sign in with Telegram to continue.</p>

        <div class="flex justify-center">
            <script async src="https://telegram.org/js/telegram-widget.js?22"
                data-telegram-login="{{ env('TELEGRAM_BOT_USERNAME') }}" data-size="large"
                data-auth-url="{{ url('/auth/telegram/callback') }}" data-request-access="write"></script>
        </div>
    </div>
</body>

</html>