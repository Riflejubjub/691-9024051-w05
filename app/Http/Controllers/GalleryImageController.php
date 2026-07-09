<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;

class GalleryImageController extends Controller
{
    public function index()
    {
        $gallery_images = GalleryImage::with('gallery')->get();

        return view('gallery_image.index', compact('gallery_images'));
    }
}