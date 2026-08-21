<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | List
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $news = News::latest()
            ->paginate(20);

        return view(
            'admin.news.index',
            compact('news')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        return view('admin.news.create');
    }


    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:news,slug',
            ],

            'content' => [
                'required',
                'string',
            ],

            'featured_image' => [
                'nullable',
                'string',
                'max:255',
            ],

            'seo_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'og_image' => [
                'nullable',
                'string',
                'max:255',
            ],

            'canonical_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Generate Slug
        |--------------------------------------------------------------------------
        */

        $slug = $validated['slug']
            ?? Str::slug($validated['title']);


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Slug
        |--------------------------------------------------------------------------
        */

        if (
            News::where('slug', $slug)->exists()
        ) {

            $slug .= '-' . Str::lower(
                Str::random(5)
            );

        }


        /*
        |--------------------------------------------------------------------------
        | Create
        |--------------------------------------------------------------------------
        */

        $news = News::create([

            'title' => $validated['title'],

            'slug' => $slug,

            'content' => $validated['content'],

            'featured_image' =>
                $validated['featured_image'] ?? null,

            'is_active' => true,

            'seo_title' =>
                $validated['seo_title'] ?? null,

            'meta_description' =>
                $validated['meta_description'] ?? null,

            'og_image' =>
                $validated['og_image'] ?? null,

            'canonical_url' =>
                $validated['canonical_url'] ?? null,

        ]);


        /*
        |--------------------------------------------------------------------------
        | Activity Log
        |--------------------------------------------------------------------------
        */

        ActivityLogger::log(
            'news.created',
            "Created news #{$news->id}: {$news->title}"
        );


        return redirect()
            ->route('admin.news.index')
            ->with(
                'success',
                'News created successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | View
    |--------------------------------------------------------------------------
    */

    public function show(News $news): View
    {
        return view(
            'admin.news.show',
            compact('news')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(News $news): View
    {
        return view(
            'admin.news.edit',
            compact('news')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        News $news
    ): RedirectResponse {

        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('news', 'slug')
                    ->ignore($news->id),
            ],

            'content' => [
                'required',
                'string',
            ],

            'featured_image' => [
                'nullable',
                'string',
                'max:255',
            ],

            'seo_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'og_image' => [
                'nullable',
                'string',
                'max:255',
            ],

            'canonical_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

        ]);


        $oldTitle = $news->title;


        $slug = $validated['slug']
            ?: Str::slug($validated['title']);


        $news->update([

            'title' => $validated['title'],

            'slug' => $slug,

            'content' => $validated['content'],

            'featured_image' =>
                $validated['featured_image'] ?? null,

            'seo_title' =>
                $validated['seo_title'] ?? null,

            'meta_description' =>
                $validated['meta_description'] ?? null,

            'og_image' =>
                $validated['og_image'] ?? null,

            'canonical_url' =>
                $validated['canonical_url'] ?? null,

        ]);


        ActivityLogger::log(
            'news.updated',
            "Updated news #{$news->id}: {$oldTitle} → {$news->title}"
        );


        return redirect()
            ->route(
                'admin.news.show',
                $news
            )
            ->with(
                'success',
                'News updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Activate
    |--------------------------------------------------------------------------
    */

    public function activate(
        News $news
    ): RedirectResponse {

        $news->update([
            'is_active' => true,
        ]);


        ActivityLogger::log(
            'news.activated',
            "Activated news #{$news->id}: {$news->title}"
        );


        return back()
            ->with(
                'success',
                'News activated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Deactivate
    |--------------------------------------------------------------------------
    */

    public function deactivate(
        News $news
    ): RedirectResponse {

        $news->update([
            'is_active' => false,
        ]);


        ActivityLogger::log(
            'news.deactivated',
            "Deactivated news #{$news->id}: {$news->title}"
        );


        return back()
            ->with(
                'success',
                'News deactivated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(
        News $news
    ): RedirectResponse {

        $id = $news->id;
        $title = $news->title;


        $news->delete();


        ActivityLogger::log(
            'news.deleted',
            "Deleted news #{$id}: {$title}"
        );


        return redirect()
            ->route('admin.news.index')
            ->with(
                'success',
                'News deleted successfully.'
            );
    }
}