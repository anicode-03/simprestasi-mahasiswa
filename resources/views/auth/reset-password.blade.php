@extends('layouts.auth')

@section('title', 'Reset Password')

@section('left_content')
    <h2 class="text-3xl font-bold mb-8 leading-tight">
        Buat Kata Sandi<br>
        <span class="text-yellow-400 font-black">Baru</span>
    </h2>

    <img src="{{ asset('assets/img/login.png') }}"
         class="illustration-img"
         alt="Reset Password Illustration">

    <p class="mt-12 text-blue-100 opacity-80 max-w-sm text-sm font-medium">
        Masukkan kata sandi baru untuk akun Anda.
    </p>
@endsection

@section('right_content')
    <a href="{{ url('/') }}" class="close-btn" title="Kembali ke Beranda">
        <i class="fas fa-times"></i>
    </a>

    <div class="text-left mb-8">
        <h3 class="text-3xl font-black text-gray-900 mb-2">Reset Password</h3>
        <p class="text-gray-500 font-medium">Buat kata sandi baru Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-sm">
            <ul class="list-disc list-inside text-xs text-red-700 space-y-1 ml-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
            <div class="input-group relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="email"
                       name="email"
                       value="{{ old('email', $request->email) }}"
                       class="input-field pl-11 w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-900"
                       placeholder="e412xxxx@student.polije.ac.id"
                       required
                       readonly>
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-bold text-gray-700 mb-1">Kata Sandi Baru</label>
            <div class="input-group relative">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password"
                       name="password"
                       class="input-field pl-11 w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-900"
                       placeholder="••••••••"
                       required>
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
            <div class="input-group relative">
                <i class="fas fa-shield-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password"
                       name="password_confirmation"
                       class="input-field pl-11 w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-900"
                       placeholder="••••••••"
                       required>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3 mt-6">
            Reset Password
        </button>
    </form>
@endsection