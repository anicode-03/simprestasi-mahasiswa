<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>SIMPRESMA | @yield('title', 'Beranda')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        html {
            scroll-behavior: smooth;
            /* overflow-x: hidden dihapus dari html agar tidak merusak fungsionalitas posisi CSS 'sticky' */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            overflow-x: hidden;
            /* Pembatasan overflow-x tetap aman dipertahankan di level body */
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        img,
        video,
        iframe,
        embed,
        object {
            max-width: 100%;
            height: auto;
        }

        #popupContent {
            overscroll-behavior: none !important;
            -webkit-overflow-scrolling: auto !important;
        }

        #popupContent::-webkit-scrollbar {
            display: none !important;
        }

        .blue-main {
            color: #1e3a8a;
        }

        .bg-blue-main {
            background-color: #1e3a8a;
        }

        .border-blue-main {
            border-color: #1e3a8a;
        }

        .hero-pattern {
            background-color: #1e3a8a;
            background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 40px 40px;
        }

        .hero-section,
        section:first-of-type {
            overflow: visible !important;
        }

        /* Dropdown search styling - pastikan muncul di atas semua elemen */
        #searchDropdown {
            max-height: 450px;
            overflow-y: auto;
            overflow-x: hidden;
            position: absolute;
            left: 0;
            right: 0;
            z-index: 99999;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
            background: white;
            border-radius: 1rem;
        }

        /* Untuk line clamp pada teks panjang */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Scrollbar styling untuk dropdown */
        #searchDropdown::-webkit-scrollbar {
            width: 6px;
        }

        #searchDropdown::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #searchDropdown::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        #searchDropdown::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Styling item dropdown */
        .ac-item {
            transition: all 0.2s ease;
        }

        .ac-item:hover {
            background-color: #eff6ff;
        }

        /* Highlight search keyword */
        mark {
            background-color: #fef08a;
            color: #854d0e;
            padding: 0 2px;
            border-radius: 4px;
            font-weight: 500;
        }

        /* Pastikan wrapper search memiliki z-index yang cukup */
        #searchWrapper {
            position: relative;
            z-index: 100;
        }

        /* Perbaikan untuk elemen absolute yang mungkin terpotong oleh overflow hidden pada parent */
        .relative.z-10,
        .relative.z-20,
        .relative.z-30 {
            overflow: visible !important;
        }

        /* Pastikan card prestasi tidak overflow */
        .card-prestasi {
            overflow: hidden;
            word-wrap: break-word;
        }

        /* Responsive untuk mobile - dropdown lebih lebar */
        @media (max-width: 640px) {
            #searchDropdown {
                max-height: 350px;
                width: calc(100vw - 2rem);
                left: -1rem;
                right: -1rem;
                margin-left: auto;
                margin-right: auto;
            }

            /* Perbaiki posisi dropdown pada mobile */
            .max-w-xl.w-full.relative.z-20 {
                position: static;
            }

            #searchWrapper {
                position: relative;
                z-index: 9999;
            }
        }

        /* Untuk layar sangat kecil */
        @media (max-width: 480px) {
            #searchDropdown {
                max-height: 300px;
            }

            .ac-item {
                padding: 12px;
            }
        }

        /* Pastikan tidak ada overflow hidden yang memotong dropdown */
        section.relative {
            overflow: visible !important;
        }

        /* Perbaikan untuk hero section */
        [style*="overflow: hidden"]:not(body):not(html) {
            overflow: visible !important;
        }

        /* Styling untuk hasil pencarian yang lebih rapi */
        #searchResults .ac-item .text-xs {
            font-size: 0.75rem;
            line-height: 1.25rem;
        }

        #searchResults .ac-item .text-[10px] {
            font-size: 0.625rem;
            line-height: 1rem;
        }

        /* Badge capaian yang lebih rapi */
        #searchResults .rounded-full {
            white-space: nowrap;
        }

        /* 4. Layout & Spacing (Extend Left) */
        /* Mobile: disable extend-left to prevent overflow */
        .extend-left {
            position: relative;
            z-index: 5;
        }

        @media (min-width: 768px) {
            .extend-left {
                margin-left: -190px;
            }
        }

        /* 5. Navigation Styles */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link.active {
            font-weight: 800 !important;
            color: white !important;
        }

        .nav-link.active::after {
            width: 100%;
        }

        .btn-nav-outline {
            border: 1.5px solid white;
            color: white;
        }

        .btn-nav-outline:hover {
            background-color: white;
            color: #1e3a8a;
        }

        /* 6. Cards & Components */
        .custom-shadow {
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
        }

        .card-shadow {
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
        }

        .border-gradient {
            border: 4px solid #1e3a8a;
            border-radius: 40px;
        }

        /* Responsive border radius for small screens */
        @media (max-width: 480px) {
            .border-gradient {
                border-radius: 20px;
            }
        }

        .card-prestasi {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
            /* Ensure cards don't overflow their container */
            min-width: 0;
            word-break: break-word;
        }

        /* Disable hover transform on touch devices to avoid sticky hover */
        @media (hover: hover) and (pointer: fine) {
            .card-prestasi:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }
        }

        .contact-box {
            border: 2px solid #1e3a8a;
            border-radius: 20px;
            position: relative;
        }

        /* Responsive contact box */
        @media (max-width: 480px) {
            .contact-box {
                border-radius: 12px;
            }
        }

        /* 7. Sliders & Pagination */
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
            /* Minimum touch target size for mobile (44x44px recommended) */
            min-width: 44px;
            min-height: 44px;
        }

        /* Always show slider buttons on touch devices */
        @media (hover: none),
        (pointer: coarse) {
            .slider-btn {
                opacity: 1;
                width: 36px;
                height: 36px;
                min-width: 44px;
                min-height: 44px;
            }
        }

        .group:hover .slider-btn,
        .relative:hover .slider-btn {
            opacity: 1;
        }

        .slider-btn:hover {
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .swiper-pagination-bullet-active {
            background: #00c2cb !important;
        }

        /* 8. Tabs & Filtering Buttons */
        .cat-btn {
            color: #9ca3af;
            /* Touch-friendly tap target */
            min-height: 40px;
            min-width: 44px;
        }

        .cat-btn:not(.tab-active):hover {
            color: #1e3a8a;
            background-color: #f8fafc;
        }

        .cat-btn.tab-active {
            background-color: #1e3a8a;
            color: white;
            cursor: default;
            pointer-events: none;
        }

        /* 9. Misc (Scrollbar & Modal) */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            /* Prevent scroll behind modal */
            overscroll-behavior: contain;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ===== POPUP GAMBAR MENYESUAIKAN UKURAN ASLI ===== */
        #popupContainer .h-64 {
            height: auto !important;
            max-height: 50vh !important;
            min-height: 200px !important;
        }

        #popupContainer .md\:h-80 {
            height: auto !important;
            max-height: 50vh !important;
            min-height: 250px !important;
        }

        /* Responsive popup on very small screens */
        @media (max-width: 480px) {

            #popupContainer .h-64,
            #popupContainer .md\:h-80 {
                min-height: 150px !important;
            }
        }

        #popImg {
            width: 100% !important;
            height: auto !important;
            max-height: 50vh !important;
            object-fit: contain !important;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460) !important;
        }

        #imgFullModal {
            display: none;
            align-items: center;
            justify-content: center;
        }

        #imgFullModal:not(.hidden) {
            display: flex !important;
        }

        /* ===== RESPONSIVE UTILITIES ===== */

        /* Touch-friendly interactive elements */
        @media (hover: none),
        (pointer: coarse) {

            /* Ensure buttons and links are easy to tap */
            a,
            button,
            [role="button"],
            input[type="button"],
            input[type="submit"] {
                min-height: 44px;
            }

            /* Remove hover-only states that cause issues on touch */
            .btn-nav-outline:hover {
                background-color: transparent;
                color: white;
            }
        }

        /* Responsive tables if any exist */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        @media (max-width: 640px) {
            table {
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        /* Responsive embeds / iframes */
        .embed-responsive {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            /* 16:9 */
            height: 0;
            overflow: hidden;
        }

        .embed-responsive iframe,
        .embed-responsive embed,
        .embed-responsive object,
        .embed-responsive video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Prevent long words/URLs from breaking layout on mobile */
        p,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        li,
        td,
        th,
        span {
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        /* Responsive Swiper */
        .swiper {
            width: 100%;
            max-width: 100%;
        }

        /* Fluid containers */
        .container {
            width: 100%;
            max-width: 100%;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 640px) {
            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* ===== SWEETALERT2 RESPONSIVE ===== */
        @media (max-width: 480px) {
            .swal2-popup {
                width: 90% !important;
                font-size: 14px !important;
            }
        }

        /* ===== POPUP/MODAL RESPONSIVE ===== */
        @media (max-width: 640px) {
            #popupContainer {
                margin: 0.5rem !important;
                max-height: 95vh !important;
                overflow-y: auto !important;
            }
        }

        /* Large screen max-width safety */
        @media (min-width: 1920px) {
            body {
                max-width: 1920px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        /* ===== STYLE DROPDOWN HITAM PUTIH SEDERHANA ===== */
        #searchDropdown {
            position: absolute !important;
            top: 100% !important;
            bottom: auto !important;
            left: 0;
            right: 0;
            margin-top: 8px;
            z-index: 99999;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            overflow-y: auto;
            overflow-x: hidden;
            border: 1px solid #e5e7eb;
            /* Tinggi tetap - tidak mengikuti layar */
            max-height: 350px !important;
            height: auto !important;
            min-height: auto !important;
        }

        /* Pastikan dropdown tidak berubah posisinya saat scroll */
        #searchDropdown[style*="bottom: 100%"] {
            bottom: auto !important;
            top: 100% !important;
        }

        /* Item dropdown */
        .ac-item {
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .ac-item:hover {
            background-color: #f3f4f6 !important;
        }

        /* Highlight keyword - hitam putih */
        mark {
            background-color: #e5e7eb;
            color: #000000;
            padding: 0 2px;
            border-radius: 3px;
            font-weight: 600;
        }

        /* Loading spinner */
        #searchLoading i {
            color: #6b7280;
        }

        /* Empty state */
        #searchEmpty p {
            color: #9ca3af;
        }

        /* Scrollbar sederhana */
        #searchDropdown::-webkit-scrollbar {
            width: 5px;
        }

        #searchDropdown::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #searchDropdown::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        /* Mobile responsive - tinggi tetap */
        @media (max-width: 640px) {
            #searchDropdown {
                max-height: 300px !important;
                margin-top: 8px;
            }

            .ac-item {
                padding: 12px 16px;
            }

            .ac-item .text-sm {
                font-size: 0.875rem;
            }

            .ac-item .text-xs {
                font-size: 0.7rem;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    @include('layouts.navbar')

    @yield('content')
    @include('components.footer')
    @include('components.popup')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/prestasi.js') }}"></script>
    <script src="{{ asset('assets/kategori.js') }}"></script>

    @if (session('success') || session('error') || session('warning'))
        <div id="session-notification"
            data-type="{{ session('success') ? 'success' : (session('error') ? 'error' : 'warning') }}"
            data-message="{{ session('success') ?? (session('error') ?? session('warning')) }}" style="display: none;">
        </div>
    @endif

    @stack('scripts')

    <script>
        function setVhUnit() {
            let vh = window.innerHeight * 0.01;
            document.documentElement.style.setProperty('--vh', `${vh}px`);
        }

        setVhUnit();
        window.addEventListener('resize', setVhUnit);
        window.addEventListener('orientationchange', () => {
            setTimeout(setVhUnit, 100);
        });

        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic',
            offset: 120
        });

        if (history.scrollRestoration) {
            history.scrollRestoration = 'manual';
        }

        window.addEventListener('beforeunload', function() {
            window.scrollTo(0, 0);
        });

        // ===== STATE VARIABLES =====
        let searchTimer = null;
        let searchResults = [];
        let selectedIdx = -1;

        // ===== HELPER FUNCTIONS =====

        // Highlight item yang dipilih dengan keyboard
        function highlightItem(items) {
            items.forEach((el, i) => {
                if (i === selectedIdx) {
                    el.classList.add('bg-gray-100');
                } else {
                    el.classList.remove('bg-gray-100');
                }
            });
        }

        // Menampilkan loading
        function showDropdownLoading() {
            const dropdown = document.getElementById('searchDropdown');
            const loading = document.getElementById('searchLoading');
            const results = document.getElementById('searchResults');
            const empty = document.getElementById('searchEmpty');

            if (dropdown) {
                dropdown.classList.remove('hidden');
                // Set tinggi tetap
                dropdown.style.maxHeight = '350px';
                dropdown.style.height = 'auto';
                dropdown.style.minHeight = 'auto';
            }
            if (loading) loading.classList.remove('hidden');
            if (results) results.innerHTML = '';
            if (empty) empty.classList.add('hidden');

            // Jangan panggil ensureDropdownBelow agar tidak mengubah posisi
        }

        // Menyembunyikan dropdown
        function hideDropdown() {
            const dropdown = document.getElementById('searchDropdown');
            if (dropdown) {
                dropdown.classList.add('hidden');
            }
        }

        // Render dropdown hasil pencarian (hanya teks hitam putih)
        function renderDropdown(data, q) {
            const dropdown = document.getElementById('searchDropdown');
            const loading = document.getElementById('searchLoading');
            const results = document.getElementById('searchResults');
            const empty = document.getElementById('searchEmpty');
            const emptyKw = document.getElementById('searchEmptyKw');

            if (loading) loading.classList.add('hidden');

            if (!dropdown) return;

            if (!data || !data.length) {
                if (results) results.innerHTML = '';
                if (emptyKw) emptyKw.textContent = q;
                if (empty) empty.classList.remove('hidden');
                dropdown.classList.remove('hidden');
                // Set tinggi tetap untuk empty state
                dropdown.style.maxHeight = '350px';
                dropdown.style.height = 'auto';
                if (dropdown) dropdown.scrollTop = 0;
                return;
            }

            if (empty) empty.classList.add('hidden');

            // Highlight keyword - hitam putih
            const hl = (text) => {
                if (!text || text === '-') return '-';
                const safeQ = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const re = new RegExp(`(${safeQ})`, 'gi');
                return text.replace(re,
                    '<mark class="bg-gray-200 text-black rounded-sm px-0.5 not-italic font-semibold">$1</mark>');
            };

            if (results) {
                results.innerHTML = data.map((item) => {
                    const jurusanProdi = [item.jurusan, item.prodi].filter(Boolean).join(' - ') || '-';

                    return `
                <button class="ac-item w-full text-left px-4 py-3 hover:bg-gray-100 transition-colors border-b border-gray-100 last:border-0"
                    onclick="openFromSearch(${item.id})">
                    <div class="flex flex-col gap-1">
                        <p class="text-sm font-semibold text-black leading-snug">
                            ${hl(item.nama_kompetisi || '-')}
                        </p>
                        <div class="text-xs text-gray-600">
                            <span class="font-medium text-black">${hl(item.nama_mahasiswa || '-')}</span>
                            ${item.nim ? `<span class="text-gray-500"> · ${hl(item.nim)}</span>` : ''}
                            ${jurusanProdi !== '-' ? `<span class="text-gray-500"> · ${hl(jurusanProdi)}</span>` : ''}
                        </div>
                    </div>
                </button>`;
                }).join('');
            }

            dropdown.classList.remove('hidden');
            // Set tinggi tetap (tidak mengikuti layar)
            dropdown.style.maxHeight = '350px';
            dropdown.style.height = 'auto';
            dropdown.style.minHeight = 'auto';
            if (dropdown) dropdown.scrollTop = 0;
        }

        // Fetch data dari server
        async function fetchAutocomplete(q) {
            try {
                const res = await fetch(`/search-autocomplete?q=${encodeURIComponent(q)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error();
                searchResults = await res.json();
                renderDropdown(searchResults, q);
            } catch (error) {
                console.error('Fetch error:', error);
                hideDropdown();
            }
        }

        // ===== FUNGSI YANG DIPANGGIL DARI HTML =====

        // Handle input dari user
        window.handleSearchInput = function(value) {
            clearTimeout(searchTimer);
            selectedIdx = -1;

            if (value.trim().length < 2) {
                hideDropdown();
                return;
            }

            showDropdownLoading();
            searchTimer = setTimeout(() => fetchAutocomplete(value.trim()), 350);
        };

        // Handle keyboard navigation
        window.handleSearchKeydown = function(e) {
            const items = document.querySelectorAll('.ac-item');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIdx = Math.min(selectedIdx + 1, items.length - 1);
                highlightItem(items);
                // Scroll ke item yang dipilih
                if (items[selectedIdx]) {
                    items[selectedIdx].scrollIntoView({
                        block: 'nearest',
                        behavior: 'smooth'
                    });
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIdx = Math.max(selectedIdx - 1, 0);
                highlightItem(items);
                // Scroll ke item yang dipilih
                if (items[selectedIdx]) {
                    items[selectedIdx].scrollIntoView({
                        block: 'nearest',
                        behavior: 'smooth'
                    });
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (selectedIdx >= 0 && searchResults[selectedIdx]) {
                    openFromSearch(searchResults[selectedIdx].id);
                } else {
                    window.handleSearch();
                }
            } else if (e.key === 'Escape') {
                hideDropdown();
            }
        };

        // Tombol cari
        window.handleSearch = function() {
            const kw = document.getElementById('searchInput')?.value.trim();
            if (kw) {
                window.location.href = `{{ route('prestasi.public') }}?search=${encodeURIComponent(kw)}`;
            }
        };

        // Buka detail prestasi
        window.openFromSearch = function(id) {
            hideDropdown();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.value = '';
            if (typeof window.showDetail === 'function') {
                window.showDetail(id);
            } else if (typeof showDetail === 'function') {
                showDetail(id);
            }
        };

        // ===== EVENT LISTENER GLOBAL =====
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#searchWrapper')) {
                hideDropdown();
            }
        });

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Search autocomplete siap digunakan - dropdown dengan tinggi tetap 350px');
        });

        // ===== PERBAIKAN UNTUK DROPDOWN PENCARIAN =====
        document.addEventListener('DOMContentLoaded', function() {
            // Pastikan semua elemen dengan overflow hidden tidak memotong dropdown
            const allElements = document.querySelectorAll('*');
            allElements.forEach(el => {
                const style = window.getComputedStyle(el);
                if (style.overflow === 'hidden' && (
                        el.classList.contains('relative') ||
                        el.closest('section')?.classList.contains('relative')
                    )) {
                    // Hanya ubah yang aman untuk diubah
                    if (el.id !== 'searchDropdown' && !el.closest('#searchDropdown')) {
                        // Jangan ubah style inline, biarkan tetap
                    }
                }
            });

            // Fungsi untuk menyesuaikan posisi dropdown agar tidak terpotong
            function adjustDropdownPosition() {
                const dropdown = document.getElementById('searchDropdown');
                const searchWrapper = document.getElementById('searchWrapper');
                const searchInput = document.getElementById('searchInput');

                if (dropdown && dropdown.classList.contains('hidden') === false && searchWrapper && searchInput) {
                    // Pastikan dropdown muncul di atas
                    dropdown.style.position = 'absolute';
                    dropdown.style.top = 'auto';
                    dropdown.style.bottom = 'auto';

                    // Cek apakah dropdown akan terpotong di bagian bawah
                    const rect = dropdown.getBoundingClientRect();
                    const viewportHeight = window.innerHeight;

                    if (rect.bottom > viewportHeight - 20) {
                        // Jika terpotong, tampilkan ke atas
                        dropdown.style.bottom = '100%';
                        dropdown.style.top = 'auto';
                        dropdown.style.marginBottom = '8px';
                    } else {
                        dropdown.style.bottom = 'auto';
                        dropdown.style.top = '100%';
                        dropdown.style.marginBottom = '0';
                    }
                }
            }

            // Override fungsi showDropdownLoading yang sudah ada
            const originalShowLoading = window.showDropdownLoading;
            if (originalShowLoading) {
                window.showDropdownLoading = function() {
                    originalShowLoading();
                    setTimeout(adjustDropdownPosition, 10);
                };
            }

            // Pantau perubahan pada dropdown
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                        const dropdown = document.getElementById('searchDropdown');
                        if (dropdown && !dropdown.classList.contains('hidden')) {
                            setTimeout(adjustDropdownPosition, 10);
                        }
                    }
                });
            });

            const dropdown = document.getElementById('searchDropdown');
            if (dropdown) {
                observer.observe(dropdown, {
                    attributes: true
                });
            }

            // Sesuaikan posisi saat scroll atau resize
            window.addEventListener('scroll', function() {
                const dropdown = document.getElementById('searchDropdown');
                if (dropdown && !dropdown.classList.contains('hidden')) {
                    adjustDropdownPosition();
                }
            });

            window.addEventListener('resize', function() {
                const dropdown = document.getElementById('searchDropdown');
                if (dropdown && !dropdown.classList.contains('hidden')) {
                    adjustDropdownPosition();
                }
            });
        });
    </script>
</body>

</html>
