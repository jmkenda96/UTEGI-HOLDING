<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function index()
    {
        $images = Image::all();
        return view('admin.images.index', compact('images'));
    }

    public function create()
    {
        return view('admin.images.create');
    }

    public function store(Request $request)
    {
        try {
            $image=$request->validate([
                'image'=>'required|image|mimes:jpg,png,jpeg,webp|max:4096',
            ]);

            if($request->hasFile('image')){
                $image['image']=$request->file('image')->store('images', 'public');
            }

            Image::create($image);

            return redirect()->route('images.index')->with('success', 'Image upload successful!');
        }

        catch(\Exception $e)
        {
            Log::error('Failed ' . $e->getMessage());

            return redirect()->back()->with('failure', 'Image upload failed');
        }
    }

    public function show($id)
    {
        $image = Image::findOrFail($id);
        return view('admin.images.show', compact('image'));
    }

    public function edit($id)
    {
        $image = Image::findOrFail($id);
        return view('admin.images.edit', compact('image'));
    }

    public function update(Request $request, Image $image)
    {
        $new=$request->validate([
            'image'=>'required|image|mimes:jpeg,jpg,png,webp',
        ]);

        if($request->hasFile('image'))
        {
            Storage::disk('public')->delete($image->image);

            $path=$request->file('image')->store('images', 'public');

            $image->update([
                'image'=> $path,
            ]);

            return redirect()->route('images.index')->with('success', 'Image update successful');
        }

        $image->update();
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return redirect()->route('images.index')->with('success', 'Image deleted successfully.');
    }
}
