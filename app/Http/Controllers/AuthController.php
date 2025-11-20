<?php
// authcontroller
// authmiddleware
// model user
// profileadmmincontroller
// profile blade
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnLevel();
        }
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        // if (Auth::attempt($credentials, $request->filled('remember'))) {
        //     $request->session()->regenerate();

        //     // TAMBAHAN BARU: Increment login counter dan set session flag
        //     $user = Auth::user();
        //     $user->incrementLoginCount();

        //     // Set session flag bahwa ini adalah login baru
        //     $sessionLoginKey = 'login_counted_for_user_' . $user->getKey();
        //     $request->session()->put($sessionLoginKey, true);
        //     $request->session()->put($sessionLoginKey . '_timestamp', now()->timestamp);

        //     // Redirect berdasarkan level user
        //     $redirectTo = $this->getRedirectPath();

        //     return redirect()->intended($redirectTo)->with('success', 'Selamat datang, ' . Auth::user()->username);
        // }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Increment login counter - SIMPLIFIED
            $user = Auth::user();
            $user->incrementLoginCount();

            $redirectTo = $this->getRedirectPath();
            return redirect()->intended($redirectTo)
                ->with('success', 'Selamat datang, ' . $user->username);
        }

        return back()->withErrors([
            'username' => 'Username atau password tidak valid.',
        ])->withInput($request->only('username'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        // TAMBAHAN BARU: Hapus session login counter flags
        $user = Auth::user();
        if ($user) {
            $sessionLoginKey = 'login_counted_for_user_' . $user->getKey();
            $request->session()->forget($sessionLoginKey);
            $request->session()->forget($sessionLoginKey . '_timestamp');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout');
    }

    /**
     * Redirect berdasarkan level user setelah login
     */
    private function getRedirectPath()
    {
        $user = Auth::user();

        switch ($user->level) {
            case 'Admin':
                return route('admin.dashboard');
            case 'User':
                return route('mahasiswa.dashboard');
            default:
                return route('dashboard'); // fallback
        }
    }

    /**
     * Redirect berdasarkan level untuk user yang sudah login
     */
    private function redirectBasedOnLevel()
    {
        $user = Auth::user();

        switch ($user->level) {
            case 'Admin':
                return redirect()->route('admin.dashboard');
            case 'User':
                return redirect()->route('mahasiswa.dashboard');
            default:
                return redirect()->route('dashboard'); // fallback
        }
    }

    /**
     * Menampilkan dashboard umum (fallback)
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Redirect ke dashboard yang sesuai berdasarkan level
        switch ($user->level) {
            case 'Admin':
                return redirect()->route('admin.dashboard');
            case 'User':
                return redirect()->route('mahasiswa.dashboard');
            default:
                return view('dashboard', compact('user'));
        }
    }

    /**
     * Menampilkan admin dashboard - DITAMBAH STATISTIK LOGIN
     */
    public function adminDashboard()
    {
        $user = Auth::user();
        $totalUsers = User::count();
        $adminUsers = User::where('level', 'Admin')->count();
        $regularUsers = User::where('level', 'User')->count();
        $recentUsers = User::latest()->take(5)->get();

        // TAMBAHAN BARU: Statistik login
        $totalLogins = User::sum('total_login');
        $mostActiveUsers = User::orderBy('total_login', 'desc')->take(5)->get();
        $recentLogins = User::whereNotNull('last_login_at')
            ->orderBy('last_login_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.index', compact(
            'user',
            'totalUsers',
            'adminUsers',
            'regularUsers',
            'recentUsers',
            'totalLogins',
            'mostActiveUsers',
            'recentLogins'
        ));
    }

    /**
     * Menampilkan mahasiswa dashboard
     */
    public function mahasiswaDashboard()
    {
        $user = Auth::user();

        // Data khusus untuk mahasiswa bisa ditambahkan di sini
        // Contoh: absensi, kegiatan, dll

        return view('mahasiswa.dashboard', compact('user'));
    }

    /**
     * Menampilkan halaman register (opsional)
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle register request (opsional)
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_pengguna' => 'required|string|max:255|unique:tabel_user,kode_pengguna',
            'username' => 'required|string|max:255|unique:tabel_user,username',
            'password' => 'required|string|min:6|confirmed',
            'level' => 'required|in:Admin,User',
        ], [
            'kode_pengguna.required' => 'Kode pengguna wajib diisi',
            'kode_pengguna.unique' => 'Kode pengguna sudah digunakan',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'level.required' => 'Level wajib dipilih',
            'level.in' => 'Level tidak valid',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'kode_pengguna' => $request->kode_pengguna,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'total_login' => 0, // Set default nilai
        ]);

        Auth::login($user);

        // TAMBAHAN BARU: Increment login setelah register
        $user->incrementLoginCount();

        // Redirect berdasarkan level setelah register
        $redirectTo = $this->getRedirectPath();

        return redirect($redirectTo)->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->username);
    }

    /**
     * TAMBAHAN BARU: Method untuk melihat statistik login user
     */
    public function loginStats()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $stats = [
            'total_users' => User::count(),
            'total_logins' => User::sum('total_login'),
            'average_logins' => User::avg('total_login'),
            'most_active_user' => User::orderBy('total_login', 'desc')->first(),
            'users_never_login' => User::where('total_login', 0)->count(),
            'users_by_login_range' => [
                'never_login' => User::where('total_login', 0)->count(),
                'low_activity' => User::whereBetween('total_login', [1, 5])->count(),
                'medium_activity' => User::whereBetween('total_login', [6, 20])->count(),
                'high_activity' => User::where('total_login', '>', 20)->count(),
            ],
            'recent_logins' => User::whereNotNull('last_login_at')
                ->orderBy('last_login_at', 'desc')
                ->take(20)
                ->get()
        ];

        return view('admin.login-stats', compact('stats', 'user'));
    }
}
