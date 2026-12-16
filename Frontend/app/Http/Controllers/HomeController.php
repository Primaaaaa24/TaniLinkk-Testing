<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class HomeController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Get all posts and display home view
    public function index(Request $request)
    {
        try {
            // Call Backend API with authentication token
            $response = $this->callBackendAPI('GET', '/api/home');

            // Check if unauthenticated
            if ($this->isUnauthenticated($response)) {
                return $this->handleUnauthenticated();
            }

            if ($response->successful()) {
                $data = $response->json();
                $posts = $data['posts'] ?? [];
                $user = Session::get('user');

                return view('home', compact('posts', 'user'));
            } else {
                return view('home', ['posts' => [], 'user' => Session::get('user')]);
            }
        } catch (\Exception $e) {
            return view('home', [
                'posts' => [], 
                'user' => Session::get('user'), 
                'error' => 'Gagal memuat posts: ' . $e->getMessage()
            ]);
        }
    }

    // Create post (BFF proxy)
    public function postStore(Request $request)
    {
        $token = Session::get('auth_token');

        if (!$token) {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu']);
        }

        try {
            $requestData = [
                'content' => $request->content,
            ];

            // Prepare files array for trait
            $files = [];
            
            if ($request->hasFile('image')) {
                $files['image'] = [
                    'contents' => file_get_contents($request->file('image')->getRealPath()),
                    'filename' => $request->file('image')->getClientOriginalName()
                ];
            }

            if ($request->hasFile('video')) {
                $files['video'] = [
                    'contents' => file_get_contents($request->file('video')->getRealPath()),
                    'filename' => $request->file('video')->getClientOriginalName()
                ];
            }

            // Call Backend API
            $response = $this->callBackendAPI('POST', '/api/posts', $requestData, $files);

            // Check if unauthenticated
            if ($this->isUnauthenticated($response)) {
                return $this->handleUnauthenticated();
            }

            if ($response->successful()) {
                return redirect()->route('home')->with('success', 'Post berhasil dibuat!');
            } else {
                $errors = $response->json();
                return back()->withErrors($errors);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal membuat post: ' . $e->getMessage()]);
        }
    }
}