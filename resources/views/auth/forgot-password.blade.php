@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('left_content')
    <h2 class="text-3xl font-bold mb-8 leading-tight">
        Lupa Kata Sandi?<br>
        <span class="text-yellow-400 font-black">Jangan Khawatir!</span>
    </h2>

    <img src="{{ asset('assets/img/login.png') }}"
         class="illustration-img"
         alt="Forgot Password Illustration">

    <p class="mt-12 text-blue-100 opacity-80 max-w-sm text-sm font-medium">
        Masukkan email institusi Anda dan kami akan mengirimkan link reset password.
    </p>
@endsection

@section('right_content')
    <a href="{{ url('/') }}" class="close-btn" title="Kembali ke Beranda">
        <i class="fas fa-times"></i>
    </a>

    <div class="text-left mb-8">
        <h3 class="text-3xl font-black text-gray-900 mb-2">Reset Password</h3>
        <p class="text-gray-500 font-medium">Masukkan email untuk menerima link reset.</p>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl shadow-sm flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3"></i>
            <span class="text-sm font-bold text-green-800">{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-sm">
            <div class="flex items-center mb-2">
                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                <span class="text-sm font-bold text-red-800">Error:</span>
            </div>
            <ul class="list-disc list-inside text-xs text-red-700 space-y-1 ml-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Email Institusi</label>
            <div class="input-group relative">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="input-field pl-11 w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-900"
                       placeholder="e412xxxx@student.polije.ac.id"
                       required
                       autofocus>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3 mt-6">
            Kirim Link Reset Password
        </button>
    </form>

    <p class="text-center mt-10 text-sm text-gray-500 font-medium">
        <a href="{{ route('login') }}" class="text-blue-900 font-extrabold hover:underline">
            ← Kembali ke Login
        </a>
    </p>
@endsection