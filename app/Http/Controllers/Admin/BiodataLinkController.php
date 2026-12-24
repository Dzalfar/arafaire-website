<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Country;
use App\Models\BiodataLink;
use App\Models\ActivityLog;

class BiodataLinkController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.role:owner']);
    }

    public function index()
    {
        return Inertia::render('BiodataLink/Index', [
            'countries' => Country::orderBy('name')->get(),
            'links' => BiodataLink::with('country')->latest('id')->get(),
        ]);
    }

    public function storeCountry(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'iso_code' => strtoupper(trim((string) $request->input('iso_code'))),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'iso_code' => 'required|string|max:10|unique:countries,iso_code',
        ], [
            'name.required' => 'Country name is required.',
            'iso_code.required' => 'ISO code is required.',
            'iso_code.unique' => 'This country ISO code already exists.',
        ]);

        $country = Country::create([
            'name' => $data['name'],
            'iso_code' => $data['iso_code'],
            'is_active' => true,
        ]);

        ActivityLog::record('country.created', Country::class, $country->id, ['name' => $country->name]);

        return redirect()->route('admin.biodata-links.index')->with('success', 'Country added successfully.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'expires_at' => 'nullable|date',
        ], [
            'country_id.required' => 'Please select a country.',
        ]);

        $link = BiodataLink::create([
            'country_id' => $data['country_id'],
            'token' => Str::random(40),
            'is_active' => true,
            'expires_at' => $data['expires_at'] ?: null,
            'created_by' => auth()->guard('admin')->id(),
        ]);

        ActivityLog::record('biodata_link.created', BiodataLink::class, $link->id, [
            'country_id' => $link->country_id,
        ]);

        return redirect()->route('admin.biodata-links.index')->with('success', 'Country biodata link created successfully.');
    }

    public function toggle($id)
    {
        $link = BiodataLink::findOrFail($id);
        $link->update(['is_active' => !$link->is_active]);

        ActivityLog::record('biodata_link.toggled', BiodataLink::class, $link->id, [
            'is_active' => $link->is_active,
        ]);

        return redirect()->route('admin.biodata-links.index')->with('success', 'Link status updated successfully.');
    }

    public function regenerate($id)
    {
        $link = BiodataLink::findOrFail($id);
        $link->update([
            'token' => Str::random(40),
            'is_active' => true,
        ]);

        ActivityLog::record('biodata_link.regenerated', BiodataLink::class, $link->id);

        return redirect()->route('admin.biodata-links.index')->with('success', 'New token generated successfully (old link deactivated).');
    }

    public function destroy($id)
    {
        $link = BiodataLink::findOrFail($id);
        ActivityLog::record('biodata_link.deleted', BiodataLink::class, $link->id);
        $link->delete();

        return redirect()->route('admin.biodata-links.index')->with('success', 'Link deleted successfully.');
    }
}
