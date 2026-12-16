<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Traits\CallsBackendAPI;

class MessageController extends Controller
{
    use CallsBackendAPI;
    
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
    }

    // Show messages page
    public function index()
    {
        $user = Session::get('user');
        
        if (!$user) {
            return redirect()->route('login');
        }

        return view('messages', compact('user'));
    }

    // Get all conversations
    public function conversations()
    {
        try {
            $response = $this->callBackendAPI('GET', '/api/conversations');
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Get messages in a conversation
    public function messages($conversationId)
    {
        try {
            $response = $this->callBackendAPI('GET', "/api/conversations/{$conversationId}/messages");
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    // Send message
    public function send(Request $request)
    {
        try {
            $response = $this->callBackendAPI('POST', '/api/messages', [
                'conversation_id' => $request->conversation_id,
                'recipient_id' => $request->recipient_id,
                'content' => $request->content,
            ]);
            
            if ($this->isUnauthenticated($response)) {
                return response()->json(['error' => 'Unauthorized', 'redirect' => route('login')], 401);
            }
            
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error'], 500);
        }
    }
}
