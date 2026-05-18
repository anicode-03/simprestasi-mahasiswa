<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIMPRESMA POLIJE | Dashboard Mahasiswa</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        :root {
            --primary: #1e3a8a;
            --primary-light: #3b82f6;
            --bg-main: #f8fafc;
            --sidebar-width: 280px;
            --card-border: 1px solid #e2e8f0;
            --card-radius: 40px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: #1e293b;
            overflow: hidden !important;
            height: 100vh !important;
        }

        .sidebar {
            background-color: #1e3a8a;
        }

        /* ===== SIDEBAR FIXED - KAKU ===== */
        .sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 280px !important;
            height: 100vh !important;
            z-index: 100 !important;
            background-color: #1e3a8a;
            overflow: hidden !important;
        }

        /* Main content */
        main {
            margin-left: 280px !important;
        }

        .nav-link {
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link.active {
            background: white;
            color: #1e3a8a;
            border-radius: 30px 0 0 30px;
            font-weight: 700;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: -30px;
            width: 30px;
            height: 30px;
            background: transparent;
            border-radius: 50%;
            box-shadow: 15px 15px 0 white;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            right: 0;
            bottom: -30px;
            width: 30px;
            height: 30px;
            background: transparent;
            border-radius: 50%;
            box-shadow: 15px -15px 0 white;
        }

        .card {
            background: #ffffff;
            border-radius: var(--card-radius);
            border: var(--card-border);
        }

        .profile-card {
            background: #ffffff;
            border-radius: var(--card-radius);
            border: var(--card-border);
            margin-top: 100px;
            padding: 100px 40px 40px 40px;
            position: relative;
        }

        .profile-img-container {
            width: 180px;
            height: 180px;
            background: #e2e8f0;
            border-radius: 50%;
            position: absolute;
            top: -90px;
            left: 50%;
            transform: translateX(-50%);
            border: 8px solid white;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .achievement-card {
            background: #ffffff;
            border-radius: var(--card-radius);
            border: var(--card-border);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .podium-container {
            background: #f8fafc;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 24px;
        }

        .scroll-area {
            max-height: calc(100vh - 450px);
            overflow-y: auto;
            padding-right: 10px;
        }

        .scroll-area::-webkit-scrollbar {
            width: 4px;
        }

        .scroll-area::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .badge-rank {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-gold {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-silver {
            background: #f1f5f9;
            color: #475569;
        }

        .badge-bronze {
            background: #ffedd5;
            color: #9a3412;
        }

        #toast-container {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 16px;
            background: white;
            border: 1px solid #f1f5f9;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            pointer-events: all;
            min-width: 260px;
            max-width: 360px;
            animation: toastIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .toast.removing {
            animation: toastOut 0.25s ease forwards;
        }

        .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .toast-success .toast-icon {
            background: #dcfce7;
            color: #16a34a;
        }

        .toast-error .toast-icon {
            background: #fee2e2;
            color: #dc2626;
        }

        .toast-info .toast-icon {
            background: #dbeafe;
            color: #2563eb;
        }

        .toast-warning .toast-icon {
            background: #fef3c7;
            color: #d97706;
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes toastOut {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateX(30px) scale(0.95);
            }
        }

        .field-error {
            font-size: 11px;
            color: #dc2626;
            font-weight: 600;
            margin-top: 4px;
            margin-left: 4px;
            display: none;
        }

        .field-error.visible {
            display: block;
            animation: fadeSlideIn 0.2s ease;
        }

        input.input-error,
        select.input-error,
        textarea.input-error {
            border-color: #fca5a5 !important;
            background: #fff5f5 !important;
        }

        input.input-ok,
        select.input-ok,
        textarea.input-ok {
            border-color: #86efac !important;
        }

        .btn-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .upload-zone.dragover {
            border-color: #3b82f6 !important;
            background: #eff6ff !important;
        }

        #confirm-modal {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        #confirm-modal.open {
            opacity: 1;
            pointer-events: all;
        }

        #confirm-modal .modal-box {
            background: white;
            border-radius: 28px;
            padding: 32px;
            width: 360px;
            border: 1px solid #e2e8f0;
            transform: scale(0.95);
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        #confirm-modal.open .modal-box {
            transform: scale(1);
        }

        #avatar-modal .modal-inner {
            background: white;
            border-radius: var(--card-radius);
            border: 1px solid #e2e8f0;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
        }

        .avatar-btn-selected {
            border-color: #1e3a8a !important;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.2);
        }

        .section-transition {
            animation: fadeSlideIn 0.25s ease forwards;
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        #pw-strength-bar {
            height: 4px;
            border-radius: 4px;
            transition: width 0.3s ease, background 0.3s ease;
            width: 0%;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.08);
            background: white;
        }

        select.form-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        .detail-section-title {
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .detail-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .file-card-edit {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            transition: all 0.2s;
        }

        .file-card-edit:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .file-card-edit .remove-btn {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #fee2e2;
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            cursor: pointer;
            transition: all 0.2s;
            flex-shrink: 0;
            border: none;
        }

        .file-card-edit .remove-btn:hover {
            background: #ef4444;
            color: white;
            transform: scale(1.1);
        }

        .photo-card-edit {
            position: relative;
            width: 72px;
            height: 72px;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #e2e8f0;
            transition: all 0.2s;
            display: inline-block;
        }

        .photo-card-edit:hover {
            border-color: #93c5fd;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.1);
        }

        .photo-card-edit img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-card-edit .remove-btn {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            cursor: pointer;
            opacity: 0;
            transition: all 0.2s;
            border: none;
        }

        .photo-card-edit:hover .remove-btn {
            opacity: 1;
        }

        .photo-card-edit .new-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 18px;
            height: 18px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .photo-card-edit .new-badge i {
            color: white;
            font-size: 7px;
        }

        .upload-zone {
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-zone:hover {
            transform: translateY(-1px);
        }

        .upload-zone.dragover {
            border-color: #3b82f6 !important;
            background: #eff6ff !important;
        }

        .info-box {
            padding: 14px 18px;
            border-radius: 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .info-box-warning {
            background: #fffbeb;
            border: 1px solid #fde68a;
        }

        .info-box-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .history-row-revisi {
            border-left: 4px solid #f59e0b;
            background-color: rgba(254, 243, 199, 0.1);
        }

        .history-row-ditolak {
            border-left: 4px solid #ef4444;
            background-color: rgba(254, 226, 226, 0.1);
        }

        .history-row-disetujui {
            border-left: 4px solid #10b981;
            background-color: rgba(220, 252, 231, 0.1);
        }

        /* ===== MODAL STYLES ===== */
        #modalCatatanDetail,
        #modalUpdatePrestasi,
        #modal-edit-prestasi {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 9999 !important;
            margin: 0 !important;
            padding: 20px !important;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(8px);
        }

        #modalCatatanDetail.hidden,
        #modalUpdatePrestasi.hidden,
        #modal-edit-prestasi.hidden {
            display: none !important;
        }

        #modalCatatanDetail:not(.hidden),
        #modalUpdatePrestasi:not(.hidden),
        #modal-edit-prestasi:not(.hidden) {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        #modalCatatanDetail .modal-box {
            background: white;
            border-radius: 28px;
            width: 90%;
            max-width: 480px;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
            z-index: 1;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
            animation: modalPop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        #modalUpdatePrestasi .modal-container {
            position: relative;
            width: 95%;
            max-width: 800px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 28px;
            z-index: 1;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: modalPop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        #modalUpdatePrestasi .gradient-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, #2563eb, #4f46e5, #1e40af);
            z-index: 10;
        }

        #modal-edit-prestasi .modal-box {
            position: relative;
            width: 95%;
            max-width: 900px;
            max-height: 85vh;
            background: white;
            border-radius: 28px;
            z-index: 1;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: modalPop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        #modalUpdatePrestasi .modal-scroll {
            flex: 1;
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        #modalUpdatePrestasi .modal-scroll::-webkit-scrollbar {
            width: 5px;
        }

        #modalUpdatePrestasi .modal-scroll::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        #modalUpdatePrestasi .modal-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* ===== TOMBOL MODAL SELALU TERLIHAT ===== */
        #imgPreviewModal #imgDownloadBtn,
        #modalPDF #pdfDownloadBtn {
            opacity: 1 !important;
            visibility: visible !important;
            background: #1e3a8a !important;
            color: white !important;
        }

        #imgPreviewModal #imgDownloadBtn:hover,
        #modalPDF #pdfDownloadBtn:hover {
            background: #1e40af !important;
        }

        #imgPreviewModal.hidden,
        #modalPDF.hidden {
            display: none !important;
        }

        #imgPreviewModal:not(.hidden),
        #modalPDF:not(.hidden) {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #modalCatatanDetail .modal-box {
                width: 95%;
                max-width: 95%;
                border-radius: 24px;
            }

            #modalUpdatePrestasi .modal-container,
            #modal-edit-prestasi .modal-box {
                width: 100%;
                max-width: 100%;
                max-height: 90vh;
                border-radius: 24px;
            }

            .profile-card {
                margin-top: 60px;
                padding: 60px 20px 20px 20px;
            }

            .profile-img-container {
                width: 120px;
                height: 120px;
                top: -60px;
            }

            .card {
                border-radius: 24px;
            }

            .photo-card-edit {
                width: 56px;
                height: 56px;
            }
        }

        main,
        #pengajuan-section,
        #subtab-history {
            overflow: visible !important;
        }

        @media print {

            .sidebar,
            #toast-container,
            .btn-action {
                display: none !important;
            }

            body {
                background: white;
            }

            .card {
                box-shadow: none;
                border: 1px solid #e2e8f0;
            }
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }

        :focus-visible {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .gradient-text {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Header tabel sticky - tidak bergerak saat scroll */
        table thead {
            position: sticky !important;
            top: 0 !important;
            z-index: 20 !important;
        }

        table thead tr {
            background-color: #f8fafc !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
        }

        #popupContent {
            overscroll-behavior: none !important;
            -webkit-overflow-scrolling: auto !important;
        }

        #popupContent::-webkit-scrollbar {
            display: none !important;
        }

        /* ===== SLIDER BUTTONS ===== */
        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.4);
            color: #1e3a8a;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
            opacity: 0;
            backdrop-filter: blur(4px);
        }

        .group:hover .slider-btn,
        .relative:hover .slider-btn {
            opacity: 1;
        }

        .slider-btn:hover {
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* ===== LINE CLAMP ===== */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ===== HIDE SCROLLBAR ===== */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* ===== MODAL FULL SCREEN GAMBAR ===== */
        #imgFullModal {
            display: none;
        }

        #imgFullModal.flex {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        #imgFullModal.hidden {
            display: none !important;
        }

        #imgFullSrc {
            transition: transform 0.3s ease;
        }

        #imgFullSrc:hover {
            transform: scale(1.02);
        }
    </style>
</head>

<body class="flex min-h-screen">

    <div id="toast-container" class="fixed bottom-5 right-5 z-[99999] space-y-3" aria-live="polite" aria-atomic="true">
    </div>

    @include('mahasiswa.partials.confirm-modal')
    @include('mahasiswa.partials.avatar')
    @include('mahasiswa.partials.sidebar')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/dashboard-mahasiswa.js') }}"></script>

    <main class="ml-[5px] flex-1 p-10 h-screen flex flex-col gap-6 min-h-0 overflow-hidden">
        @include('mahasiswa.partials.header')
        @yield('sections')
    </main>

    @if (session('success') || session('error') || session('warning'))
        <div id="session-notification"
            data-type="{{ session('success') ? 'success' : (session('error') ? 'error' : 'warning') }}"
            data-message="{{ session('success') ?? (session('error') ?? session('warning')) }}" style="display: none;">
        </div>
    @endif


    @stack('modals')
    @include('mahasiswa.partials.scripts')
    @stack('scripts')
</body>

</html>
