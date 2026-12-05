<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkPreferenceController extends Controller
{
    public function index()
    {
        return response()->json([
            'list' => WorkPreference::orderedList(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('work_preferences', 'name')],
        ], [
            'name.required' => 'Work preference name is required.',
            'name.unique' => 'This work preference already exists.',
            'name.max' => 'Work preference name may not exceed 120 characters.',
        ]);

        $nextOrder = (int) (WorkPreference::max('sort_order') ?? 0) + 1;
        $item = WorkPreference::create([
            'name' => $validated['name'],
            'sort_order' => $nextOrder,
        ]);

        return response()->json([
            'item' => $item->only(['id', 'name', 'sort_order']),
            'list' => WorkPreference::orderedList(),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $item = WorkPreference::findOrFail($id);
        $request->merge(['name' => trim((string) $request->input('name'))]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('work_preferences', 'name')->ignore($item->id),
            ],
        ], [
            'name.required' => 'Work preference name is required.',
            'name.unique' => 'This work preference already exists.',
            'name.max' => 'Work preference name may not exceed 120 characters.',
        ]);

        $oldName = $item->name;
        $newName = $validated['name'];

        DB::transaction(function () use ($item, $oldName, $newName) {
            $item->name = $newName;
            $item->save();

            // Sync renamed preference in existing pekerja records
            if ($oldName !== $newName) {
                DB::table('pekerja')
                    ->whereNotNull('work_preferences')
                    ->select('id', 'work_preferences')
                    ->orderBy('id')
                    ->chunk(100, function ($rows) use ($oldName, $newName) {
                        foreach ($rows as $row) {
                            $prefs = json_decode($row->work_preferences, true);
                            if (!is_array($prefs) || !in_array($oldName, $prefs, true)) {
                                continue;
                            }
                            $updated = [];
                            foreach ($prefs as $p) {
                                $val = ($p === $oldName) ? $newName : $p;
                                if (!in_array($val, $updated, true)) {
                                    $updated[] = $val;
                                }
                            }
                            DB::table('pekerja')
                                ->where('id', $row->id)
                                ->update(['work_preferences' => json_encode($updated)]);
                        }
                    });
            }
        });

        return response()->json([
            'item' => $item->only(['id', 'name', 'sort_order']),
            'old_name' => $oldName,
            'list' => WorkPreference::orderedList(),
        ]);
    }

    public function destroy($id)
    {
        $item = WorkPreference::findOrFail($id);
        $deletedName = $item->name;
        $item->delete();

        return response()->json([
            'deleted_name' => $deletedName,
            'list' => WorkPreference::orderedList(),
        ]);
    }
}
