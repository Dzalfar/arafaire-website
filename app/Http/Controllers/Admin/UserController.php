<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin']);
    }

    public function profile()
    {
        $user = auth()->guard('admin')->user();
        $data = Admin::where('id', $user->id)->first();

        return Inertia::render('Profile', [
            'data' => $data,
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->guard('admin')->user();

        $rules = [
            'nama' => 'required',
            'email' => 'required|unique:admins,email,' . $user->id,
            'username' => 'required|unique:admins,username,' . $user->id,
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        DB::beginTransaction();
        try {
            $data = Admin::where('id', $user->id)->first();
            $data->nama = $request->nama;
            $data->email = $request->email;
            $data->username = $request->username;
            if ($request->has('no_wa')) {
                $data->no_wa = $request->no_wa;
            }
            $data->save();
        } catch (\Exception $e) {
            DB::rollback();
            return back();
        }
        DB::commit();
        return redirect()->route('admin.profile');
    }

    public function password()
    {
        return Inertia::render('Password');
    }

    public function passwordUpdate(Request $request)
    {
        $rules = [
            'current_password' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ];

        $validator = Validator::make($request->all(), $rules, [
            'current_password.required' => 'Current password is required!',
            'password.required' => 'New password is required!',
            'password.min' => 'New password must be at least 6 characters!',
            'password.confirmed' => 'Password confirmation does not match!',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        $user = auth()->guard('admin')->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect!']);
        }

        DB::beginTransaction();
        try {
            $data = Admin::where('id', $user->id)->first();
            $data->password = Hash::make($request->password);
            $data->save();
        } catch (\Exception $e) {
            DB::rollback();
            return back();
        }
        DB::commit();
        return redirect()->route('admin.password')->with('success', 'Password updated successfully!');
    }
}
