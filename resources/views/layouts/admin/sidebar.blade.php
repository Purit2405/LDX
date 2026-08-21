<aside class="w-64 bg-gray-900 text-white min-h-screen">

    <div class="p-6 border-b border-gray-700">

        <h1 class="text-xl font-bold">
            LDX Elevator
        </h1>

        <p class="text-sm text-gray-400 mt-1">
            Administration
        </p>

    </div>

    <nav class="p-4 space-y-1">

        {{-- Dashboard --}}

        @can('dashboard.view')

            <a
                href="{{ route('admin.dashboard') }}"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Dashboard
            </a>

        @endcan


        {{-- Members --}}

        @canany([
            'users.view',
            'users.create',
            'users.edit',
            'users.delete'
        ])

            <div class="px-4 pt-5 pb-2 text-xs text-gray-500 uppercase">
                Members
            </div>

        @endcanany


        @can('users.view')

            <a
                href="{{ route('admin.users.index') }}"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Members
            </a>

        @endcan


        {{-- Content --}}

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
        href="{{ route('admin.news.index') }}"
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


        {{-- Media --}}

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


        {{-- Website --}}

        @canany([
            'seo.view',
            'settings.view'
        ])

            <div class="px-4 pt-5 pb-2 text-xs text-gray-500 uppercase">
                Website
            </div>

        @endcanany


        @can('seo.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                SEO
            </a>

        @endcan


        @can('settings.view')

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Website Settings
            </a>

        @endcan


        {{-- System --}}

        @can('activity_logs.view')

            <div class="px-4 pt-5 pb-2 text-xs text-gray-500 uppercase">
                System
            </div>

            <a
                href="#"
                class="block px-4 py-3 rounded hover:bg-gray-800"
            >
                Activity Logs
            </a>

        @endcan

    </nav>

</aside>