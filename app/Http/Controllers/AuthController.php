<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


/**
 * @method static bool attempt(array $credentials, bool $remember = false)
 * @method static void logout()
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.HRlogin');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username'    => 'required|string',
            'password' => 'required'
        ]);

        // محاولة تسجيل الدخول
        if (Auth::attempt($request->only('username', 'password'))) {

            //تحميل بيانات المستخدم
            $user = Auth::user();

            // وضع البيانات داخل Session
            session([
            'user_id'  => $user->user_id,
            'username' => $user->username,
            'role'     => $user->personalInformation->role->type,
    ]);
            if($user->personalInformation->department->department_name=='الموارد البشرية'){
                return redirect()->route('hr.dashboard');
            }
            elseif($user->personalInformation->department->department_name=='التسويق'){
                return redirect()->route('crm.dashboard');
            }
            return redirect()->route('login');
        }

        return back()->with('error','خطأ في اسم المستخدم أو كلمة المرور');
    }

    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('login');
    }
}
