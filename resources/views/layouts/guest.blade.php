<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LDX Elevator') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

        <div class="w-full max-w-md">

            {{-- Logo / Brand --}}
            <div class="flex justify-center mb-6">

                <a href="{{ route('home') }}">

                    <div class="text-2xl font-bold text-gray-900">
                        LDX Elevator
                    </div>

                </a>

            </div>

            {{-- Guest Content --}}
            <div class="bg-white shadow-md rounded-xl px-6 py-8">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>
</html>