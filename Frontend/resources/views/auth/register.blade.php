@extends('layouts.auth')

@section('content')
<div class="flex bg-white rounded-lg shadow-lg overflow-hidden max-w-4xl w-full">
    <!-- Bagian Kiri (Gambar) -->
    <div class="hidden md:block w-1/2 bg-cover bg-center" style="background-image: url('{{ asset('images/photo-1760043208984-fab13723cbe1.jpeg') }}');">
        {{-- Pastikan Anda memiliki gambar ini di folder public/images --}}
    </div>

    <!-- Bagian Kanan (Form Registrasi) -->
    <div class="w-full md:w-1/2 p-8">
        <div class="flex items-center mb-6">
            <img src="{{ asset('images/Gemini_Generated_Image_19k4be19k4be19k4.png') }}" alt="TaniLink Logo" class="h-8 w-8 mr-2">
            <h2 class="text-2xl font-semibold text-gray-800">TaniLink</h2>
        </div>
        <p class="text-gray-600 mb-6">Join the farmer community</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-4">
                <label for="full_name" class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                <input type="text" id="full_name" name="name" value="{{ old('name') }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter your name">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enter your email">
            </div>
            <div class="mb-4">
                <label for="bio" class="block text-gray-700 text-sm font-bold mb-2">Bio (Optional)</label>
                <textarea id="bio" name="bio" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" rows="3" placeholder="Tell us about your farm">{{ old('bio') }}</textarea>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" name="password" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Create a password">
            </div>
            <div class="mb-6">
                <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" placeholder="Confirm your password">
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="btn-primary font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                    Register
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-600">Already have an account? <a href="{{ route('login') }}" class="text-green-700 hover:text-green-800 font-bold">Login here</a></p>
        </div>
    </div>
</div>
@endsection