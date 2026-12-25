@extends('layouts.admin')

@section('content')
<div class="max-w-sm mx-auto mt-16 bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="bg-blue-900 text-center p-6 border-b-4 border-yellow-400">
        <h1 class="text-2xl font-bold text-white">Portal LPPM</h1>
        <p class="text-blue-100 text-sm">Login Admin</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="p-6 space-y-4">
        @csrf
        <div>
            <label class="text-sm font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border border-gray-300 rounded-lg p-2 w-full mt-1">
        </div>
        <div>
            <label class="text-sm font-semibold">Password</label>
            <input type="password" name="password" class="border border-gray-300 rounded-lg p-2 w-full mt-1">
        </div>
        <button class="bg-blue-900 hover:bg-blue-800 text-white rounded-lg py-2 w-full">Masuk</button>
        <a href="{{ route('home') }}" class="block text-center text-sm text-blue-900">Kembali ke beranda</a>
    </form>
</div>
@endsection