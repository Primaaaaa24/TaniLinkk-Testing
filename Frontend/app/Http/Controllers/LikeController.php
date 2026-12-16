<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class LikeController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Toggle like
    public function toggle(Request $request)
    {
        try {
            $response = $this->callBackendAPI('POST', '/api/likes/toggle', [
                'post_id' => $request->post_id,
                'comment_id' => $request->comment_id,
                'reaction_type' => $request->reaction_type,
            ]);

            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Get likes for a post
    public function index($postId)
    {
        try {
            $response = $this->callBackendAPI('GET', "/api/posts/{$postId}/likes");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
