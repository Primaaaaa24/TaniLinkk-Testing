<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class FriendshipController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Get all friends
    public function index()
    {
        try {
            $response = $this->callBackendAPI('GET', '/api/friends');
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Get pending requests
    public function pending()
    {
        try {
            $response = $this->callBackendAPI('GET', '/api/friends/pending');
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Send friend request
    public function sendRequest(Request $request)
    {
        try {
            $response = $this->callBackendAPI('POST', '/api/friends/request', [
                'friend_id' => $request->friend_id,
            ]);
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Accept friend request
    public function acceptRequest($id)
    {
        try {
            $response = $this->callBackendAPI('POST', "/api/friends/{$id}/accept");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Reject friend request
    public function rejectRequest($id)
    {
        try {
            $response = $this->callBackendAPI('POST', "/api/friends/{$id}/reject");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Remove friend
    public function destroy($id)
    {
        try {
            $response = $this->callBackendAPI('DELETE', "/api/friends/{$id}");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
