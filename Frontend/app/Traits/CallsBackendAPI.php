<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

trait CallsBackendAPI
{
    /**
     * Make an authenticated HTTP request to Backend API
     * 
     * @param string $method HTTP method (GET, POST, PUT, DELETE, etc.)
     * @param string $endpoint API endpoint (e.g., '/api/home')
     * @param array $data Request data
     * @param array $files Files to attach (multipart)
     * @return \Illuminate\Http\Client\Response
     */
    protected function callBackendAPI($method, $endpoint, $data = [], $files = [])
    {
        $token = Session::get('auth_token');
        $apiBaseUrl = env('API_BASE_URL', 'http://127.0.0.1:8001');
        
        $url = $apiBaseUrl . $endpoint;
        
        // Build HTTP request with token
        $httpRequest = Http::withToken($token)
            ->timeout(30);
        
        // Attach files if any
        foreach ($files as $fieldName => $fileData) {
            $httpRequest = $httpRequest->attach(
                $fieldName,
                $fileData['contents'],
                $fileData['filename']
            );
        }
        
        // Make the request based on method
        $method = strtoupper($method);
        
        switch ($method) {
            case 'GET':
                return $httpRequest->get($url, $data);
            case 'POST':
                return $httpRequest->post($url, $data);
            case 'PUT':
                return $httpRequest->put($url, $data);
            case 'DELETE':
                return $httpRequest->delete($url, $data);
            case 'PATCH':
                return $httpRequest->patch($url, $data);
            default:
                throw new \InvalidArgumentException("Unsupported HTTP method: {$method}");
        }
    }
    
    /**
     * Check if Backend API response indicates authentication failure
     * 
     * @param \Illuminate\Http\Client\Response $response
     * @return bool
     */
    protected function isUnauthenticated($response)
    {
        return $response->status() === 401;
    }
    
    /**
     * Handle unauthenticated response by clearing session and redirecting
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function handleUnauthenticated()
    {
        // Clear session
        Session::forget('auth_token');
        Session::forget('user');
        
        return redirect()->route('login')
            ->withErrors(['error' => 'Sesi Anda telah berakhir. Silakan login kembali.']);
    }
}
