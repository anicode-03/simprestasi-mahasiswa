@extends('layouts.auth')

@section('title', 'Sign Up')

@section('left_content')
    <h2 class="text-2xl font-bold mb-6 leading-tight">
        Mulai Perjalanan Prestasi Anda<br>
        <span class="text-yellow-400">Bersama SIMPRESMA POLIJE!</span>
    </h2>
    <img src="{{ asset('assets/img/signup.png') }}" class="illustration-img" alt="SignUp Illustration">
    <div class="mt-6">
        <p class="text-sm leading-relaxed opacity-80 font-medium mb-4">
            Selamat datang di portal pendaftaran prestasi mahasiswa. Silakan buat akun untuk mulai mendokumentasikan
            pencapaian Anda.
        </p>
        <div class="p-5 rounded-2xl" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
            <h3 class="text-xs font-black mb-3 uppercase tracking-widest text-blue-300">Persyaratan Daftar</h3>
            <ul class="space-y-2">
                <li class="flex items-start gap-2 text-xs">
                    <span
                        class="w-4 h-4 bg-blue-500 rounded-full flex items-center justify-center text-white text-[8px] font-bold shrink-0 mt-0.5">1</span>
                    <span>Mahasiswa aktif Politeknik Negeri Jember.</span>
                </li>
                <li class="flex items-start gap-2 text-xs">
                    <span
                        class="w-4 h-4 bg-blue-500 rounded-full flex items-center justify-center text-white text-[8px] font-bold shrink-0 mt-0.5">2</span>
                    <span>Wajib menggunakan Email Institusi (SSO).</span>
                </li>
                <li class="flex items-start gap-2 text-xs">
                    <span
                        class="w-4 h-4 bg-blue-500 rounded-full flex items-center justify-center text-white text-[8px] font-bold shrink-0 mt-0.5">3</span>
                    <span>Siapkan NIM dan data jurusan yang valid.</span>
                </li>
            </ul>
        </div>
    </div>
@endsection

@section('right_content')
    {{-- Tombol X --}}
    <a href="{{ url('/') }}" class="close-btn" title="Kembali ke Beranda">
        <i class="fas fa-times"></i>
    </a>

    <div class="text-center">
        <div class="auth-toggle mx-auto">
            <a href="{{ route('login') }}" class="toggle-inactive">LOGIN</a>
            <div class="toggle-active">SIGN UP</div>
        </div>
    </div>

    <div class="text-center mb-6"> {{-- Margin ditingkatkan --}}
        <h1 class="text-xl font-black text-slate-800">Buat Akun</h1>
        <p class="text-gray-500 text-xs mt-1">Lengkapi data diri Anda</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4"> {{-- Tambah space-y-4 untuk jarak antar baris --}}
        @csrf

        {{-- Row 1: Nama & NIM --}}
        <div class="grid grid-cols-2 gap-4"> {{-- Menggunakan Utility Tailwind agar lebih konsisten --}}
            <div class="form-group">
                <label class="label-register">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input-field-plain"
                    placeholder="Nama lengkap" required>
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="label-register">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" class="input-field-plain"
                    placeholder="E412xxxx" required>
                @error('nim')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Row 2: Email & WhatsApp --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
                <label class="label-register">Email SSO POLIJE</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input-field-plain"
                    placeholder="e412xxxx@student.polije.ac.id" required>
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="label-register">Nomor WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="input-field-plain"
                    placeholder="08123xxxxxxx" required>
                @error('no_hp')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Row 3: Jurusan, Prodi, Angkatan --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="form-group">
                <label class="label-register">Jurusan</label>
                <select name="jurusan" id="jurusan" class="input-field-plain" required>
                    <option value="" disabled {{ old('jurusan') ? '' : 'selected' }}>Pilih Jurusan</option>
                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                    <option value="Produksi Pertanian">Produksi Pertanian</option>
                    <option value="Teknologi Pertanian">Teknologi Pertanian</option>
                    <option value="Manajemen Agribisnis">Manajemen Agribisnis</option>
                    <option value="Peternakan">Peternakan</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Teknik">Teknik</option>
                    <option value="Bahasa, Komunikasi, dan Pariwisata">Bahasa, Komunikasi, dan Pariwisata</option>
                </select>
                @error('jurusan')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="label-register">Program Studi</label>
                <select name="prodi" id="prodi" class="input-field-plain" required>
                    <option value="" disabled selected>Pilih Prodi</option>
                </select>
                @error('prodi')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="label-register">Angkatan</label>
                <select name="angkatan" class="input-field-plain" required>
                    <option value="" disabled {{ old('angkatan') ? '' : 'selected' }}>Pilih Tahun</option>
                    @for ($y = date('Y'); $y >= date('Y') - 4; $y--)
                        <option value="{{ $y }}" {{ old('angkatan') == $y ? 'selected' : '' }}>
                            {{ $y }}</option>
                    @endfor
                </select>
                @error('angkatan')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Row 4: Password & Konfirmasi --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
                <label class="label-register">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" class="input-field-plain pr-10"
                        placeholder="••••••••" required>
                    <i class="fas fa-eye password-toggle-register" onclick="togglePassword('password', this)"></i>
                </div>
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="label-register">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="input-field-plain pr-10" placeholder="••••••••" required>
                    <i class="fas fa-eye password-toggle-register"
                        onclick="togglePassword('password_confirmation', this)"></i>
                </div>
            </div>
        </div>

        <div class="checkbox-wrapper mt-2">
            <input type="checkbox" id="agree" name="agree" required>
            <label for="agree">Saya menyatakan bahwa data yang saya masukkan adalah benar sesuai data akademik.</label>
        </div>

        <button type="submit" class="btn-primary mt-2">DAFTAR SEKARANG</button>
    </form>

    <p class="text-center mt-6 text-xs text-gray-500">
        Sudah Punya Akun? <a href="{{ route('login') }}" class="text-blue-900 font-bold hover:underline">Masuk Disini</a>
    </p>
@endsection
