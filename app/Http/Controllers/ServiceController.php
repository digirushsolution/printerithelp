<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller {
    public function index() {
        $services = Service::orderBy('id', 'desc')->get();
        return view('admin.services.list', compact('services'));
    }

    public function create() {
        return view('admin.services.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'brand' => 'required',
        'slug' => 'nullable|string|max:255',
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp',
        'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp',
        'description' => 'nullable|string',
        'status' => 'nullable|in:active,inactive',
        'meta_title' => 'nullable',
        'meta_keyword' => 'nullable',
        'meta_description' => 'nullable',
        'schema' => 'nullable',
    ]);

    // Handle icon upload to public folder
    if ($request->hasFile('icon')) {
        $icon = $request->file('icon');
        $iconName = time() . '_' . uniqid() . '.' . $icon->getClientOriginalExtension();
        $icon->move(public_path('services/icons'), $iconName);
        $validated['icon'] = 'services/icons/' . $iconName;
    }

    // Handle banner image upload to public folder
    if ($request->hasFile('banner_image')) {
        $banner = $request->file('banner_image');
        $bannerName = time() . '_' . uniqid() . '.' . $banner->getClientOriginalExtension();
        $banner->move(public_path('services/banners'), $bannerName);
        $validated['banner_image'] = 'services/banners/' . $bannerName;
    }

    $validated['status'] = $validated['status'] ?? 'active';
    $validated['slug'] = $validated['slug'] ?? Str::slug($validated['service_name']);

    Service::create($validated);

    return redirect()->route('services.index')->with('success', 'Service created successfully.');
}

    public function edit(Service $service) {

        return view('admin.services.edit', compact('service'));
    }

   public function update(Request $request, Service $service)
{
    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'brand' => 'required',
        'slug' => 'nullable|string|max:255',
        'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp',
        'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp',
        'description' => 'nullable|string',
        'status' => 'nullable|in:active,inactive',
        'meta_title' => 'nullable',
        'meta_keyword' => 'nullable',
        'meta_description' => 'nullable',
        'schema'=> 'nullable'
    ]);

    // Handle icon upload
    if ($request->hasFile('icon')) {
        // Delete old icon from public folder
        if ($service->icon && File::exists(public_path($service->icon))) {
            File::delete(public_path($service->icon));
        }

        $icon = $request->file('icon');
        $iconName = time() . '_' . uniqid() . '.' . $icon->getClientOriginalExtension();
        $icon->move(public_path('services/icons'), $iconName);
        $validated['icon'] = 'services/icons/' . $iconName;
    }

    // Handle banner image upload
    if ($request->hasFile('banner_image')) {
        // Delete old banner from public folder
        if ($service->banner_image && File::exists(public_path($service->banner_image))) {
            File::delete(public_path($service->banner_image));
        }

        $banner = $request->file('banner_image');
        $bannerName = time() . '_' . uniqid() . '.' . $banner->getClientOriginalExtension();
        $banner->move(public_path('services/banners'), $bannerName);
        $validated['banner_image'] = 'services/banners/' . $bannerName;
    }

    $validated['slug'] = $validated['slug'] ?? Str::slug($validated['service_name']);
    $validated['status'] = $validated['status'] ?? 'active';

    $service->update($validated);

    return redirect()->route('services.index')->with('success', 'Service updated successfully.');
}

    public function destroy(Service $service) {
        if ($service->icon) {
            Storage::disk('public')->delete($service->icon);
        }
        if ($service->banner_image) {
            Storage::disk('public')->delete($service->banner_image);
        }
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }
}

