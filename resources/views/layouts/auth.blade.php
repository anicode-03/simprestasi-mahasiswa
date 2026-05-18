<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPRESMA POLIJE | @yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #1e3a8a;
            overflow: hidden;
            height: 100vh;
        }

        /* ─── MAIN CONTAINER ─── */
        .main-container {
            display: flex;
            width: 100%;
            height: 100vh;
        }

        /* ─── LEFT SIDE ─── */
        .left-side {
            flex: 1;
            background-color: #1e3a8a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px;
            color: white;
            position: relative;
        }

        /* ─── RIGHT SIDE ─── */
        .right-side {
            flex: 1;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 50px;
            border-radius: 80px 0 0 80px;
            z-index: 10;
            box-shadow: -20px 0 50px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        /* ─── CLOSE BUTTON ─── */
        .close-btn {
            position: absolute;
            top: 20px;
            right: 24px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f3f4f6;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.25s;
            border: 2px solid #e5e7eb;
            z-index: 20;
        }

        .close-btn:hover {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(30, 58, 138, 0.3);
        }

        /* ─── RIGHT INNER ─── */
        .right-inner {
            width: 100%;
            max-width: 500px;
        }

        /* ─── AUTH TOGGLE ─── */
        .auth-toggle {
            display: inline-flex;
            background: #f3f4f6;
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .auth-toggle a,
        .auth-toggle div {
            padding: 7px 22px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .toggle-active {
            background: #1e3a8a;
            color: white;
        }

        .toggle-inactive {
            color: #6b7280;
        }

        .toggle-inactive:hover {
            color: #1e3a8a;
        }

        /* ─── FORM ELEMENTS ─── */
        .label-register {
            display: block;
            font-weight: 700;
            font-size: 0.65rem;
            color: #1e3a8a;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-field {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid #f3f4f6;
            border-radius: 14px;
            font-size: 0.85rem;
            background-color: #f9fafb;
            outline: none;
            transition: all 0.2s;
        }

        .input-field:focus {
            border-color: #1e3a8a;
            background: white;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
        }

        .input-field-plain {
            width: 100%;
            padding: 8px 12px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.82rem;
            background-color: #f9fafb;
            outline: none;
            transition: all 0.2s;
        }

        .input-field-plain:focus {
            border-color: #1e3a8a;
            background: white;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }

        select.input-field-plain {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
        }

        /* ─── INPUT GROUP ─── */
        .input-group {
            position: relative;
            margin-bottom: 16px;
        }

        .input-group i.fa-envelope,
        .input-group i.fa-lock,
        .input-group i.fa-shield-alt {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
        }

        /* ─── PASSWORD TOGGLE ─── */
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 15px;
            transition: all 0.2s;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #1e3a8a;
        }

        .password-toggle-register {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 13px;
            transition: all 0.2s;
            z-index: 10;
        }

        .password-toggle-register:hover {
            color: #1e3a8a;
        }

        /* ─── BUTTON ─── */
        .btn-primary {
            background: #1e3a8a;
            color: white;
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.82rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 0.3rem;
        }

        .btn-primary:hover {
            background: #152d6a;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.3);
        }

        /* ─── ILLUSTRATION ─── */
        .illustration-img {
            width: 60%;
            max-width: 320px;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.3));
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-15px); }
        }

        /* ─── FORM LAYOUT ─── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem;
            margin-bottom: 0.6rem;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group-full {
            margin-bottom: 0.6rem;
        }

        .form-group .relative {
            position: relative;
        }

        /* ─── ERROR ─── */
        .error-message {
            color: #dc2626;
            font-size: 0.6rem;
            margin-top: 0.15rem;
            font-weight: 600;
        }

        /* ─── CHECKBOX ─── */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.5rem;
            background: #f8fafc;
            border-radius: 10px;
            margin: 0.5rem 0;
        }

        .checkbox-wrapper input {
            width: 13px;
            height: 13px;
            cursor: pointer;
            accent-color: #1e3a8a;
            flex-shrink: 0;
        }

        .checkbox-wrapper label {
            margin: 0;
            font-size: 0.62rem;
            font-weight: 500;
            cursor: pointer;
            color: #6b7280;
        }

        /* ─── HIDE BROWSER PASSWORD REVEAL ─── */
        input::-ms-reveal,
        input::-ms-clear { display: none; }

        input::-webkit-contacts-auto-fill-button,
        input::-webkit-credentials-auto-fill-button {
            visibility: hidden;
            pointer-events: none;
            position: absolute;
            right: 0;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            body { overflow-y: auto; }

            .left-side { display: none; }

            .right-side {
                border-radius: 0;
                padding: 30px 20px;
                overflow-y: auto;
                height: 100vh;
                align-items: flex-start;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0.6rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="main-container">
        {{-- Sisi Kiri --}}
        <div class="left-side">
            <div class="mb-6">
                <h1 class="text-3xl font-black tracking-tight mb-3">SIMPRESMA</h1>
                <div class="h-1 w-16 bg-yellow-400 mx-auto rounded-full"></div>
            </div>
            @yield('left_content')
        </div>

        {{-- Sisi Kanan --}}
        <div class="right-side">
            <div class="right-inner">
                @yield('right_content')
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT TOGGLE PASSWORD --}}
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed; bottom: 30px; left: 50%;
                transform: translateX(-50%);
                background: #1f2937; color: white;
                padding: 12px 24px; border-radius: 10px;
                font-weight: bold; font-size: 13px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                z-index: 9999;
            `;
            toast.innerText = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = '0.5s';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const dataPolije = {
                "Teknologi Informasi": ["D4 Teknik Informatika", "D3 Manajemen Informatika", "D3 Teknik Komputer"],
                "Produksi Pertanian": ["D3 Produksi Tanaman Hortikultura", "D3 Produksi Tanaman Perkebunan", "D4 Teknik Produksi Benih", "D4 Budidaya Tanaman Perkebunan"],
                "Teknologi Pertanian": ["D3 Keteknikan Pertanian", "D3 Teknologi Industri Pangan", "D4 Teknologi Rekayasa Pangan"],
                "Manajemen Agribisnis": ["D3 Manajemen Agribisnis", "D4 Manajemen Agroindustri", "D4 Akuntansi Sektor Publik"],
                "Peternakan": ["D3 Produksi Ternak", "D4 Manajemen Bisnis Unggas"],
                "Kesehatan": ["D4 Manajemen Informasi Kesehatan", "D4 Gizi Klinik", "D4 Promosi Kesehatan"],
                "Teknik": ["D3 Mesin Otomotif", "D4 Teknik Energi Terbarukan"],
                "Bahasa, Komunikasi, dan Pariwisata": ["D3 Bahasa Inggris", "D4 Destinasi Pariwisata"]
            };

            const jurusanSelect = document.getElementById('jurusan');
            const prodiSelect = document.getElementById('prodi');

            if (jurusanSelect && prodiSelect) {
                const oldJurusan = "{{ old('jurusan') }}";
                const oldProdi = "{{ old('prodi') }}";

                function updateProdi(selectedJurusan, selectedProdi = null) {
                    prodiSelect.innerHTML = '<option value="" disabled selected>Pilih Prodi</option>';
                    if (selectedJurusan && dataPolije[selectedJurusan]) {
                        dataPolije[selectedJurusan].forEach(prodi => {
                            const option = document.createElement('option');
                            option.value = prodi;
                            option.textContent = prodi;
                            if (prodi === selectedProdi) option.selected = true;
                            prodiSelect.appendChild(option);
                        });
                    }
                }

                jurusanSelect.addEventListener('change', function() {
                    updateProdi(this.value);
                });

                if (oldJurusan) {
                    jurusanSelect.value = oldJurusan;
                    updateProdi(oldJurusan, oldProdi);
                }
            }
        });
    </script>

    @stack('scripts')
</body>

</html>