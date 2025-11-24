@extends('layouts.app')

@section('content')
    <div class="flex justify-center mt-10">
        <div class="max-w-md w-full p-6 bg-white shadow-md rounded-md text-center"> <!-- add text-center here -->

            <h2 class="text-2xl font-bold mb-6">Register</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2 text-gray-700">Name</label>
                    <input type="text" name="name" required
                           class="mx-auto px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 block"
                           style="max-width: 300px;"> <!-- limit input width and center -->
                </div>

                <div class="mb-4">
                    <label class="block mb-2 text-gray-700">Email</label>
                    <input type="email" name="email" required
                           class="mx-auto px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 block"
                           style="max-width: 300px;">
                </div>

                <div class="mb-4">
                    <label class="block mb-2 text-gray-700">Password</label>
                    <input type="password" name="password" required
                           class="mx-auto px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 block"
                           style="max-width: 300px;">
                </div>

                <div class="mb-6">
                    <label class="block mb-2 text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="mx-auto px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 block"
                           style="max-width: 300px;">
                </div>

                <button type="submit" class="blue-button mx-auto block mb-4" style="max-width: 300px;">Register</button>
            </form>

            <a href="{{ route('login') }}" class="blue-button mx-auto block text-center" style="max-width: 300px;">
                Already have an account?
            </a>
        </div>
    </div>
@endsection
