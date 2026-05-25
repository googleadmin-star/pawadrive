<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use App\Services\GoogleWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    protected AuditService $auditService;
    protected GoogleWorkspaceService $googleWorkspace;

    public function __construct(AuditService $auditService, GoogleWorkspaceService $googleWorkspace)
    {
        $this->auditService = $auditService;
        $this->googleWorkspace = $googleWorkspace;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email', 'https://www.googleapis.com/auth/drive'])
            ->with(['hd' => 'bowdi.org'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['google' => 'Google authentication failed. Please try again.']);
        }

        $email = $googleUser->getEmail();

        if (!str_ends_with($email, '@bowdi.org')) {
            return redirect()->route('login')->withErrors(['google' => 'Only @bowdi.org email addresses are allowed.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'is_active' => true,
            ]);
        } else {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'name' => $googleUser->getName(),
            ]);
        }

        if (!$user->is_active) {
            return redirect()->route('login')->withErrors(['email' => 'Your account has been deactivated.']);
        }

        Auth::login($user, true);

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $this->auditService->logLogin($user->id);

        return redirect()->intended(route('dashboard'));
    }

    public function showPasswordForm()
    {
        return view('auth.password-login');
    }

    public function passwordLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = $request->email;

        if (!str_ends_with($email, '@bowdi.org')) {
            return back()->withErrors(['email' => 'Only @bowdi.org email addresses are allowed.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !$user->password || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account has been deactivated.']);
        }

        Auth::login($user, $request->boolean('remember'));

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $this->auditService->logLogin($user->id);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $this->auditService->logLogout(auth()->id());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
