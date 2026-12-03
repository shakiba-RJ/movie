<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Movie;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gallery=Gallery::all();
        return view("Admin.gallery.index" , compact('gallery'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = Movie::all();
        return view("Admin.gallery.create" , compact(['movies']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required' , 'min:3'],
            'movie_id' => ['required'],
            'image' => ['required' , 'mimes:jpg,jpeg,png'],
            'status' => ['required'],
        ]);

        $path=$request->file('image')->store('gallery' , 'public');

        Gallery::create([
            'title' => $validated['title'] ,
            'movie_id' => $validated['movie_id'] ,
            'image' => $path,
            'status' => $validated['status'] ,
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
        $movies = Movie::all();
        $gallery = Gallery::findOrFail($id);

        return view("Admin.gallery.edit" , compact(['gallery' , 'movies']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required' , 'min:3'],
            'movie_id' => ['required'],
            'image' => ['mimes:jpg,jpeg,png'],
            'status' => ['required'],
        ]);

        if($request->file('image') !== null){
            $validated["image"]=$request->file('image')->store('gallery' , 'public');
        }else{
            unset($validated["image"]);
        }

        $gallery->update($validated);

        return redirect('Admin/gallery/')->with('status', 'با موفقیت ویرایش شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gallery::findOrFail($id)->delete();

        return redirect()->route('gallery.index')->with('status', 'با موفقیت حذف شد.');
    }
}
