@extends('layouts.admin.app')

@section('title', 'News')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                News
            </h1>

            <p class="text-gray-500 mt-1">
                Manage website news.
            </p>
        </div>


        @can('news.create')

            <a
                href="{{ route('admin.news.create') }}"
                class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800"
            >
                + Add News
            </a>

        @endcan

    </div>


    {{-- Success --}}
    @if(session('success'))

        <div class="mb-5 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Error --}}
    @if(session('error'))

        <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b">

                    <tr>

                        <th class="text-left px-6 py-4 text-sm font-semibold">
                            Title
                        </th>

                        <th class="text-left px-6 py-4 text-sm font-semibold">
                            Slug
                        </th>

                        <th class="text-left px-6 py-4 text-sm font-semibold">
                            Status
                        </th>

                        <th class="text-left px-6 py-4 text-sm font-semibold">
                            Created
                        </th>

                        <th class="text-right px-6 py-4 text-sm font-semibold">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                    @forelse($news as $item)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">

                                <div class="font-medium">
                                    {{ $item->title }}
                                </div>

                            </td>


                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $item->slug }}
                            </td>


                            <td class="px-6 py-4">

                                @if($item->is_active)

                                    <span class="px-2.5 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Active
                                    </span>

                                @else

                                    <span class="px-2.5 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-4 text-sm text-gray-500">

                                {{ $item->created_at?->format('d/m/Y H:i') }}

                            </td>


                            <td class="px-6 py-4">

                                <div class="flex justify-end gap-2">


                                    @can('news.view')

                                        <a
                                            href="{{ route('admin.news.show', $item) }}"
                                            class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50"
                                        >
                                            View
                                        </a>

                                    @endcan


                                    @can('news.edit')

                                        <a
                                            href="{{ route('admin.news.edit', $item) }}"
                                            class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50"
                                        >
                                            Edit
                                        </a>

                                    @endcan


                                    @can('news.edit')

                                        @if($item->is_active)

                                            <form
                                                method="POST"
                                                action="{{ route('admin.news.deactivate', $item) }}"
                                            >

                                                @csrf
                                                @method('PUT')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50"
                                                >
                                                    Deactivate
                                                </button>

                                            </form>

                                        @else

                                            <form
                                                method="POST"
                                                action="{{ route('admin.news.activate', $item) }}"
                                            >

                                                @csrf
                                                @method('PUT')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 border rounded-lg text-sm hover:bg-gray-50"
                                                >
                                                    Activate
                                                </button>

                                            </form>

                                        @endif

                                    @endcan


                                    @can('news.delete')

                                        <form
                                            method="POST"
                                            action="{{ route('admin.news.destroy', $item) }}"
                                            onsubmit="return confirm('Delete this news?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 border rounded-lg text-sm text-red-600 hover:bg-red-50"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-6 py-12 text-center text-gray-500"
                            >
                                No news found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        @if($news->hasPages())

            <div class="p-5 border-t">

                {{ $news->links() }}

            </div>

        @endif

    </div>

</div>

@endsection