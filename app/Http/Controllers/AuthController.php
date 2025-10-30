<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = (bool) $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            // Nếu chưa xác thực email, chuyển tới trang yêu cầu xác thực
            if (! Auth::user() || ! Auth::user() instanceof \App\Models\User) {
                Auth::logout();
                return back()->withErrors(['email' => 'Có lỗi xảy ra. Vui lòng thử lại.']);
            }
            // Nếu chưa xác thực email và KHÔNG phải admin thì yêu cầu xác thực
            if (is_null(Auth::user()->email_verified_at) && Auth::user()->role !== 'admin') {
                return redirect()->route('verification.notice')
                                 ->with('message', 'Bạn cần xác thực email trước khi sử dụng tài khoản.');
            }
            return $this->redirectBasedOnRole();
        }

        return redirect()->back()
            ->withErrors(['email' => 'Thông tin đăng nhập không chính xác.'])
            ->withInput();
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'terms' => 'accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
        ]);
        // Gửi email xác thực (không để lỗi gửi mail làm hỏng quá trình đăng ký)
        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::error('Send verification email failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }
        Auth::login($user);

        return redirect()->route('verification.notice')
                         ->with('success', 'Vui lòng kiểm tra email để xác thực tài khoản.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home');
    }

    private function redirectBasedOnRole()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }
}

