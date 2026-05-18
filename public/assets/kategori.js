{ // ===== STATE VARIABLES =====
let allPrestasi = [];
let filteredPrestasi = [];
let currentCategory = "Semua";
let currentPage = 1;
let currentSearch = "";
const perPage = 12;

// ===== DOM ELEMENTS =====
// Diinisialisasi di dalam DOMContentLoaded agar DOM sudah siap
let grid, searchInput, countNumber, paginationContainer, btnPrev, btnNext, pageInfo;

// ===== FETCH DATA DARI API =====
console.log('🔄 Memuat data kategori...');

async function fetchData() {
    try {
        if (grid) {
            grid.innerHTML = `
                <div class="col-span-full flex justify-center py-12">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#1e3a8a]"></div>
                    <p class="ml-3 text-gray-500">Memuat data prestasi...</p>
                </div>
            `;
        }
        
        const response = await fetch('/api/prestasi/all', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) throw new Error('Gagal memuat data');
        
        const data = await response.json();
        console.log('✅ Data diterima:', data.length, 'prestasi');
        
        allPrestasi = data;
        filteredPrestasi = [...allPrestasi];
        applyFilters();
        
    } catch (err) {
        console.error('❌ Gagal memuat data:', err);
        if (grid) {
            grid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-400 mb-3"></i>
                    <p class="text-gray-500">Gagal memuat data. Silakan refresh halaman.</p>
                    <button onclick="location.reload()" class="mt-4 bg-[#1e3a8a] text-white px-6 py-2 rounded-xl text-sm">
                        <i class="fas fa-sync-alt mr-2"></i> Refresh
                    </button>
                </div>
            `;
        }
    }
}

// ===== APPLY FILTERS =====
function applyFilters() {
    filteredPrestasi = allPrestasi.filter(item => {
        const matchesCategory = (currentCategory === "Semua") || (item.kategori === currentCategory);
        
        let matchesSearch = true;
        if (currentSearch.trim() !== "") {
            const searchLower = currentSearch.toLowerCase();
            matchesSearch = 
                (item.nama || '').toLowerCase().includes(searchLower) ||
                (item.nama_kompetisi || '').toLowerCase().includes(searchLower) ||
                (item.prodi || '').toLowerCase().includes(searchLower) ||
                (item.jurusan || '').toLowerCase().includes(searchLower) ||
                (item.nim || '').toLowerCase().includes(searchLower) ||
                (item.penyelenggara || '').toLowerCase().includes(searchLower);
        }
        
        return matchesCategory && matchesSearch;
    });
    
    if (countNumber) {
        countNumber.textContent = filteredPrestasi.length;
    }
    
    currentPage = 1;
    renderGrid();
    updatePagination();
}

// ===== RENDER GRID =====
function renderGrid() {
    if (!grid) return;
    
    const start = (currentPage - 1) * perPage;
    const pageItems = filteredPrestasi.slice(start, start + perPage);
    
    if (pageItems.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full text-center py-12">
                <i class="fas fa-folder-open text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-400">Tidak ada prestasi yang ditemukan</p>
                ${currentSearch ? `<p class="text-xs text-gray-400 mt-2">Coba dengan kata kunci lain</p>` : ''}
            </div>
        `;
        return;
    }
    
    grid.innerHTML = pageItems.map(item => {
        const images = item.images || [];
        const firstImg = images.find(img => img.tipe_file === 'foto' || ['jpg','jpeg','png','gif','webp'].includes(img.ext || '')) || images[0];
        const isImage = firstImg && ['jpg','jpeg','png','gif','webp'].includes(firstImg.ext || '');
        
        const tl = (item.tingkat || '').toLowerCase();
        const tb = tl.includes('internasional') ? 'bg-purple-600 text-white' 
                : tl.includes('nasional') ? 'bg-emerald-600 text-white' 
                : tl.includes('provinsi') ? 'bg-blue-600 text-white' 
                : 'bg-slate-600 text-white';
        
        const cl = (item.capaian || '').toLowerCase();
        const cb = (cl.includes('1') || cl.includes('pertama')) ? 'bg-yellow-400 text-yellow-900' 
                : (cl.includes('2') || cl.includes('kedua')) ? 'bg-gray-300 text-gray-700' 
                : (cl.includes('3') || cl.includes('ketiga')) ? 'bg-orange-400 text-orange-900' 
                : 'bg-white/90 text-gray-700';
        
        let kompetisiHtml = item.nama_kompetisi || '-';
        if (currentSearch.trim() !== "") {
            const regex = new RegExp(`(${currentSearch.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
            kompetisiHtml = kompetisiHtml.replace(regex, '<mark class="bg-yellow-200 text-yellow-900 rounded px-0.5">$1</mark>');
        }
        
        return `
        <div class="card-prestasi group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
            <div class="relative h-44 bg-gray-100 overflow-hidden">
                ${isImage ? `<img src="${firstImg.url}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="${item.nama_kompetisi}" onerror="this.parentElement.innerHTML='<div class=\\'w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100\\'><i class=\\'fas fa-trophy text-4xl text-blue-300\\'></i></div>';">` 
                : `<div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100"><i class="fas fa-trophy text-4xl text-blue-300"></i></div>`}
                <div class="absolute top-3 left-3"><span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider ${tb}">${item.tingkat || 'N/A'}</span></div>
                <div class="absolute top-3 right-3"><span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider ${cb}">${item.capaian || 'N/A'}</span></div>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-sm text-[#1e3a8a] uppercase truncate mb-1" title="${item.nama || '-'}">${item.nama || '-'}</h3>
                <p class="text-[10px] text-gray-400 font-medium mb-2">${item.prodi || item.jurusan || '-'}${item.angkatan ? ' · ' + item.angkatan : ''}</p>
                <div class="border-t border-gray-100 my-2"></div>
                <p class="text-sm font-semibold text-gray-800 leading-snug line-clamp-2 mb-1.5 min-h-[40px]">${kompetisiHtml}</p>
                <p class="text-[11px] text-gray-400 truncate mb-3"><i class="fas fa-building text-[10px] mr-1"></i>${item.penyelenggara || '-'}</p>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold">${item.kategori || '-'}</span>
                    <span class="text-[10px] text-gray-400 font-medium"><i class="far fa-calendar-alt mr-1"></i>${item.tahun || '-'}</span>
                </div>
                <button onclick="showDetail('${item.id}')" class="mt-3 w-full bg-[#1e3a8a] hover:bg-blue-900 text-white py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-wider transition-all">
                    Lihat Detail
                </button>
            </div>
        </div>`;
    }).join('');
}

// ===== SEARCH FUNCTION =====
let searchDebounceTimer = null;

window.filterItems = function() {
    if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
    
    searchDebounceTimer = setTimeout(() => {
        // PERBAIKAN: pakai ID baru 'kategoriSearchInput'
        currentSearch = document.getElementById('kategoriSearchInput')?.value || '';
        console.log('🔍 Mencari:', currentSearch);
        applyFilters();
    }, 300);
};

// ===== SET CATEGORY =====
window.setCategory = function(cat, btn) {
    console.log('📂 Kategori dipilih:', cat);
    currentCategory = cat;
    
    document.querySelectorAll('.cat-btn').forEach(b => { 
        b.classList.remove('tab-active', 'bg-[#1e3a8a]', 'text-white');
        b.classList.add('text-gray-400');
    });
    btn.classList.add('tab-active', 'bg-[#1e3a8a]', 'text-white');
    btn.classList.remove('text-gray-400');
    
    applyFilters();
};

// ===== PAGINATION =====
function updatePagination() {
    const totalPagesCount = Math.ceil(filteredPrestasi.length / perPage);
    
    if (!paginationContainer) return;
    
    if (filteredPrestasi.length <= perPage) {
        paginationContainer.classList.add('hidden');
        return;
    }
    
    paginationContainer.classList.remove('hidden');
    
    if (pageInfo) pageInfo.textContent = `Halaman ${currentPage} dari ${totalPagesCount}`;
    if (btnPrev) btnPrev.disabled = (currentPage === 1);
    if (btnNext) btnNext.disabled = (currentPage === totalPagesCount);
}

window.prevPage = function() {
    if (currentPage > 1) {
        currentPage--;
        renderGrid();
        updatePagination();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

window.nextPage = function() {
    const totalPagesCount = Math.ceil(filteredPrestasi.length / perPage);
    if (currentPage < totalPagesCount) {
        currentPage++;
        renderGrid();
        updatePagination();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

// ===== INISIALISASI =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inisialisasi halaman kategori...');

    // PERBAIKAN: semua DOM references diambil di sini setelah DOM siap
    grid                = document.getElementById('prestasiGrid');
    searchInput         = document.getElementById('kategoriSearchInput'); // ID baru
    countNumber         = document.getElementById('countNumber');
    paginationContainer = document.getElementById('paginationContainer');
    btnPrev             = document.getElementById('btnPrev');
    btnNext             = document.getElementById('btnNext');
    pageInfo            = document.getElementById('pageInfo');

    // PERBAIKAN: event listener Enter pakai keydown + stopPropagation
    // agar tidak diteruskan ke handleSearchKeydown milik navbar
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation(); // cegah event naik ke listener navbar
                if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
                currentSearch = this.value;
                applyFilters();
            }
        });
    }

    fetchData();
});
}