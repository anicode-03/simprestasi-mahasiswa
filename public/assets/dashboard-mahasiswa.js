// ==================== FUNGSI HAPUS PRESTASI DENGAN SWEETALERT2 ====================

/**
 * Konfirmasi hapus prestasi dengan SweetAlert2 popup yang menarik
 * @param {string} deleteUrl - URL endpoint untuk menghapus
 * @param {string} prestasiName - Nama prestasi yang akan dihapus
 * @param {string} status - Status prestasi (pending/revisi/ditolak/disetujui)
 * @param {string} csrfToken - CSRF token untuk keamanan
 */
function confirmDeletePrestasi(deleteUrl, prestasiName, status, csrfToken) {
    // Ambil CSRF token jika tidak dikirim
    if (!csrfToken || csrfToken === 'undefined') {
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            csrfToken = metaToken.getAttribute('content');
        }
    }
    
    if (!csrfToken) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Token keamanan tidak ditemukan. Silakan refresh halaman.',
            confirmButtonColor: '#dc2626'
        });
        return;
    }
    
    let statusMessage = '';
    let statusColor = '#dc2626';
    
    if (status === 'pending') {
        statusMessage = `<div class="bg-amber-50 p-3 rounded-lg mt-3 border-l-4 border-amber-400">
            <div class="flex items-start gap-2">
                <i class="fas fa-clock text-amber-500 mt-0.5"></i>
                <p class="text-amber-700 text-xs font-medium">Prestasi ini masih dalam antrian verifikasi.</p>
            </div>
        </div>`;
        statusColor = '#d97706';
    } else if (status === 'revisi') {
        statusMessage = `<div class="bg-orange-50 p-3 rounded-lg mt-3 border-l-4 border-orange-400">
            <div class="flex items-start gap-2">
                <i class="fas fa-edit text-orange-500 mt-0.5"></i>
                <p class="text-orange-700 text-xs font-medium">Prestasi ini perlu direvisi. Menghapus berarti Anda harus mengajukan ulang nanti.</p>
            </div>
        </div>`;
        statusColor = '#ea580c';
    } else if (status === 'ditolak') {
        statusMessage = `<div class="bg-red-50 p-3 rounded-lg mt-3 border-l-4 border-red-400">
            <div class="flex items-start gap-2">
                <i class="fas fa-times-circle text-red-500 mt-0.5"></i>
                <p class="text-red-700 text-xs font-medium">Prestasi ini telah ditolak oleh admin.</p>
            </div>
        </div>`;
    }
    
    Swal.fire({
        title: 'Hapus Prestasi?',
        html: `
            <div class="text-left space-y-3">
                <p class="text-gray-600 text-sm">Apakah Anda yakin ingin menghapus prestasi berikut?</p>
                <div class="bg-red-50 p-4 rounded-xl border-l-4 border-red-500">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-trophy text-red-500 text-lg"></i>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="font-bold text-gray-800 text-base">"${escapeHtml(prestasiName)}"</p>
                        </div>
                    </div>
                </div>
                <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                    <div class="flex items-start gap-2">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-sm mt-0.5"></i>
                        <p class="text-yellow-800 text-xs font-medium">Tindakan ini <strong>TIDAK DAPAT DIBATALKAN</strong>. Data prestasi dan semua file bukti akan dihapus secara permanen.</p>
                    </div>
                </div>
                ${statusMessage}
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: statusColor,
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-2xl shadow-2xl',
            confirmButton: 'px-6 py-2.5 text-sm font-bold rounded-xl',
            cancelButton: 'px-6 py-2.5 text-sm font-bold rounded-xl ml-3'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Gunakan form submit (bukan fetch) untuk menghindari masalah JSON
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = deleteUrl;
            form.style.display = 'none';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

/**
 * Tampilkan notifikasi toast yang menarik
 */
function showNotification(type, message) {
    const icons = {
        success: '<i class="fas fa-check-circle text-green-500 mr-2"></i>',
        error: '<i class="fas fa-times-circle text-red-500 mr-2"></i>',
        warning: '<i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i>',
        info: '<i class="fas fa-info-circle text-blue-500 mr-2"></i>'
    };
    
    Swal.fire({
        html: `<div class="flex items-center">${icons[type] || icons.info}<span class="text-sm">${message}</span></div>`,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#fff',
        customClass: {
            popup: 'rounded-xl shadow-xl border-l-4 ' + (
                type === 'success' ? 'border-green-500' :
                type === 'error' ? 'border-red-500' :
                type === 'warning' ? 'border-amber-500' : 'border-blue-500'
            )
        }
    });
}

// ==================== TAMBAHKAN FUNGSI YANG HILANG ====================

/**
 * Inisialisasi Swiper (jika ada)
 */
function initSwiper() {
    try {
        // Cek apakah elemen swiper ada dan library Swiper tersedia
        const swiperElements = document.querySelectorAll('.swiper, .quote-slider, [data-swiper-container]');
        
        if (swiperElements.length > 0 && typeof Swiper !== 'undefined') {
            swiperElements.forEach(element => {
                // Jangan init ulang jika sudah ada instance
                if (!element.swiper) {
                    new Swiper(element, {
                        loop: true,
                        autoplay: {
                            delay: 4000,
                            disableOnInteraction: false
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev'
                        },
                        spaceBetween: 20,
                        slidesPerView: 1,
                        breakpoints: {
                            640: { slidesPerView: 2 },
                            768: { slidesPerView: 3 },
                            1024: { slidesPerView: 4 }
                        }
                    });
                    console.log('✅ Swiper initialized for:', element);
                }
            });
        } else if (swiperElements.length > 0) {
            console.log('⚠️ Swiper library not loaded, but swiper elements exist');
        }
    } catch (error) {
        console.log('⚠️ Swiper initialization skipped:', error.message);
    }
}

/**
 * Handle search input
 */
function handleSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchValue = searchInput ? searchInput.value : '';
    
    // Cari fungsi renderCards di global scope
    if (typeof renderCards === 'function') {
        renderCards(searchValue);
    } else if (typeof filterPrestasi === 'function') {
        filterPrestasi(searchValue);
    } else {
        console.log('Search:', searchValue);
        // Trigger event untuk komponen lain
        const event = new CustomEvent('search', { detail: { value: searchValue } });
        document.dispatchEvent(event);
    }
}

/**
 * Filter items (alias untuk handleSearch)
 */
function filterItems() {
    handleSearch();
}

/**
 * Close popup jika ada
 */
function closePopup() {
    const popupContainer = document.getElementById('popupContainer');
    const popupContent = document.getElementById('popupContent');
    
    if (popupContainer && popupContent) {
        popupContent.classList.remove('opacity-100', 'scale-100');
        popupContent.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            popupContainer.classList.add('hidden');
            popupContainer.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }, 300);
    }
}

/**
 * Inisialisasi notifikasi dari session
 */
function initSessionNotifications() {
    // Cek elemen notifikasi tersembunyi
    const notificationEl = document.getElementById('session-notification');
    if (notificationEl) {
        const type = notificationEl.dataset.type;
        const message = notificationEl.dataset.message;
        if (type && message) {
            showNotification(type, message);
            notificationEl.remove();
        }
    }
}

// ==================== FUNGSI COUNTER DESKRIPSI ====================

/**
 * Update counter karakter untuk textarea deskripsi
 * @param {HTMLTextAreaElement} textarea - Elemen textarea yang dihitung
 */
function updateDeskripCounter(textarea) {
    if (!textarea) return;
    
    // Cari elemen counter (sesuaikan dengan ID/Class di HTML Anda)
    const counterId = textarea.id + '-counter';
    let counterElement = document.getElementById(counterId);
    
    // Jika tidak ditemukan dengan ID, cari dengan class atau dataset
    if (!counterElement) {
        counterElement = textarea.closest('.form-group')?.querySelector('.char-counter');
        // Atau cari berdasarkan atribut data
        counterElement = document.querySelector(`[data-counter-for="${textarea.id}"]`);
    }
    
    if (counterElement) {
        const maxLength = textarea.getAttribute('maxlength') || 500;
        const currentLength = textarea.value.length;
        const remaining = maxLength - currentLength;
        
        counterElement.innerHTML = `
            <span class="${remaining < 0 ? 'text-red-500' : 'text-gray-400'} text-xs">
                ${currentLength} / ${maxLength} karakter
                ${remaining < 0 ? ` <span class="text-red-500">(Melebihi ${Math.abs(remaining)} karakter)</span>` : ''}
            </span>
        `;
        
        // Ubah warna border jika melebihi batas
        if (remaining < 0) {
            textarea.classList.add('border-red-500', 'ring-red-100');
            textarea.classList.remove('border-gray-300');
        } else if (remaining < 50) {
            textarea.classList.add('border-amber-400', 'ring-amber-100');
            textarea.classList.remove('border-red-500', 'border-gray-300');
        } else {
            textarea.classList.remove('border-red-500', 'border-amber-400');
            textarea.classList.add('border-gray-300');
        }
    }
}

/**
 * Inisialisasi semua counter deskripsi di halaman
 */
function initDeskripCounters() {
    // Cari semua textarea yang memiliki class atau attribute untuk counter
    const textareas = document.querySelectorAll('textarea[data-counter="true"], textarea.deskripsi-textarea, textarea[name="deskripsi"]');
    
    textareas.forEach(textarea => {
        // Hapus event listener lama jika ada
        textarea.removeEventListener('input', handleDeskripInput);
        // Tambahkan event listener baru
        textarea.addEventListener('input', handleDeskripInput);
        // Update counter awal
        updateDeskripCounter(textarea);
    });
}

/**
 * Handler untuk event input pada textarea
 */
function handleDeskripInput(event) {
    updateDeskripCounter(event.target);
}

function confirmReset(id) {
    location.reload();
}

// ==================== AUTO INIT ====================

// Jalankan saat halaman load
document.addEventListener('DOMContentLoaded', () => {
    initDeskripCounters();
});

// Jika ada dynamic content (modal/tab yang muncul kemudian)
// Panggil initDeskripCounters() setelah konten dimuat

// ==================== EVENT LISTENERS ====================

// Jalankan saat halaman fully loaded
window.addEventListener('load', () => {
    // Inisialisasi Swiper
    initSwiper();
    
    // Inisialisasi notifikasi session
    initSessionNotifications();
    
    // Setup search input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                handleSearch();
            }
        });
    }
    
    // Setup tombol close dengan ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closePopup();
        }
    });
    
    console.log('✅ Dashboard Mahasiswa JS loaded');
});

// Export fungsi ke global scope (opsional, untuk kejelasan)
window.confirmDeletePrestasi = confirmDeletePrestasi;
window.showNotification = showNotification;
window.handleSearch = handleSearch;
window.filterItems = filterItems;
window.closePopup = closePopup;
window.initSwiper = initSwiper;