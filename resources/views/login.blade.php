@extends('layout.layout')

@section('title', 'Login')

@section('content')

    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
        @if ($errors->has('email'))
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-lg p-3 mb-4 text-sm">
                {{ $errors->first('email') }}
            </div>
        @endif
        <div class="w-full max-w-md p-8 bg-white rounded shadow-md">
            <h2 class="mb-6 text-2xl font-bold text-center">Login</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" required autofocus
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <div class="mb-6">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-blue-300">
                </div>
                <button type="submit"
                    class="w-full px-4 py-2 font-semibold text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                    Login
                </button>
            </form>
        </div>
    </div>
@endsection
