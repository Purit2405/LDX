<header class="bg-white border-b border-gray-200">

    <div class="px-6 py-4 flex justify-between items-center">

        <div>

            <h2 class="text-lg font-semibold">
                @yield('page-title', 'Dashboard')
            </h2>

        </div>

        <div class="flex items-center gap-4">

            <div class="text-right">

                <div class="font-medium">
                    {{ auth()->user()->name }}
                </div>

                <div class="text-sm text-gray-500">
                    {{ auth()->user()->getRoleNames()->first() }}
                </div>

            </div>


            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700"
                >
                    Logout
                </button>

            </form>

        </div>

    </div>

</header>