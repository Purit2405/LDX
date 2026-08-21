<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'LDX Elevator Admin')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="bg-gray-100">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}

        @include('layouts.admin.sidebar')


        <div class="flex-1">

            {{-- Header --}}

            <header class="bg-white border-b p-4">

                <div class="flex justify-between">

                    <div>
                        LDX Elevator
                    </div>

                    <div>

                        {{ auth()->user()->name }}

                    </div>

                </div>

            </header>


            {{-- Content --}}

            <main>

                {{ $slot }}

            </main>

        </div>

    </div>

</body>

</html>