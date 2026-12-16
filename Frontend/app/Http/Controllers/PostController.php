<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class PostController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Get single post
    public function show($id)
    {
        try {
            $response = $this->callBackendAPI('GET', "/api/posts/{$id}");

            // Check if unauthenticated
            if ($this->isUnauthenticated($response)) {
                return $this->handleUnauthenticated();
            }

            if ($response->successful()) {
                $data = $response->json();
                return view('post.show', ['post' => $data['post'], 'user' => Session::get('user')]);
            } else {
                abort(404);
            }
        } catch (\Exception $e) {
            abort(500, 'Gagal memuat post');
        }
    }

    // Update post
    public function update(Request $request, $id)
    {
        try {
            $response = $this->callBackendAPI('PUT', "/api/posts/{$id}", [
                'content' => $request->content,
                'visibility' => $request->visibility,
            ]);

            // Check if unauthenticated
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }

            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                return response()->json($response->json(), $response->status());
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Delete post
    public function destroy($id)
    {
        try {
            $response = $this->callBackendAPI('DELETE', "/api/posts/{$id}");

            // Check if unauthenticated
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }

            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                return response()->json($response->json(), $response->status());
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
