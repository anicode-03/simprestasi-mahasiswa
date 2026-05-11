<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIMPRESMA POLIJE | Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        /* ====== CSS YANG SUDAH ADA (JANGAN DIHAPUS) ====== */
        :root {
            --primary: #1e3a8a;
            --primary-hover: #172e6e;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .text-primary {
            color: var(--primary);
        }

        .border-primary {
            border-color: var(--primary);
        }

        .sidebar {
            background-color: #1e3a8a;
            transition: all 0.3s ease;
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

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .btn-action {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-action:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .btn-action:active {
            transform: scale(0.95);
        }

        .modal-overlay {
            transition: opacity 0.25s ease;
        }

        .modal-box {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.25s ease;
        }

        .modal-overlay.hidden .modal-box {
            transform: scale(0.85) translateY(20px);
            opacity: 0;
        }

        #toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 16px;
            font-size: 13px;
            font-weight: 700;
            color: white;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            min-width: 260px;
        }

        .toast.success {
            background: #10b981;
        }

        .toast.error {
            background: #ef4444;
        }

        .toast.info {
            background: #1e3a8a;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
                transform: translateX(40px);
            }
        }

        .toast.removing {
            animation: fadeOut 0.3s ease forwards;
        }

        .data-row {
            transition: background 0.15s ease;
        }

        .data-row:hover {
            background: #f8fafc;
        }

        .kategori-item {
            transition: all 0.2s ease;
        }

        .kategori-item:hover {
            background: #f0f4ff;
            transform: translateX(2px);
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0)
            }

            20% {
                transform: translateX(-6px)
            }

            40% {
                transform: translateX(6px)
            }

            60% {
                transform: translateX(-4px)
            }

            80% {
                transform: translateX(4px)
            }
        }

        .shake {
            animation: shake 0.4s ease;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.08);
        }

        .confirm-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .confirm-box {
            background: white;
            border-radius: 24px;
            padding: 32px;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        /* ====== VERIFIKASI ENHANCED STYLES ====== */
        .verif-card {
            border: 1.5px solid #e2e8f0;
            transition: box-shadow 0.2s;
        }

        .verif-card:hover {
            box-shadow: 0 20px 40px -10px rgba(30, 58, 138, 0.12);
        }

        .detail-section-title {
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .detail-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .info-chip {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e8edf5;
            border-radius: 14px;
        }

        .info-chip-label {
            font-size: 8px;
            font-weight: 900;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
        }

        .info-chip-value {
            font-size: 11px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.4;
        }

        /* Warna info-chip berdasarkan urutan */
        .info-chip:nth-child(1) .info-chip-value {
            color: #4338ca !important;
        }

        /* Capaian - Indigo */
        .info-chip:nth-child(2) .info-chip-value {
            color: #0f766e !important;
        }

        /* Kategori - Teal */
        .info-chip:nth-child(3) .info-chip-value {
            color: #6d28d9 !important;
        }

        /* Tingkat - Purple */
        .info-chip:nth-child(4) .info-chip-value {
            color: #0f172a !important;
        }

        /* Tanggal - Dark */
        .info-chip:nth-child(5) .info-chip-value {
            color: #be123c !important;
        }

        /* Lokasi - Rose */

        .doc-file-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .doc-file-card:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        .doc-file-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .desc-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-left: 4px solid #1e3a8a;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 12px;
            color: #475569;
            line-height: 1.7;
            font-style: italic;
        }

        .accordion-toggle {
            cursor: pointer;
            user-select: none;
        }

        .accordion-body {
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
            max-height: 0;
            opacity: 0;
        }

        .accordion-body.open {
            max-height: 2000px;
            opacity: 1;
        }

        .chevron-icon {
            transition: transform 0.3s ease;
        }

        .chevron-icon.rotated {
            transform: rotate(180deg);
        }

        .preview-img-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(8px);
        }

        .preview-img-modal img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: 16px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        }

        /* Modal PDF Viewer - Fix Height */
        #modalPDF .flex-1 {
            min-height: 70vh;
            height: calc(90vh - 120px);
            /* Kurangi header + padding */
        }

        #modalPDF iframe {
            width: 100%;
            height: 100%;
            min-height: 500px;
        }

        #modalPDF .bg-slate-50 {
            height: 100%;
            overflow: hidden;
        }
    </style>
</head>

<body class="h-full overflow-hidden">
    <div id="toast-container"></div>

    @include('admin.partials.confirm-dialog')

    <div class="flex h-screen">
        @include('admin.partials.sidebar')

        <main class="flex-1 flex flex-col bg-[#F8FAFC]">
            @include('admin.partials.header')

            <div class="flex-1 overflow-y-auto p-10">
                @yield('content')
            </div>
        </main>
    </div>

    @include('admin.partials.modals.mahasiswa')
    @include('admin.partials.modals.jurusan')
    @include('admin.partials.modals.prestasi')
    @include('admin.partials.modals.kategori')
    @include('admin.partials.modals.tingkat')
    @include('admin.partials.modals.detail-mahasiswa')

    @include('admin.partials.scripts')
</body>

</html>
