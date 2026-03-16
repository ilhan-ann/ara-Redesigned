<?php

namespace App\Http\Controllers\Admin;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdvertisementController extends Controller
{
    public function index()
    {
        $ads = Advertisement::latest()->get();
        return view('admin.advertisements.index', compact('ads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'mimes:jpg,png,jpeg,webp', 'max:4096'],
            'title' => ['nullable', 'string', 'max:100'],
            'url'   => ['nullable', 'url'],
        ]);

        $path = $request->file('image')->store('ads', 'public');

        Advertisement::create([
            'image_path' => $path,
            'title'      => $request->title,
            'url'        => $request->url,
        ]);

        return redirect()->back()->with('success', 'Реклама добавлена');
    }

    public function toggle($id)
    {
        $ad = Advertisement::findOrFail($id);
        $ad->update(['is_active' => !$ad->is_active]);
        return redirect()->back();
    }

    public function destroy($id)
    {
        Advertisement::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Реклама удалена');
    }
}