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
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'iso_code' => 'required|string|max:10|unique:countries,iso_code',
        ]);

        $country = Country::create([
            'name' => $data['name'],
            'iso_code' => strtoupper($data['iso_code']),
            'is_active' => true,
        ]);

        ActivityLog::record('country.created', Country::class, $country->id, ['name' => $country->name]);

        return back()->with('success', 'Negara berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'expires_at' => 'nullable|date',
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

        return back()->with('success', 'Link halaman biodata negara berhasil dibuat.');
    }

    public function toggle($id)
    {
        $link = BiodataLink::findOrFail($id);
        $link->update(['is_active' => !$link->is_active]);

        ActivityLog::record('biodata_link.toggled', BiodataLink::class, $link->id, [
            'is_active' => $link->is_active,
        ]);

        return back()->with('success', 'Status link berhasil diperbarui.');
    }

    public function regenerate($id)
    {
        $link = BiodataLink::findOrFail($id);
        $link->update([
            'token' => Str::random(40),
            'is_active' => true,
        ]);

        ActivityLog::record('biodata_link.regenerated', BiodataLink::class, $link->id);

        return back()->with('success', 'Token link baru berhasil dibuat (link lama dinonaktifkan).');
    }

    public function destroy($id)
    {
        $link = BiodataLink::findOrFail($id);
        ActivityLog::record('biodata_link.deleted', BiodataLink::class, $link->id);
        $link->delete();

        return back()->with('success', 'Link berhasil dihapus.');
    }
}
