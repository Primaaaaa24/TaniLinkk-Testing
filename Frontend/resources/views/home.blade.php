@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
            <p class="font-bold flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if(isset($error))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
            <p>{{ $error }}</p>
        </div>
    @endif

    <!-- Tombol Create New Post -->
    <div class="mb-6">
        <button class="btn-primary font-bold py-2 px-4 rounded-lg w-full flex items-center justify-center text-lg" onclick="document.getElementById('createPostModal').classList.remove('hidden')">
            <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Create New Post
        </button>
    </div>

    <!-- Display Posts from Backend -->
    @if(isset($posts) && count($posts) > 0)
        @foreach($posts as $post)
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center mb-4">
                    @if(!empty($post['user']['profile_picture']))
                        @php
                            $userApiBase = env('API_BASE_URL', 'http://127.0.0.1:8000');
                            $userApiBase = rtrim($userApiBase, '/');
                            $ppPath = ltrim($post['user']['profile_picture'], '/');
                            $ppUrl = "$userApiBase/storage/$ppPath";
                        @endphp
                        <img src="{{ $ppUrl }}" alt="Profile" class="h-10 w-10 rounded-full object-cover mr-3 bg-gray-200" onerror="this.onerror=null; this.src=''; this.parentElement.innerHTML='{{ substr($post['user']['name'] ?? 'U', 0, 1) }}'">
                    @else
                        <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center text-white font-bold mr-3">
                            {{ substr($post['user']['name'] ?? 'U', 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-800">{{ $post['user']['name'] ?? 'Unknown' }}</p>
                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($post['created_at'])->diffForHumans() }}</p>
                    </div>
                </div>
                
                @if($post['content'])
                    <p class="text-gray-700 mb-4">{{ $post['content'] }}</p>
                @endif
            
                @if($post['image'])
                    @php
                        $apiBase = env('API_BASE_URL', 'http://127.0.0.1:8000');
                        // Remove trailing slash if present
                        $apiBase = rtrim($apiBase, '/');
                        // Ensure image path doesn't have leading slash double
                        $imagePath = ltrim($post['image'], '/');
                        $imageUrl = "$apiBase/storage/$imagePath";
                    @endphp
                    <img class="w-full h-auto rounded-lg mb-4" src="{{ $imageUrl }}" alt="Post image" onerror="this.style.display='none'">
                @endif

            </div>
        @endforeach
    @else
        <div class="bg-white rounded-lg shadow p-6 mb-6 text-center text-gray-500">
            <p>Belum ada postingan. Buat postingan pertama Anda!</p>
        </div>
    @endif

    <!-- Modal Create New Post -->
    <div id="createPostModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Create New Post</h3>
            <div class="absolute top-0 right-0 p-4">
                <button onclick="document.getElementById('createPostModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700">Caption</label>
                    <textarea id="content" name="content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-500 focus:ring-opacity-50" placeholder="Write your caption here..."></textarea>
                </div>
                <div class="mb-4">
                    <label for="image" class="block text-sm font-medium text-gray-700">Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*" class="mt-1 block w-full">
                </div>
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="document.getElementById('createPostModal').classList.add('hidden')" class="py-2 px-4 rounded-md btn-secondary font-medium">Cancel</button>
                    <button type="submit" class="py-2 px-4 rounded-md btn-primary font-medium">Post</button>
                </div>
            </form>
        </div>
    </div>

</div>
    <script>
        // Simple connectivity test to Backend API (BFF)
        (function(){
            const API_BASE = "{{ env('API_BASE_URL', 'http://127.0.0.1:8000') }}";
            if(!API_BASE) return;
            fetch(API_BASE + '/api/ping')
                .then(resp => resp.json())
                .then(json => console.log('Backend ping response:', json))
                .catch(err => console.warn('Backend ping failed:', err));
        })();
    </script>
@endsection