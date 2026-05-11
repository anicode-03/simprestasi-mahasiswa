// =============================================
// DATA STATE
// =============================================
let allPrestasi = [];
let currentCategory = "Semua";
let currentImgIndex = 0;
let currentPopItem = null;
let popupImages = [];
let popupCurrentImg = 0;

// =============================================
// FETCH DATA DARI API
// =============================================
console.log('🔄 Memuat data dari API...');

fetch('/api/prestasi/all')
    .then(res => res.json())
    .then(data => {
        console.log('✅ Data diterima:', data.length, 'prestasi');
        allPrestasi = data;
        renderCards();
    })
    .catch(err => {
        console.error('❌ Gagal memuat data:', err);
        const grid = document.getElementById('prestasiGrid');
        if (grid) grid.innerHTML = '<div class="col-span-full text-center py-12"><p class="text-red-400">Gagal memuat data</p></div>';
    });

// =============================================
// RENDER CARDS
// =============================================
function renderCards(filterText = "") {
    const grid = document.getElementById('prestasiGrid');
    if (!grid) return;
    grid.innerHTML = '';

    const filtered = allPrestasi.filter(item => {
        const matchesSearch = !filterText ||
            (item.nama || '').toLowerCase().includes(filterText.toLowerCase()) ||
            (item.nama_kompetisi || '').toLowerCase().includes(filterText.toLowerCase()) ||
            (item.nim || '').toLowerCase().includes(filterText.toLowerCase()) ||
            (item.prodi || '').toLowerCase().includes(filterText.toLowerCase());
        const matchesCategory = (currentCategory === "Semua") || (item.kategori === currentCategory);
        return matchesSearch && matchesCategory;
    });

    const resultCount = document.getElementById('resultCount');
    if (resultCount) resultCount.innerText = `Menampilkan ${filtered.length} Prestasi`;

    if (filtered.length === 0) {
        grid.innerHTML = '<div class="col-span-full text-center py-12"><i class="fas fa-folder-open text-4xl text-gray-300 mb-3"></i><p class="text-gray-400">Tidak ada prestasi yang ditemukan</p></div>';
        return;
    }

    grid.innerHTML = filtered.map(item => {
        const images = item.images || [];
        
        // ✅ PERBAIKAN: Cari gambar tipe 'foto' dulu, atau yang ekstensinya gambar
        const firstImg = images.find(img => 
            img.tipe_file === 'foto' || 
            ['jpg','jpeg','png','gif','webp','svg'].includes(img.ext || '')
        ) || images[0];
        
        const isImage = firstImg && ['jpg','jpeg','png','gif','webp','svg'].includes(firstImg.ext || '');

        const tl = (item.tingkat || '').toLowerCase();
        const tb = tl.includes('internasional') ? 'bg-purple-600 text-white' : 
                   tl.includes('nasional') ? 'bg-emerald-600 text-white' : 
                   tl.includes('provinsi') ? 'bg-blue-600 text-white' : 'bg-slate-600 text-white';

        const cl = (item.capaian || '').toLowerCase();
        const cb = (cl.includes('1')||cl.includes('pertama')) ? 'bg-yellow-400 text-yellow-900' : 
                   (cl.includes('2')||cl.includes('kedua')) ? 'bg-gray-300 text-gray-700' : 
                   (cl.includes('3')||cl.includes('ketiga')) ? 'bg-orange-400 text-orange-900' : 'bg-white/90 text-gray-700';

        return `<div class="card-prestasi group bg-white rounded-2xl overflow-hidden">
            <div class="relative h-44 bg-gray-100 overflow-hidden">
                ${isImage 
                    ? `<img src="${firstImg.url}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="${item.nama_kompetisi}" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">`
                    : ''}
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100" style="${isImage ? 'display:none' : 'display:flex'}">
                    <i class="fas fa-trophy text-4xl text-blue-300"></i>
                </div>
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
function setCategory(category, btnElement) {
    currentCategory = category;
    document.querySelectorAll('.cat-btn').forEach(btn => { btn.classList.remove('tab-active'); btn.classList.add('text-gray-400'); });
    btnElement.classList.add('tab-active');
    btnElement.classList.remove('text-gray-400');
    renderCards(document.getElementById('searchInput')?.value || '');
}

// =============================================
// POPUP DETAIL
// =============================================
function showDetail(id) {
    fetch(`/prestasi/${id}/detail-public`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('popTitle').textContent = data.nama_kompetisi || '-';
            document.getElementById('popCapaian').textContent = data.capaian || '-';
            document.getElementById('popTingkat').textContent = data.tingkat || '-';
            document.getElementById('popNama').textContent = data.nama || '-';
            document.getElementById('popNim').textContent = data.nim || '-';
            document.getElementById('popProdi').textContent = data.prodi || '-';
            document.getElementById('popPembimbing').textContent = data.dosen_pembimbing || '-';
            document.getElementById('popPenyelenggara').textContent = data.penyelenggara || '-';
            document.getElementById('popTanggal').textContent = data.tanggal_pelaksanaan || '-';
            document.getElementById('popTempat').textContent = data.lokasi || '-';
            document.getElementById('popDeskripsi').textContent = data.deskripsi || '-';

            const capEl = document.getElementById('popCapaian');
            capEl.className = 'text-[10px] font-black px-4 py-1 rounded-full uppercase tracking-widest shadow-lg';
            const cap = (data.capaian || '').toLowerCase();
            if (cap.includes('1')||cap.includes('pertama')) capEl.classList.add('bg-yellow-400','text-yellow-900');
            else if (cap.includes('2')||cap.includes('kedua')) capEl.classList.add('bg-gray-300','text-gray-700');
            else if (cap.includes('3')||cap.includes('ketiga')) capEl.classList.add('bg-orange-400','text-orange-900');
            else capEl.classList.add('bg-white','text-gray-700');

            const fotos = (data.buktis || []).filter(b => b.tipe_file === 'foto');
            popupImages = fotos.length > 0 ? fotos.map(b => b.file_path) : (data.buktis || []).map(b => b.file_path);
            popupCurrentImg = 0;
            updatePopupImage();

            const container = document.getElementById('popupContainer');
            const content = document.getElementById('popupContent');
            container.classList.remove('hidden');
            container.classList.add('flex');
            setTimeout(() => { content.classList.remove('opacity-0','scale-95'); content.classList.add('opacity-100','scale-100'); }, 10);
            document.body.style.overflow = 'hidden';
        })
        .catch(err => { console.error(err); alert('Gagal memuat detail.'); });
}

function updatePopupImage() {
        const img = document.getElementById('popImg');
        if (!img) return;

        if (popupImages.length > 0) {
            img.src = popupImages[popupCurrentImg];
            img.style.cursor = 'pointer';
            img.title = 'Klik untuk melihat full screen';

            // ✅ Set tinggi maksimal
            img.style.maxHeight = '50vh';
            img.style.minHeight = '200px';
            img.style.objectFit = 'contain';
            img.style.width = '100%';

            img.onerror = function() {
                this.onerror = null;
                this.src = '';
                this.style.minHeight = '200px';
                this.style.background = 'linear-gradient(135deg, #1e3a8a, #3b82f6)';
            };
        } else {
            img.src = '';
            img.style.minHeight = '200px';
            img.style.background = 'linear-gradient(135deg, #1e3a8a, #3b82f6)';
        }
    }

function changePopImg(dir) {
    if (popupImages.length <= 1) return;
    popupCurrentImg = (popupCurrentImg + dir + popupImages.length) % popupImages.length;
    updatePopupImage();
}

function closePopup() {
    const container = document.getElementById('popupContainer');
    const content = document.getElementById('popupContent');
    if (!container || !content) return;
    content.classList.remove('opacity-100','scale-100');
    content.classList.add('opacity-0','scale-95');
    setTimeout(() => { container.classList.add('hidden'); container.classList.remove('flex'); document.body.style.overflow = 'auto'; }, 300);
}

// =============================================
// SEARCH
// =============================================
function handleSearch() { renderCards(document.getElementById('searchInput')?.value || ''); }
function filterItems() { handleSearch(); }

// =============================================
// SWIPER
// =============================================
function initSwiper() {
    const quoteSlider = document.querySelector('.quote-slider');
    if (quoteSlider && typeof Swiper !== 'undefined') {
        new Swiper('.quote-slider', {
            loop: true, autoplay: { delay: 4000 },
            pagination: { el: '.swiper-pagination', clickable: true },
            spaceBetween: 30,
        });
    }
}

// Di akhir file, sebelum window.addEventListener('load'...)

/* ===== FULL SCREEN GAMBAR ===== */
function openImgFullscreen() {
    const img = document.getElementById('popImg');
    let modal = document.getElementById('imgFullModal');
    
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'imgFullModal';
        modal.style.cssText = 'position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,0.95);';
        modal.onclick = closeImgFullscreen;
        modal.innerHTML = `
            <span onclick="event.stopPropagation();closeImgFullscreen();" 
                style="position:absolute;top:20px;right:20px;z-index:10;width:48px;height:48px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:22px;cursor:pointer;font-family:Arial;">&times;</span>
            <img id="imgFullSrc" src="" 
                style="max-width:95vw;max-height:95vh;object-fit:contain;">
        `;
        document.body.appendChild(modal);
    }
    
    const fullImg = document.getElementById('imgFullSrc');
    if (img && fullImg) {
        fullImg.src = img.src;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeImgFullscreen() {
    const modal = document.getElementById('imgFullModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// =============================================
// INIT
// =============================================
window.addEventListener('load', () => {
    initSwiper();
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.addEventListener('keypress', e => { if (e.key === 'Enter') handleSearch(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closePopup(); });
});