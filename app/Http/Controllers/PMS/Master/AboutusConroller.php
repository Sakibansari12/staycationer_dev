<?php

namespace App\Http\Controllers\PMS\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;  
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class AboutusConroller extends Controller
{
    public function form($id=null)
{
    $detail = AboutUs::first();
    return view('pms.master.aboutus.form', compact('detail'));
}


   public function save(Request $request)
{
    // dd($request->all());
    // Validate required fields
    $request->validate([
        'title' => 'required|string|max:255',
        'short_description' => 'required',
        'properties' => 'required|string|max:255',
        'properties_count' => 'required',
        'happy_guests' => 'required',
        'happy_guests_count' => 'required',
        'hosting_experience' => 'required',
        'hosting_experience_count' => 'required',
        'short_description' => 'required',
        'description' => 'required',
        'image' => $request->id ? 'nullable|image|mimes:jpg,jpeg,png,webp' : 'required|image|mimes:jpg,jpeg,png,webp',
        'properties_icon' => $request->id ? 'nullable|image|mimes:jpg,jpeg,png,webp' : 'required|image|mimes:jpg,jpeg,png,webp',
        'happy_guests_icon' => $request->id ? 'nullable|image|mimes:jpg,jpeg,png,webp' : 'required|image|mimes:jpg,jpeg,png,webp',
        'hosting_experience_icon' => $request->id ? 'nullable|image|mimes:jpg,jpeg,png,webp' : 'required|image|mimes:jpg,jpeg,png,webp',
    ]);

    // Get or create model
    $item = AboutUs::firstOrNew(['id' => $request->id]);

    // Assign basic fields
    $item->title = $request->title;
    $item->short_description = $request->short_description;
    $item->properties = $request->properties;
    $item->properties_count = $request->properties_count;
    $item->happy_guests = $request->happy_guests;
    $item->happy_guests_count = $request->happy_guests_count;
    $item->hosting_experience = $request->hosting_experience;
    $item->hosting_experience_count = $request->hosting_experience_count;
    $item->description = $request->description;

 
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = 'aboutus_image_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

   
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $file->storeAs('aboutus/images', $filename, 'public');
        $item->image = 'aboutus/images/' . $filename;
    }


    if ($request->hasFile('properties_icon')) {
        $file = $request->file('properties_icon');
        $filename = 'properties_icon_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

        if ($item->properties_icon && Storage::disk('public')->exists($item->properties_icon)) {
            Storage::disk('public')->delete($item->properties_icon);
        }

        $file->storeAs('aboutus/icons', $filename, 'public');
        $item->properties_icon = 'aboutus/icons/' . $filename;
    }


    if ($request->hasFile('happy_guests_icon')) {
        $file = $request->file('happy_guests_icon');
        $filename = 'happy_guests_icon_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

        if ($item->happy_guests_icon && Storage::disk('public')->exists($item->happy_guests_icon)) {
            Storage::disk('public')->delete($item->happy_guests_icon);
        }

        $file->storeAs('aboutus/icons', $filename, 'public');
        $item->happy_guests_icon = 'aboutus/icons/' . $filename;
    }

   
    if ($request->hasFile('hosting_experience_icon')) {
        $file = $request->file('hosting_experience_icon');
        $filename = 'hosting_experience_icon_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

        if ($item->hosting_experience_icon && Storage::disk('public')->exists($item->hosting_experience_icon)) {
            Storage::disk('public')->delete($item->hosting_experience_icon);
        }

        $file->storeAs('aboutus/icons', $filename, 'public');
        $item->hosting_experience_icon = 'aboutus/icons/' . $filename;
    }

    
    $item->save();

    return redirect()->route('pms.aboutus.form')
        ->with('success', $request->id ? 'About Us updated successfully.' : 'About Us saved successfully.');
}
}
