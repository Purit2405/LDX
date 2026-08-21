@extends('layouts.admin.app')

@section('title', 'View News')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                {{ $news->title }}
            </h1>

            <p class="text-gray-500 mt-1">
                News details
            </p>
        </div>

        <div class="flex gap-2">

            <a
                href="{{ route('admin.news.index') }}"
                class="px-4 py-2 border rounded-lg"
            >
                Back
            </a>

            @can('news.edit')

                <a
                    href="{{ route('admin.news.edit', $news) }}"
                    class="px-4 py-2 bg-gray-900 text-white rounded-lg"
                >
                    Edit
                </a>

            @endcan

        </div>

    </div>


    @if(session('success'))

        <div class="mb-5 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Content --}}

    <div class="bg-white border rounded-xl shadow-sm p-6 mb-6">

        <h2 class="font-semibold text-lg mb-5">
            Content
        </h2>


        <div class="mb-5">

            <div class="text-sm text-gray-500">
                Title
            </div>

            <div class="font-medium text-lg">
                {{ $news->title }}
            </div>

        </div>


        <div class="mb-5">

            <div class="text-sm text-gray-500">
                Slug
            </div>

            <div>
                {{ $news->slug }}
            </div>

        </div>


        <div>

            <div class="text-sm text-gray-500 mb-2">
                Content
            </div>

            <div class="whitespace-pre-line">
                {{ $news->content }}
            </div>

        </div>

    </div>


    {{-- SEO --}}

    <div class="bg-white border rounded-xl shadow-sm p-6">

        <h2 class="font-semibold text-lg mb-5">
            SEO
        </h2>


        <div class="space-y-5">

            <div>

                <div class="text-sm text-gray-500">
                    SEO Title
                </div>

                <div>
                    {{ $news->seo_title }}
                </div>

            </div>


            <div>

                <div class="text-sm text-gray-500">
                    Meta Description
                </div>

                <div>
                    {{ $news->meta_description }}
                </div>

            </div>


            <div>

                <div class="text-sm text-gray-500">
                    OG Image
                </div>

                <div>
                    {{ $news->og_image }}
                </div>

            </div>


            <div>

                <div class="text-sm text-gray-500">
                    Canonical URL
                </div>

                <div>
                    {{ $news->canonical_url }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection