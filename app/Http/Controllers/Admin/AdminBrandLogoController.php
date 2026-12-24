<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandLogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBrandLogoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'logo' => ['required', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = Storage::disk('local')->putFile('brand_logos', $request->file('logo'));

        BrandLogo::create([
            'name' => trim($validated['name']),
            'image_path' => $path,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
            'sort_order' => (int) (BrandLogo::max('sort_order') ?? 0) + 1,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'brands'])
            ->with('brand_logo_success', 'Brand logo uploaded successfully.');
    }

    public function toggleStatus(BrandLogo $brandLogo): RedirectResponse
    {
        $brandLogo->is_active = ! $brandLogo->is_active;
        $brandLogo->save();

        $statusLabel = $brandLogo->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('admin.dashboard', ['tab' => 'brands'])
            ->with('brand_logo_success', "Brand logo \"{$brandLogo->name}\" has been {$statusLabel}.");
    }

    public function destroy(BrandLogo $brandLogo): RedirectResponse
    {
        if (str_starts_with($brandLogo->image_path, 'brand_logos/') && Storage::disk('local')->exists($brandLogo->image_path)) {
            Storage::disk('local')->delete($brandLogo->image_path);
        }

        $name = $brandLogo->name;
        $brandLogo->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'brands'])
            ->with('brand_logo_success', "Brand logo \"{$name}\" has been deleted.");
    }
}
