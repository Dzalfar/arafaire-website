<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use App\Models\Admin;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware(function ($request, $next) {
            $admin = auth()->guard('admin')->user();
            if (!$admin || !$admin->canManageStaff()) {
                abort(403, 'You do not have permission to access Staff & WA Settings.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        return Inertia::render('Staff/Index');
    }

    public function create()
    {
        return Inertia::render('Staff/Form');
    }

    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email',
            'username' => 'required|string|max:191|unique:admins,username',
            'level' => 'required|in:owner,admin_brunei,admin_indonesia',
            'password' => 'required|string|min:8',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $data = new Admin();
            $data->nama = $request->nama;
            $data->email = $request->email;
            $data->username = $request->username;
            $data->no_wa = $request->filled('no_wa') ? trim((string) $request->no_wa) : null;
            $data->level = $request->level ?: 'admin_brunei';
            $data->password = Hash::make($request->password);
            $data->save();

            DB::commit();
            return redirect()->route('admin.staff.index');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $data = Admin::findOrFail($id);

        return Inertia::render('Staff/Show', [
            'data' => $data,
        ]);
    }

    public function edit($id)
    {
        $value = Admin::findOrFail($id);
        return Inertia::render('Staff/Form', [
            'value' => $value,
            'editMode' => true
        ]);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email,' . $id,
            'username' => 'required|string|max:191|unique:admins,username,' . $id,
            'level' => 'required|in:owner,admin_brunei,admin_indonesia',
            'password' => 'nullable|string|min:8',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $data = Admin::findOrFail($id);
            if ((int) auth()->guard('admin')->id() === (int) $data->id && $request->level !== Admin::ROLE_OWNER) {
                DB::rollback();
                return back()->withErrors(['level' => 'Cannot change your own Owner role.']);
            }
            $data->nama = $request->nama;
            $data->email = $request->email;
            $data->username = $request->username;
            $data->no_wa = $request->filled('no_wa') ? trim((string) $request->no_wa) : null;
            $data->level = $request->level ?: $data->level;
            if (!empty($request->password)) {
                $data->password = Hash::make($request->password);
            }
            $data->save();

            DB::commit();
            return redirect()->route('admin.staff.index');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        if ((int) auth()->guard('admin')->id() === (int) $id) {
            return response()->json(['failed' => true, 'errors' => 'Cannot delete the account currently in use!'], 422);
        }

        DB::beginTransaction();
        try {
            Admin::destroy($id);
            DB::commit();
            return response()->json(['failed' => false]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['failed' => true, 'errors' => $e->getMessage()]);
        }
    }

    public function data(Request $request)
    {
        $allowedSorts = ['id', 'nama', 'username', 'email', 'level', 'created_at'];
        $sort = in_array($request->sort, $allowedSorts, true) ? $request->sort : 'id';
        $sortDir = strtolower((string) $request->sortDir) === 'asc' ? 'asc' : 'desc';
        $limit = min(100, max(1, (int) ($request->limit ?: 25)));

        $elq = Admin::when($request->q, function ($query, $search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama', 'LIKE', '%' . $search . '%')
                    ->orWhere('username', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%')
                    ->orWhere('no_wa', 'LIKE', '%' . $search . '%');
            });
        })
        ->orderBy($sort, $sortDir);

        if ($request->page) {
            $data = $elq->paginate($limit);
        } else {
            $data = $elq->get();
        }
        return response()->json($data);
    }
}
