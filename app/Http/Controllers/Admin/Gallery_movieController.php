<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Gallery_movie;
use App\Models\Movie;
use Illuminate\Http\Request;

class Gallery_movieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gallery_movie=Gallery_movie::all();
        return view("Admin.gallery.index" , compact('gallery_movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = Movie::all();
        $gallery = Gallery::all();
        return view("Admin.gallery.create" , compact(['gallery','movies']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => ['required'],
            'gallery_id' => ['required'],
        ]);
        Gallery_movie::create([
            'movie_id' => $validated['movie_id'] ,
            'gallery_id' => $validated['gallery_id'] ,
        ]);
        return redirect('Admin/gallery/')->with('status', 'با موفقیت ثبت شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gallery_movie=Gallery_movie::findOrFail($id);
        $movies = Movie::all();
        $gallery = Gallery::all();

        return view("Admin.gallery.edit", compact('gallery_movie', 'movies', 'gallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery_movie=Gallery_movie::findOrFail($id);
        $validated = $request->validate([
            'movie_id' => ['required'],
            'gallery_id' => ['required'],
        ]);

        $gallery_movie->update($validated);
        return redirect('Admin/gallery/')->with('status', 'با موفقیت ویرایش شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gallery_movie::findOrFail($id)->delete();
        return redirect()->route('gallery.index')->with('status', 'خبر با موفقیت حذف شد.');
    }
}
