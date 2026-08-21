<aside class="w-64 bg-gray-900 text-white min-h-screen">

    <div class="p-6 border-b border-gray-700">

        <h1 class="text-xl font-bold">
            LDX Elevator
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Employee Panel
        </p>

    </div>

    <nav class="p-4 space-y-1">

        @can('dashboard.view')

            <a
                href="{{ route('employee.dashboard') }}"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Dashboard
            </a>

        @endcan


        @canany([
            'news.view',
            'articles.view',
            'services.view',
            'projects.view'
        ])

            <div class="px-4 pt-5 pb-2 text-xs text-gray-500 uppercase">
                Content
            </div>

        @endcanany


        @can('news.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                News
            </a>

        @endcan


        @can('articles.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Articles
            </a>

        @endcan


        @can('services.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Services
            </a>

        @endcan


        @can('projects.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Projects
            </a>

        @endcan


        @can('media.view')

            <div class="px-4 pt-5 pb-2 text-xs text-gray-500 uppercase">
                Media
            </div>

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Media Library
            </a>

        @endcan

    </nav>

</aside>