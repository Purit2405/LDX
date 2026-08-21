<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>LDX Elevator</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- Navbar --}}
    <nav class="bg-gray-900 text-white">

        <div class="max-w-6xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a
                    href="{{ route('home') }}"
                    class="font-bold text-xl"
                >
                    LDX Elevator
                </a>


                {{-- Navigation --}}
                <div class="flex items-center gap-3">

                    @guest

                        <a
                            href="{{ route('login') }}"
                            class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700"
                        >
                            Login
                        </a>

                    @else

                        <span class="text-gray-300">
                            {{ auth()->user()->name }}
                        </span>


                        {{-- Logout --}}
                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="px-4 py-2 rounded bg-red-600 hover:bg-red-700"
                            >
                                Logout
                            </button>

                        </form>

                    @endguest

                </div>

            </div>

        </div>

    </nav>



    {{-- Main --}}
    <main class="max-w-6xl mx-auto px-6 py-12">


        {{-- Header --}}
        <div class="bg-white rounded-xl shadow p-8 mb-8">

            <h1 class="text-3xl font-bold mb-2">
                LDX Elevator
            </h1>

            <p class="text-gray-600">
                Role & Permission Testing
            </p>

        </div>



        @auth

            {{-- Current User --}}
            <div class="bg-white rounded-xl shadow p-6 mb-8">

                <h2 class="text-xl font-bold mb-4">
                    Current User
                </h2>


                <div class="space-y-2">

                    <p>
                        <strong>Name:</strong>
                        {{ auth()->user()->name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ auth()->user()->email }}
                    </p>

                    <p>

                        <strong>Role:</strong>

                        @foreach(auth()->user()->roles as $role)

                            <span
                                class="inline-block bg-gray-800 text-white px-3 py-1 rounded ml-1"
                            >
                                {{ $role->name }}
                            </span>

                        @endforeach

                    </p>


                    <p>

                        <strong>Status:</strong>

                        @if(auth()->user()->is_active)

                            <span class="text-green-600 font-semibold">
                                Active
                            </span>

                        @else

                            <span class="text-red-600 font-semibold">
                                Inactive
                            </span>

                        @endif

                    </p>

                </div>

            </div>



            {{-- Separate Buttons --}}
            <div class="bg-white rounded-xl shadow p-6 mb-8">

                <h2 class="text-xl font-bold mb-5">
                    Dashboard Buttons
                </h2>


                <div class="flex flex-wrap gap-4">


                    {{-- Admin --}}
                    @role('admin')

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="px-6 py-3 rounded-lg bg-purple-600 text-white hover:bg-purple-700"
                        >
                            👑 Admin Dashboard
                        </a>

                    @endrole



                    {{-- Employee --}}
                    @role('employee')

                        <a
                            href="{{ route('employee.dashboard') }}"
                            class="px-6 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                        >
                            👷 Employee Dashboard
                        </a>

                    @endrole


                </div>

            </div>



            {{-- Combined Role Test --}}
            <div class="bg-white rounded-xl shadow p-6 mb-8">

                <h2 class="text-xl font-bold mb-2">
                    🧪 Role Test
                </h2>

                <p class="text-gray-500 mb-5">
                    แสดงปุ่มตาม Role ของผู้ใช้ปัจจุบัน
                </p>


                <div class="grid md:grid-cols-2 gap-4">


                    {{-- Admin Test --}}
                    <div class="border rounded-lg p-5">

                        <h3 class="font-bold text-lg mb-2">
                            👑 Admin
                        </h3>


                        @role('admin')

                            <p class="text-green-600 mb-4">
                                ✓ User มี Role: admin
                            </p>

                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="inline-block px-5 py-2 rounded bg-purple-600 text-white"
                            >
                                เข้า Admin
                            </a>

                        @else

                            <p class="text-red-600">
                                ✕ User ไม่มี Role: admin
                            </p>

                        @endrole

                    </div>



                    {{-- Employee Test --}}
                    <div class="border rounded-lg p-5">

                        <h3 class="font-bold text-lg mb-2">
                            👷 Employee
                        </h3>


                        @role('employee')

                            <p class="text-green-600 mb-4">
                                ✓ User มี Role: employee
                            </p>

                            <a
                                href="{{ route('employee.dashboard') }}"
                                class="inline-block px-5 py-2 rounded bg-blue-600 text-white"
                            >
                                เข้า Employee
                            </a>

                        @else

                            <p class="text-red-600">
                                ✕ User ไม่มี Role: employee
                            </p>

                        @endrole

                    </div>

                </div>

            </div>



            {{-- Permission Test --}}
            <div class="bg-white rounded-xl shadow p-6">

                <h2 class="text-xl font-bold mb-5">
                    🔐 Permission Test
                </h2>


                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">


                    @can('users.view')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ users.view
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ users.view
                        </div>

                    @endcan



                    @can('users.create')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ users.create
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ users.create
                        </div>

                    @endcan



                    @can('users.edit')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ users.edit
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ users.edit
                        </div>

                    @endcan



                    @can('users.delete')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ users.delete
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ users.delete
                        </div>

                    @endcan



                    @can('media.view')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ media.view
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ media.view
                        </div>

                    @endcan



                    @can('seo.edit')

                        <div class="p-3 rounded bg-green-100 text-green-800">
                            ✓ seo.edit
                        </div>

                    @else

                        <div class="p-3 rounded bg-red-100 text-red-800">
                            ✕ seo.edit
                        </div>

                    @endcan


                </div>

            </div>


        @else


            {{-- Guest --}}
            <div class="bg-white rounded-xl shadow p-10 text-center">

                <h2 class="text-2xl font-bold mb-3">
                    Welcome to LDX Elevator
                </h2>

                <p class="text-gray-600 mb-6">
                    กรุณา Login เพื่อทดสอบระบบ Role และ Permission
                </p>


                <a
                    href="{{ route('login') }}"
                    class="inline-block px-8 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                >
                    Login
                </a>

            </div>


        @endauth


    </main>


</body>

</html>