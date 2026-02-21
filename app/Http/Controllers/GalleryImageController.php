<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use App\Models\Gallery;  
class GalleryImageController extends Controller
{
    public function index(){
        $gallery_images = GalleryImage::all();
        return view('gallery_image.index',compact('gallery_images'));
    }

  public function create()
{
    $galleries = Gallery::all();
    return view('gallery_image.create', compact('galleries'));
}

    public function store(Request $request){
        $request->validate([
            'gallery_id' => 'required|exists:gallery,id',
            'image_path' => 'required',
            'description' => 'nullable'
        ]);
        GalleryImage::create($request->post());
        return redirect()->route('gallery_image.index')->with('success','Gallery Image has been added');
    }
    public function edit(GalleryImage $gallery_image)
{
    $galleries = Gallery::all();
    return view('gallery_image.edit', compact('gallery_image', 'galleries'));
}
    public function update(Request $request,GalleryImage $gallery_image){
        $request->validate([
            'gallery_id' => 'required|exists:gallery,id',
            'image_path' => 'required',
            'description' => 'nullable'
        ]);
        $gallery_image->fill($request->post())->save();
        return redirect()->route('gallery_image.index')->with('success','Gallery Image has been updated');
    }
    public function destroy(GalleryImage $gallery_image){
        $gallery_image->delete();
        return redirect()->route('gallery_image.index')->with('success','Gallery Image has been deleted');
    }
}