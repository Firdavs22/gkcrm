<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pending Approval - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="antialiased bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8 text-center">
        <div class="mb-4 text-yellow-500">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold mb-2 text-gray-800">Account Pending Approval</h2>
        <p class="text-gray-600 mb-6">
            Your account has been created via Telegram Login but is currently pending administrator approval.
        </p>
        <p class="text-gray-500 text-sm mb-6">
            Please contact the administrator to activate your account.
        </p>
        <div class="border-t pt-4">
            <a href="/" class="text-blue-500 hover:text-blue-700 font-medium">Back to Home</a>
        </div>
    </div>
</body>

</html>