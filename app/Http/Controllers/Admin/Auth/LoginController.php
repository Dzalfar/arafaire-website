<?php


namespace App\Http\Controllers\Admin\Auth;

use App\Models\Admin;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Validate;
use Illuminate\Support\Facades\Validator;
use Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Redirect;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    /**
     * Show the login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        Redirect::setIntendedUrl(url()->previous());

        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
     public function login(Request $request)
     {
        // dd($request->all());
        $input = $request->all();
        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        $rules = [
            'email' => 'required|string',
            'password' => 'required|string'
        ];

        $pesan = [
            'email.required' => 'Username / Email is required!',
            'password.required' => 'Password is required!',
        ];

        $validator = Validator::make($request->all(), $rules, $pesan);
        if ($validator->fails()){
            return back()->withErrors($validator->errors());
        }else{
            if(auth()->guard('admin')->attempt(array($fieldType => $input['email'], 'password' => $input['password']), true))
            {
                $admin = auth()->guard('admin')->user();
                if ($admin && !$admin->is_active) {
                    auth()->guard('admin')->logout();
                    return back()->withErrors([
                        'email' => 'Your account is currently deactivated. Please contact the Owner.',
                    ]);
                }
                if ($admin) {
                    $admin->update(['last_login_at' => now()]);
                }
                $request->session()->regenerate();
                if ($admin && $admin->isAdminIndonesia()) {
                    return redirect()->route('admin.pekerja.create');
                }
                return redirect()->route('admin.dashboard');
            }else{
                return back()->withErrors([
                    'email' => 'Username / Email atau password salah!',
                ]);
            }
        }

     }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }

}
