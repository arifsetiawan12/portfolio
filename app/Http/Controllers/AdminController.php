<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $images = Image::orderBy('type')->orderBy('order')->get();
        return view('admin.index', compact('images'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'type' => 'required|in:profile,portfolio,gallery',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $filename, 'public');

            Image::create([
                'type' => $request->type,
                'title' => $request->title,
                'description' => $request->description,
                'filename' => $filename,
                'path' => $path,
                'order' => Image::where('type', $request->type)->max('order') + 1,
            ]);

            return redirect()->back()->with('success', 'Gambar berhasil diupload!');
        }

        return redirect()->back()->with('error', 'Gagal upload gambar');
    }

    public function delete($id)
    {
        $image = Image::findOrFail($id);
        
        // Delete file from storage
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }
        
        $image->delete();
        
        return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|exists:images,id',
            'images.*.order' => 'required|integer',
        ]);

        foreach ($request->images as $imageData) {
            Image::where('id', $imageData['id'])->update(['order' => $imageData['order']]);
        }

        return response()->json(['success' => true]);
    }

    public function toggle($id)
    {
        $image = Image::findOrFail($id);
        $image->is_active = !$image->is_active;
        $image->save();
        
        return redirect()->back()->with('success', 'Status gambar berhasil diubah!');
    }
}
