<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class ProfileController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Show user profile
    public function show($id)
    {
        try {
            $response = $this->callBackendAPI('GET', "/api/profile/{$id}");

            if ($this->isUnauthenticated($response)) {
                return $this->handleUnauthenticated();
            }

            if ($response->successful()) {
                $data = $response->json();
                return view('profile.show', ['profile' => $data['user'], 'user' => Session::get('user')]);
            } else {
                abort(404);
            }
        } catch (\Exception $e) {
            abort(500, 'Gagal memuat profile');
        }
    }

    // Show edit profile form
    public function edit()
    {
        $user = Session::get('user');
        
        if (!$user) {
            return redirect()->route('login');
        }

        return view('edit-profile', compact('user'));
    }

    // Update profile
    public function update(Request $request)
    {
        try {
            $response = $this->callBackendAPI('PUT', '/api/profile', $request->only([
                'name', 'username', 'bio', 'email', 'password', 'password_confirmation'
            ]));

            if ($this->isUnauthenticated($response)) {
                return $this->handleUnauthenticated();
            }

            if ($response->successful()) {
                $data = $response->json();
                
                // Update user in session
                Session::put('user', $data['user']);

                return back()->with('success', 'Profile berhasil diupdate!');
            } else {
                $errors = $response->json();
                return back()->withErrors($errors);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengupdate profile']);
        }
    }
}
