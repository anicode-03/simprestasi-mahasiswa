// =============================================
// DATA STATE
// =============================================
let allPrestasi = [];
let currentCategory = "Semua";
let currentPage = 1;
const perPage = 20;

// =============================================
// FETCH DATA DARI API
// =============================================
console.log('🔄 Memuat data kategori...');

fetch('/api/prestasi/all')
    .then(res => res.json())
    .then(data => {
        console.log('✅ Data diterima:', data.length, 'prestasi');
        allPrestasi = data;
        renderGrid();
        updatePagination();
    })
    .catch(err => {
        console.error('❌ Gagal memuat data:', err);
        const grid = document.getElementById('prestasiGrid');
        if (grid) grid.innerHTML = '<div class="col-span-full text-center py-12"><p class="text-red-400">Gagal memuat data</p></div>';
    });

// =============================================
// RENDER GRID
// =============================================
function renderGrid() {
    const grid = document.getElementById('prestasiGrid');
    if (!grid) return;

    const filtered = allPrestasi.filter(item => {
        const search = document.getElementById('searchInput')?.value?.toLowerCase() || '';
        const matchesSearch = !search ||
            (item.nama || '').toLowerCase().includes(search) ||
            (item.nama_kompetisi || '').toLowerCase().includes(search) ||
            (item.prodi || '').toLowerCase().includes(search);
        const matchesCategory = (currentCategory === "Semua") || (item.kategori === currentCategory);
        return matchesSearch && matchesCategory;
    });

    const countEl = document.getElementById('countNumber');
    if (countEl) countEl.textContent = filtered.length;

    const start = (currentPage - 1) * perPage;
    const pageItems = filtered.slice(start, start + perPage);

    if (pageItems.length === 0) {
        grid.innerHTML = '<div class="col-span-full text-center py-12"><i class="fas fa-folder-open text-4xl text-gray-300 mb-3"></i><p class="text-gray-400">Tidak ada prestasi yang ditemukan</p></div>';
        return;
    }

    grid.innerHTML = pageItems.map(item => {
        const images = item.images || [];
        const firstImg = images.find(img => img.tipe_file === 'foto' || ['jpg','jpeg','png','gif','webp'].includes(img.ext || '')) || images[0];
        const isImage = firstImg && ['jpg','jpeg','png','gif','webp'].includes(firstImg.ext || '');

        const tl = (item.tingkat || '').toLowerCase();
        const tb = tl.includes('internasional') ? 'bg-purple-600 text-white' : tl.includes('nasional') ? 'bg-emerald-600 text-white' : tl.includes('provinsi') ? 'bg-blue-600 text-white' : 'bg-slate-600 text-white';

        const cl = (item.capaian || '').toLowerCase();
        const cb = (cl.includes('1')||cl.includes('pertama')) ? 'bg-yellow-400 text-yellow-900' : (cl.includes('2')||cl.includes('kedua')) ? 'bg-gray-300 text-gray-700' : (cl.includes('3')||cl.includes('ketiga')) ? 'bg-orange-400 text-orange-900' : 'bg-white/90 text-gray-700';

        return `
        <div class="card-prestasi group bg-white rounded-2xl overflow-hidden">
            <div class="relative h-44 bg-gray-100 overflow-hidden">
                ${isImage ? `<img src="${firstImg.url}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="${item.nama_kompetisi}" onerror="this.parentElement.innerHTML='<div class=\\'w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100\\'><i class=\\'fas fa-trophy text-4xl text-blue-300\\'></i></div>';">` : `<div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100"><i class="fas fa-trophy text-4xl text-blue-300"></i></div>`}
                <div class="absolute top-3 left-3"><span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider ${tb}">${item.tingkat||'N/A'}</span></div>
                <div class="absolute top-3 right-3"><span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider ${cb}">${item.capaian||'N/A'}</span></div>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-sm blue-main uppercase truncate mb-1">${item.nama||'-'}</h3>
                <p class="text-[10px] text-gray-400 font-medium mb-2">${item.prodi||'-'}${item.angkatan?' · '+item.angkatan:''}</p>
                <div class="border-t border-gray-100 my-2"></div>
                <p class="text-sm font-semibold text-gray-800 leading-snug line-clamp-2 mb-1.5">${item.nama_kompetisi||'-'}</p>
                <p class="text-[11px] text-gray-400 truncate mb-3"><i class="fas fa-building text-[10px] mr-1"></i>${item.penyelenggara||'-'}</p>
                <div class="flex items-center justify-between"><span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold">${item.kategori||'-'}</span><span class="text-[10px] text-gray-400 font-medium"><i class="far fa-calendar-alt mr-1"></i>${item.tahun||'-'}</span></div>
                <button onclick="showDetail('${item.id}')" class="mt-3 w-full bg-blue-main hover:bg-blue-900 text-white py-2.5 rounded-xl text-[11px] font-bold uppercase tracking-wider transition-all">Lihat Detail</button>
            </div>
        </div>`;
    }).join('');
}

// =============================================
// FILTER
// =============================================
function filterItems() {
    currentPage = 1;
    renderGrid();
    updatePagination();
}

function setCategory(cat, btn) {
    currentCategory = cat;
    document.querySelectorAll('.cat-btn').forEach(b => { b.classList.remove('tab-active'); b.classList.add('text-gray-400'); });
    btn.classList.add('tab-active');
    btn.classList.remove('text-gray-400');
    filterItems();
}

// =============================================
// PAGINATION
// =============================================
function updatePagination() {
    const filtered = allPrestasi.filter(item => {
        const search = document.getElementById('searchInput')?.value?.toLowerCase() || '';
        const matchesSearch = !search ||
            (item.nama || '').toLowerCase().includes(search) ||
            (item.nama_kompetisi || '').toLowerCase().includes(search) ||
            (item.prodi || '').toLowerCase().includes(search);
        const matchesCategory = (currentCategory === "Semua") || (item.kategori === currentCategory);
        return matchesSearch && matchesCategory;
    });

    const totalPages = Math.ceil(filtered.length / perPage);
    const container = document.getElementById('paginationContainer');
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const pageInfo = document.getElementById('pageInfo');

    if (!container) return;

    if (filtered.length <= perPage) {
        container.classList.add('hidden');
    } else {
        container.classList.remove('hidden');
        pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;
        btnPrev.disabled = currentPage === 1;
        btnNext.disabled = currentPage === totalPages;
    }
}

function prevPage() {
    if (currentPage > 1) {
        currentPage--;
        renderGrid();
        updatePagination();
    }
}

function nextPage() {
    const filtered = allPrestasi.filter(item => {
        const search = document.getElementById('searchInput')?.value?.toLowerCase() || '';
        return !search || (item.nama || '').toLowerCase().includes(search) || (item.nama_kompetisi || '').toLowerCase().includes(search) || (item.prodi || '').toLowerCase().includes(search);
    });
    const totalPages = Math.ceil(filtered.length / perPage);
    if (currentPage < totalPages) {
        currentPage++;
        renderGrid();
        updatePagination();
    }
}