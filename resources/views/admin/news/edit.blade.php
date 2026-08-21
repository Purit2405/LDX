@extends('layouts.admin.app')

@section('title', 'Edit News')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-2xl font-bold">
                Edit News
            </h1>

            <p class="text-gray-500 mt-1">
                Update this news article.
            </p>

        </div>

        <a
            href="{{ route('admin.news.show', $news) }}"
            class="px-4 py-2 border rounded-lg"
        >
            Back
        </a>

    </div>


    @if ($errors->any())

        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">

            <ul class="list-disc pl-5 text-red-600">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        method="POST"
        action="{{ route('admin.news.update', $news) }}"
    >

        @csrf
        @method('PUT')


        {{-- CONTENT --}}

        <div class="bg-white border rounded-xl shadow-sm p-6 mb-6">

            <h2 class="text-lg font-semibold mb-6">
                Content
            </h2>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $news->title) }}"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Slug
                </label>

                <input
                    type="text"
                    name="slug"
                    value="{{ old('slug', $news->slug) }}"
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Content
                </label>

                <textarea
                    name="content"
                    rows="15"
                    required
                    class="w-full rounded-lg border-gray-300"
                >{{ old('content', $news->content) }}</textarea>

            </div>


            <div>

                <label class="block text-sm font-medium mb-2">
                    Featured Image
                </label>

                <input
                    type="text"
                    name="featured_image"
                    value="{{ old('featured_image', $news->featured_image) }}"
                    class="w-full rounded-lg border-gray-300"
                >

            </div>

        </div>


        {{-- SEO --}}

        <div class="bg-white border rounded-xl shadow-sm p-6 mb-6">

            <h2 class="text-lg font-semibold mb-6">
                SEO
            </h2>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    SEO Title
                </label>

                <input
                    type="text"
                    name="seo_title"
                    value="{{ old('seo_title', $news->seo_title) }}"
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    Meta Description
                </label>

                <textarea
                    name="meta_description"
                    rows="4"
                    class="w-full rounded-lg border-gray-300"
                >{{ old('meta_description', $news->meta_description) }}</textarea>

            </div>


            <div class="mb-5">

                <label class="block text-sm font-medium mb-2">
                    OG Image
                </label>

                <input
                    type="text"
                    name="og_image"
                    value="{{ old('og_image', $news->og_image) }}"
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            <div>

                <label class="block text-sm font-medium mb-2">
                    Canonical URL
                </label>

                <input
                    type="url"
                    name="canonical_url"
                    value="{{ old('canonical_url', $news->canonical_url) }}"
                    class="w-full rounded-lg border-gray-300"
                >

            </div>

        </div>


        <div class="flex justify-end gap-3">

            <a
                href="{{ route('admin.news.show', $news) }}"
                class="px-5 py-2.5 border rounded-lg"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="px-5 py-2.5 bg-gray-900 text-white rounded-lg"
            >
                Save Changes
            </button>

        </div>

    </form>

</div>

@endsection