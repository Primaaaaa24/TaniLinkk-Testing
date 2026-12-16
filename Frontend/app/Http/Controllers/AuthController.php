<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle registration (BFF proxy to Backend)
    public function register(Request $request)
    {
        // Bersihkan URL dari kemungkinan double slash
        $url = rtrim($this->apiBaseUrl, '/') . '/api/register';

        try {
            $response = Http::acceptJson()
                ->timeout(10) // Tunggu maksimal 10 detik
                ->post($url, $request->all());

            // Cek jika status code 200-299
            if ($response->successful()) {
                return redirect()->route('login')
                    ->with('success', 'Registrasi berhasil! Silakan login.');
            }

            // Jika API mengirim error (422, 401, 500)
            return back()->withErrors($response->json()['errors'] ?? ['message' => 'API Error: ' . $response->status()])
                ->withInput();
        } catch (\Exception $e) {
            // Tampilkan pesan asli untuk debug jika ini lingkungan lokal
            $errorMessage = config('app.debug') ? $e->getMessage() : 'Gagal terhubung ke server backend';

            return back()->withErrors(['error' => $errorMessage])->withInput();
        }
    }

    // Handle login (BFF proxy to Backend)
    public function login(Request $request)
    {
        try {
            $response = Http::post($this->apiBaseUrl . '/api/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Store token and user data in session
                Session::put('auth_token', $data['token']);
                Session::put('user', $data['user']);

                return redirect()->route('home')->with('success', 'Login berhasil!');
            } else {
                $error = $response->json();
                return back()->withErrors(['error' => $error['error'] ?? 'Login gagal'])->withInput();
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal terhubung ke server'])->withInput();
        }
    }

    // Handle logout
    public function logout(Request $request)
    {
        $token = Session::get('auth_token');

        if ($token) {
            try {
                // Notify Backend to revoke token
                Http::withToken($token)
                    ->post($this->apiBaseUrl . '/api/logout');
            } catch (\Exception $e) {
                // Ignore errors, continue with local logout
            }
        }

        // Clear session
        Session::forget('auth_token');
        Session::forget('user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil');
    }
}