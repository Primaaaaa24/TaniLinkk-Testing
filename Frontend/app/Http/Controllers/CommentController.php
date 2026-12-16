<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class CommentController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Get comments for a post
    public function index($postId)
    {
        try {
            $response = $this->callBackendAPI('GET', "/api/posts/{$postId}/comments");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Create comment
    public function store(Request $request)
    {
        try {
            $response = $this->callBackendAPI('POST', '/api/comments', [
                'post_id' => $request->post_id,
                'content' => $request->content,
                'parent_id' => $request->parent_id,
            ]);

            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Delete comment
    public function destroy($id)
    {
        try {
            $response = $this->callBackendAPI('DELETE', "/api/comments/{$id}");

            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
