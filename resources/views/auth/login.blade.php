@extends('layouts.guest')

@section('content')
  <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
    <div class="w-full max-w-md space-y-6 bg-white shadow-md p-8 rounded-xl">
      <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800">Login to Your Account</h2>
        <p class="text-sm text-gray-500 mt-2">Welcome back! Please login to continue.</p>
      </div>

      @if(session('status'))
        <div class="text-green-600 text-sm text-center">
          {{ session('status') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500">
          @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Password --}}
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input id="password" type="password" name="password"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500">
          @error('password')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center">
          <input type="checkbox" name="remember" id="remember"
            class="h-4 w-4 text-blue-600 border-gray-300 rounded mr-2" {{ old('remember') ? 'checked' : '' }}>
          <label for="remember" class="text-sm text-gray-600">Remember me</label>
        </div>

        {{-- Login Button --}}
        <div>
          <button type="submit"
            class="w-full py-2 px-4 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition duration-150">
            Login
          </button>
        </div>

        {{-- Forgot Password --}}
        @if (Route::has('password.request'))
          <div class="text-sm text-center mt-2">
            <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">Forgot your password?</a>
          </div>
        @endif
      </form>

      {{-- Divider --}}
      <div class="flex items-center justify-center my-4">
        <span class="border-b w-1/5 lg:w-1/4"></span>
        <span class="text-xs text-gray-500 uppercase mx-2">or</span>
        <span class="border-b w-1/5 lg:w-1/4"></span>
      </div>

      {{-- Login with Google --}}
      <div>
        <a href=""
          class="w-full flex items-center justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white hover:bg-gray-100 transition duration-150">
          <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5 mr-2">
          <span class="text-sm text-gray-700 font-medium">Login with Google</span>
        </a>
      </div>
    </div>
  </div>
@endsection
