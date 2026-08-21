@extends('layouts.admin.app')

@section('title', 'Create News')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Create News
                </h1>

                <p class="text-gray-500 mt-1">
                    Create a new news article.
                </p>
            </div>

            <a
                href="{{ route('admin.news.index') }}"
                class="px-4 py-2 border rounded-lg hover:bg-gray-50"
            >
                Back
            </a>

        </div>
    </div>


    {{-- Validation Errors --}}
    @if ($errors->any())

        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">

            <div class="font-semibold text-red-700 mb-2">
                Please fix the following errors:
            </div>

            <ul class="list-disc pl-5 text-red-600">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        method="POST"
        action="{{ route('admin.news.store') }}"
    >

        @csrf


        {{-- ========================================= --}}
        {{-- CONTENT --}}
        {{-- ========================================= --}}

        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">

            <h2 class="text-lg font-semibold text-gray-900 mb-6">
                Content
            </h2>


            {{-- Title --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Enter news title"
                >

            </div>


            {{-- Slug --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Slug
                </label>

                <input
                    type="text"
                    name="slug"
                    value="{{ old('slug') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Leave empty to generate automatically"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Example: ldx-elevator-new-project
                </p>

            </div>


            {{-- Content --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Content
                </label>

                <textarea
                    name="content"
                    rows="15"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Write your news content..."
                >{{ old('content') }}</textarea>

            </div>


            {{-- Featured Image --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Featured Image
                </label>

                <input
                    type="text"
                    name="featured_image"
                    value="{{ old('featured_image') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Image path or URL"
                >

            </div>

        </div>


        {{-- ========================================= --}}
        {{-- SEO --}}
        {{-- ========================================= --}}

        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">

            <h2 class="text-lg font-semibold text-gray-900 mb-2">
                SEO
            </h2>

            <p class="text-sm text-gray-500 mb-6">
                Optional SEO settings for search engines and social media.
            </p>


            {{-- SEO Title --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    SEO Title
                </label>

                <input
                    type="text"
                    name="seo_title"
                    value="{{ old('seo_title') }}"
                    maxlength="255"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="SEO title"
                >

                <p class="text-xs text-gray-500 mt-1">
                    If empty, the News Title will be used.
                </p>

            </div>


            {{-- Meta Description --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Meta Description
                </label>

                <textarea
                    name="meta_description"
                    rows="4"
                    maxlength="500"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Write a short description for search engines..."
                >{{ old('meta_description') }}</textarea>

                <p class="text-xs text-gray-500 mt-1">
                    Recommended: around 150–160 characters.
                </p>

            </div>


            {{-- OG Image --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    OG Image
                </label>

                <input
                    type="text"
                    name="og_image"
                    value="{{ old('og_image') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="Image path or URL"
                >

                <p class="text-xs text-gray-500 mt-1">
                    If empty, Featured Image will be used.
                </p>

            </div>


            {{-- Canonical --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Canonical URL
                </label>

                <input
                    type="url"
                    name="canonical_url"
                    value="{{ old('canonical_url') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                    placeholder="https://example.com/news/..."
                >

            </div>

        </div>


        {{-- ========================================= --}}
        {{-- ACTIONS --}}
        {{-- ========================================= --}}

        <div class="flex items-center justify-end gap-3">

            <a
                href="{{ route('admin.news.index') }}"
                class="px-5 py-2.5 border rounded-lg hover:bg-gray-50"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="px-5 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800"
            >
                Create News
            </button>

        </div>

    </form>

</div>

@endsection