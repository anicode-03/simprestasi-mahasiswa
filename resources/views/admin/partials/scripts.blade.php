<script>
    // ===================== DATA STATE =====================
    // let mahasiswaData = [
    //     { nim: 'E41251131', nama: 'Ani Rizqi Z.S', jurusan: 'Teknologi Informasi', angkatan: '2025', status: 'Aktif', prestasi: 3 },
    //     { nim: 'E41251146', nama: 'Erix Agung W.', jurusan: 'Teknologi Informasi', angkatan: '2025', status: 'Aktif', prestasi: 2 },
    //     { nim: 'E41251122', nama: 'Fikriyah Imtyaz', jurusan: 'Teknologi Informasi', angkatan: '2025', status: 'Aktif', prestasi: 1 },
    //     { nim: 'E41242089', nama: 'Budi Santoso', jurusan: 'Pertanian', angkatan: '2024', status: 'Aktif', prestasi: 0 },
    //     { nim: 'E41232045', nama: 'Siti Rahayu', jurusan: 'Kesehatan', angkatan: '2023', status: 'Cuti', prestasi: 1 },
    // ];

    // let jurusanData = [
    //     { kode: 'TI', nama: 'Teknologi Informasi', kajur: 'Dr. Ahmad Fauzi, M.T.', prodi: 5 },
    //     { kode: 'PP', nama: 'Pertanian', kajur: 'Dr. Sri Wahyuni, M.P.', prodi: 4 },
    //     { kode: 'KES', nama: 'Kesehatan', kajur: 'Dr. Rina Hastuti, M.Kes.', prodi: 3 },
    // ];

    // let prestasiData = [
    //     { id: 1, nim: 'E41251131', nama: 'Ani Rizqi Ziarotus S.', jurusan: 'Teknologi Informasi', prestasi: 'Juara 1', lomba: 'Robotic International Challenge', kategori: 'Sains', tingkat: 'Internasional', tahun: '2024' },
    //     { id: 2, nim: 'E41251146', nama: 'Fikriyah Imtiyaz', jurusan: 'Teknologi Informasi', prestasi: 'Finalis', lomba: 'PIMNAS Ke-37', kategori: 'Karya Ilmiah', tingkat: 'Nasional', tahun: '2024' },
    //     { id: 3, nim: 'E41252200', nama: 'Erix Agung Wibowo', jurusan: 'Teknik', prestasi: 'Juara 3', lomba: 'PORPROV Jawa Timur VIII', kategori: 'Olahraga', tingkat: 'Provinsi', tahun: '2023' },
    // ];

    // let kategoriData = [
    //     { id: 1, nama: 'Akademik', icon: 'fas fa-graduation-cap', color: 'blue', count: 5 },
    //     { id: 2, nama: 'Olahraga', icon: 'fas fa-trophy', color: 'amber', count: 10 },
    //     { id: 3, nama: 'Sains', icon: 'fas fa-flask', color: 'emerald', count: 8 },
    //     { id: 4, nama: 'Seni', icon: 'fas fa-palette', color: 'purple', count: 15 },
    //     { id: 5, nama: 'Sosial', icon: 'fas fa-hands-helping', color: 'rose', count: 3 },
    // ];

    // let tingkatData = [
    //     { id: 1, nama: 'Kabupaten', icon: 'fas fa-map-marker-alt', poin: 10, count: 5 },
    //     { id: 2, nama: 'Provinsi', icon: 'fas fa-globe-asia', poin: 25, count: 10 },
    //     { id: 3, nama: 'Nasional', icon: 'fas fa-flag', poin: 50, count: 8 },
    //     { id: 4, nama: 'Internasional', icon: 'fas fa-globe', poin: 100, count: 15 },
    //     { id: 5, nama: 'Lokal', icon: 'fas fa-building', poin: 5, count: 3 },
    // ];

    let editingMhsIndex = -1;
    let editingJurusanIndex = -1;
    let editingKategoriId = null;
    let editingTingkatId = null;
    let editingPrestasiId = null;
    let confirmCallback = null;
    let selectedColor = 'blue';

    const colorPalette = {
        blue: { bg: 'bg-blue-50', text: 'text-blue-600', ring: 'bg-blue-500' },
        emerald: { bg: 'bg-emerald-50', text: 'text-emerald-600', ring: 'bg-emerald-500' },
        amber: { bg: 'bg-amber-50', text: 'text-amber-600', ring: 'bg-amber-500' },
        purple: { bg: 'bg-purple-50', text: 'text-purple-600', ring: 'bg-purple-500' },
        rose: { bg: 'bg-rose-50', text: 'text-rose-600', ring: 'bg-rose-500' },
        orange: { bg: 'bg-orange-50', text: 'text-orange-600', ring: 'bg-orange-500' },
    };

    function getBadgeClass(value) {
        const map = {
            'Internasional': 'bg-purple-50 text-purple-600 border-purple-100',
            'Nasional': 'bg-emerald-50 text-emerald-600 border-emerald-100',
            'Provinsi': 'bg-slate-50 text-slate-600 border-slate-100',
            'Kabupaten': 'bg-orange-50 text-orange-600 border-orange-100',
            'Sains': 'bg-blue-50 text-blue-600 border-blue-100',
            'Akademik': 'bg-indigo-50 text-indigo-600 border-indigo-100',
            'Olahraga': 'bg-orange-50 text-orange-600 border-orange-100',
            'Karya Ilmiah': 'bg-amber-50 text-amber-600 border-amber-100',
            'Wirausaha': 'bg-cyan-50 text-cyan-600 border-cyan-100',
            'Seni': 'bg-pink-50 text-pink-600 border-pink-100',
        };
        return map[value] || 'bg-slate-50 text-slate-600 border-slate-100';
    }

    function getPrestasiColor(p) {
        if (p === 'Juara 1') return 'text-indigo-700';
        if (p === 'Juara 2') return 'text-emerald-700';
        if (p === 'Juara 3') return 'text-orange-700';
        if (p === 'Finalis') return 'text-emerald-700';
        return 'text-slate-600';
    }

    function getPrestasiDot(p) {
        if (p === 'Juara 1') return 'bg-indigo-500';
        if (p === 'Juara 2') return 'bg-emerald-500';
        if (p === 'Juara 3') return 'bg-orange-500';
        if (p === 'Finalis') return 'bg-emerald-500';
        return 'bg-slate-400';
    }

    // ===================== NAVIGATION =====================
    const navLinks = document.querySelectorAll('.nav-link');
    const sectionIds = ['dashboardTab', 'verifikasiTab', 'dataprestasiTab', 'datamahasiswaTab', 'datajurusanTab', 'kategoriTab'];
    const menuNames = ['Dashboard', 'Verifikasi', 'Data Prestasi', 'Data Mahasiswa', 'Data Jurusan', 'Kategori'];

    function switchTab(menuName) {
        localStorage.setItem('simpresma_active_tab', menuName);
        navLinks.forEach(l => {
            const span = l.querySelector('span');
            if (span && span.innerText.trim() === menuName) {
                l.classList.add('active');
                l.classList.remove('opacity-70');
                l.classList.add('opacity-100');
            } else {
                l.classList.remove('active');
                l.classList.remove('opacity-100');
                l.classList.add('opacity-70');
            }
        });
        sectionIds.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        });
        const idx = menuNames.indexOf(menuName);
        if (idx >= 0) {
            const el = document.getElementById(sectionIds[idx]);
            if (el) el.classList.remove('hidden');
        }
        document.getElementById('pageTitle').innerText = menuName;
        if (menuName === 'Dashboard') initDashboardCharts();
        if (menuName === 'Data Prestasi') renderPrestasiTable();
        if (menuName === 'Data Mahasiswa') renderMahasiswaTable();
        if (menuName === 'Data Jurusan') renderJurusanTable();
        if (menuName === 'Kategori') { renderKategoriList(); renderTingkatList(); }
    }

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const span = this.querySelector('span');
            if (span) switchTab(span.innerText.trim());
        });
    });

    window.addEventListener('DOMContentLoaded', () => {
        const last = localStorage.getItem('simpresma_active_tab') || 'Dashboard';
        setTimeout(() => switchTab(last), 10);
    });

    // ===================== CHARTS =====================
    let trendChart = null, jurusanChart = null;

    function initDashboardCharts() {
        const ctxTrend = document.getElementById('trendChart');
        if (ctxTrend) {
            if (trendChart) trendChart.destroy();
            trendChart = new Chart(ctxTrend, {
                type: 'line',
                data: {
                    labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                    datasets: [{ label: 'Jumlah Prestasi', data: [45,52,48,70,65,90,85,110,105,130,120,150], borderColor: '#1e3a8a', backgroundColor: 'rgba(30,58,138,0.05)', borderWidth: 4, fill: true, tension: 0.4, pointRadius: 0, pointHoverRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { borderDash: [5,5] }, ticks: { font: { weight: 'bold' } } }, x: { grid: { display: false }, ticks: { font: { weight: 'bold' } } } } }
            });
        }
        const ctxJurusan = document.getElementById('jurusanChart');
        if (ctxJurusan) {
            if (jurusanChart) jurusanChart.destroy();
            jurusanChart = new Chart(ctxJurusan, {
                type: 'polarArea',
                data: { labels: ['TI','Teknik','Kesehatan','Bisnis','Bahasa'], datasets: [{ data: [450,320,280,210,150], backgroundColor: ['#1e3a8a','#3b82f6','#60a5fa','#93c5fd','#bfdbfe'], borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { r: { display: false } } }
            });
        }
    }

    // ===================== TOAST =====================
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle' };
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `<i class="fas ${icons[type]}"></i><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => { toast.classList.add('removing'); setTimeout(() => toast.remove(), 300); }, 3000);
    }

    // ===================== CONFIRM DIALOG =====================
    function showConfirm(title, msg, color, callback) {
        confirmCallback = callback;
        document.getElementById('confirmTitle').innerText = title;
        document.getElementById('confirmMsg').innerText = msg;
        const icon = document.getElementById('confirmIcon');
        const btn = document.getElementById('confirmOkBtn');
        if (color === 'red') {
            icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl bg-rose-100 text-rose-500';
            icon.innerHTML = '<i class="fas fa-trash-alt"></i>';
            btn.className = 'flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all bg-rose-500 hover:bg-rose-600';
        } else {
            icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl bg-amber-100 text-amber-500';
            icon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            btn.className = 'flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all bg-amber-500 hover:bg-amber-600';
        }
        document.getElementById('confirmDialog').classList.remove('hidden');
    }

    function cancelConfirm() { document.getElementById('confirmDialog').classList.add('hidden'); }

    document.getElementById('confirmOkBtn').addEventListener('click', () => {
        document.getElementById('confirmDialog').classList.add('hidden');
        if (confirmCallback) confirmCallback();
    });

    // ===================== MODAL HELPERS =====================
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) { if (e.target === this) closeModal(this.id); });
    });

    // ===================== DATA PRESTASI =====================
    function renderPrestasiTable() {
        const search = (document.getElementById('searchFilter')?.value || '').toLowerCase();
        const jurusan = document.getElementById('jurusanFilterPrestasi')?.value || '';
        const kategori = document.getElementById('kategoriFilter')?.value || '';
        const tingkat = document.getElementById('tingkatFilter')?.value || '';
        const tahun = document.getElementById('tahunFilter')?.value || '';

        const filtered = prestasiData.filter(p => {
            const matchSearch = !search || p.nim.toLowerCase().includes(search) || p.nama.toLowerCase().includes(search) || p.lomba.toLowerCase().includes(search);
            const matchJurusan = !jurusan || p.jurusan === jurusan;
            const matchKategori = !kategori || p.kategori === kategori;
            const matchTingkat = !tingkat || p.tingkat === tingkat;
            const matchTahun = !tahun || p.tahun === tahun;
            return matchSearch && matchJurusan && matchKategori && matchTingkat && matchTahun;
        });

        const tbody = document.getElementById('prestasiTableBody');
        const noData = document.getElementById('noData');
        const table = document.getElementById('tablePrestasi');

        if (filtered.length === 0) {
            tbody.innerHTML = '';
            noData.classList.remove('hidden');
            table.classList.add('hidden');
        } else {
            noData.classList.add('hidden');
            table.classList.remove('hidden');
            tbody.innerHTML = filtered.map(p => {
                const tingkatLabel = p.tingkat.length > 5 ? p.tingkat.substring(0,5) : p.tingkat;
                return `
            <tr class="data-row group">
                <td class="px-6 py-5"><span class="text-xs font-mono font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">${p.nim}</span></td>
                <td class="px-6 py-5"><div class="text-xs font-extrabold text-slate-800">${p.nama}</div><div class="text-[10px] text-slate-400">${p.jurusan}</div></td>
                <td class="px-6 py-5"><div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full ${getPrestasiDot(p.prestasi)}"></span><span class="text-xs font-bold ${getPrestasiColor(p.prestasi)}">${p.prestasi}</span></div></td>
                <td class="px-6 py-5"><span class="text-xs text-slate-600 font-medium italic">${p.lomba}</span></td>
                <td class="px-6 py-5 text-center"><span class="px-2.5 py-1 rounded-lg text-[10px] font-bold border uppercase ${getBadgeClass(p.kategori)}">${p.kategori}</span></td>
                <td class="px-6 py-5 text-center"><span class="px-2.5 py-1 rounded-lg text-[10px] font-bold border uppercase ${getBadgeClass(p.tingkat)}">${tingkatLabel}</span></td>
                <td class="px-6 py-5 text-center"><span class="text-xs font-bold text-slate-500">${p.tahun}</span></td>
                <td class="px-6 py-5 text-center"><div class="flex items-center justify-center gap-2 opacity-50 group-hover:opacity-100 transition-all"><button onclick="editPrestasi(${p.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-emerald-600 hover:text-white transition-all flex items-center justify-center" title="Edit"><i class="fas fa-edit text-[10px]"></i></button><button onclick="deletePrestasi(${p.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center" title="Hapus"><i class="fas fa-trash text-[10px]"></i></button></div></td>
            </tr>`;
            }).join('');
        }
        document.getElementById('visibleCount').innerText = filtered.length;
    }

    function openPrestasiModal(id = null) { /* ... */ }
    function savePrestasi() { /* ... */ }
    function editPrestasi(id) { openPrestasiModal(id); }
    function deletePrestasi(id) { /* ... */ }
    function resetFilters() { /* ... */ }

    ['searchFilter','jurusanFilterPrestasi','kategoriFilter','tingkatFilter','tahunFilter'].forEach(id => {
        const el = document.getElementById(id);
        if (el) { el.addEventListener('input', renderPrestasiTable); el.addEventListener('change', renderPrestasiTable); }
    });

    // ===================== MAHASISWA =====================
    function renderMahasiswaTable() { /* ... */ }
    function openMahasiswaModal(editIdx = -1) { /* ... */ }
    function saveMahasiswa() { /* ... */ }
    function editMahasiswa(idx) { openMahasiswaModal(idx); }
    function deleteMahasiswa(idx) { /* ... */ }
    function viewMahasiswaDetail(idx) { /* ... */ }

    ['mhsSearchInput','mhsJurusanFilter','mhsAngkatanFilter','mhsStatusFilter'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', renderMahasiswaTable);
        document.getElementById(id)?.addEventListener('change', renderMahasiswaTable);
    });

    // ===================== JURUSAN =====================
    function renderJurusanTable() { /* ... */ }
    function openJurusanModal(editIdx = -1) { /* ... */ }
    function saveJurusan() { /* ... */ }
    function editJurusan(idx) { openJurusanModal(idx); }
    function deleteJurusan(idx) { /* ... */ }

    document.getElementById('jurusanSearchInput')?.addEventListener('input', renderJurusanTable);

    // ===================== KATEGORI & TINGKAT =====================
    function renderKategoriList() { /* ... */ }
    function renderTingkatList() { /* ... */ }
    function openKategoriModal(id = null) { /* ... */ }
    function selectColor(btn, color) { /* ... */ }
    function saveKategori() { /* ... */ }
    function editKategori(id) { openKategoriModal(id); }
    function deleteKategori(id) { /* ... */ }
    function openTingkatModal(id = null) { /* ... */ }
    function saveTingkat() { /* ... */ }
    function editTingkat(id) { openTingkatModal(id); }
    function deleteTingkat(id) { /* ... */ }

    document.getElementById('katSearchInput')?.addEventListener('input', renderKategoriList);
    document.getElementById('tingkatSearchInput')?.addEventListener('input', renderTingkatList);

    // ===================== VERIFIKASI =====================
    function verifikasiAction(status, id) {
        if (status === 'disetujui') {
            updateStatus(id, status, 'Prestasi disetujui.');
        } else {
            openCatatanModal(id, status);
        }
    }

    function openCatatanModal(id, action) {
        document.getElementById('currentPrestasiId').value = id;
        document.getElementById('currentAction').value = action;
        document.getElementById('catatanText').value = '';

        const actionLabels = { 'ditolak': 'Tolak Pengajuan', 'revisi': 'Minta Revisi' };
        const btnColors = { 'ditolak': 'bg-rose-500 hover:bg-rose-600', 'revisi': 'bg-amber-500 hover:bg-amber-600' };

        document.getElementById('catatanModalTitle').innerText = actionLabels[action] || 'Konfirmasi';
        const confirmBtn = document.getElementById('confirmActionBtn');
        confirmBtn.className = `flex-1 py-3 text-white rounded-2xl text-sm font-black transition-all shadow-lg ${btnColors[action] || 'bg-primary hover:bg-blue-900 shadow-blue-100'}`;

        openModal('modalCatatan');
        setTimeout(() => document.getElementById('catatanText').focus(), 100);
    }

    function closeCatatanModal() {
        closeModal('modalCatatan');
        document.getElementById('catatanText').value = '';
    }

    function executeAction() {
        const id = document.getElementById('currentPrestasiId').value;
        const action = document.getElementById('currentAction').value;
        const catatan = document.getElementById('catatanText').value.trim();

        if (!catatan) { showToast('Catatan wajib diisi!', 'error'); return; }
        updateStatus(id, action, catatan);
        closeCatatanModal();
    }

    async function updateStatus(id, status, catatan = '') {
        const actionLabels = { 'disetujui': 'menyetujui', 'ditolak': 'menolak', 'revisi': 'merevisi' };
        showToast(`Sedang ${actionLabels[status]}...`, 'info');

        try {
            const response = await fetch(`/admin/verifikasi/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ status: status, catatan_admin: catatan })
            });

            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                const card = document.getElementById(`prestasi-${id}`);
                if (card) {
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        card.remove();
                        updatePendingCount();
                        const container = document.getElementById('verifikasiContainer');
                        if (container && container.querySelectorAll('.verif-card').length === 0) {
                            container.innerHTML = `<div class="text-center py-20 col-span-full"><i class="fas fa-check-circle text-5xl text-emerald-300 mb-4 block"></i><p class="text-slate-400 text-lg font-medium">Tidak ada pengajuan yang menunggu verifikasi</p></div>`;
                        }
                    }, 300);
                }
            } else {
                showToast(data.message || 'Gagal melakukan verifikasi', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
        }
    }
    

    function loadVerifikasiData() {
        showToast('Memperbarui data...', 'info');
        location.reload();
    }

    async function updatePendingCount() {
        try {
            const response = await fetch('/admin/verifikasi/count', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });
            const data = await response.json();
            const countEl = document.getElementById('pendingCount');
            if (countEl) countEl.innerText = data.count;
        } catch (error) { console.error('Error updating count:', error); }
    }

    // ===================== ACCORDION =====================
    function toggleAccordion(id) {
        const body = document.getElementById(id);
        const chevron = document.getElementById('chevron-' + id);
        const isOpen = body.classList.contains('open');
        body.classList.toggle('open', !isOpen);
        chevron.classList.toggle('rotated', !isOpen);
        if (!isOpen) { chevron.classList.remove('fa-chevron-down'); chevron.classList.add('fa-chevron-up'); }
        else { chevron.classList.remove('fa-chevron-up'); chevron.classList.add('fa-chevron-down'); }
    }

    // ===================== IMAGE PREVIEW =====================
    function previewImg(url, caption) {
        const modal = document.getElementById('imgPreviewModal');
        const img = document.getElementById('imgPreviewSrc');
        const captionEl = document.getElementById('imgPreviewCaption');

        if (!modal || !img) return;

        img.src = url;
        if (captionEl) captionEl.innerText = caption || '';

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeImgPreview() {
        const modal = document.getElementById('imgPreviewModal');
        const img = document.getElementById('imgPreviewSrc');

        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        if (img) img.src = '';
    }

    // ===================== PDF VIEWER =====================
    function openPDF(url, title) {
        const modal = document.getElementById('modalPDF');
        const viewer = document.getElementById('pdfViewer');
        const pdfTitle = document.getElementById('pdfTitle');
        const pdfFileName = document.getElementById('pdfFileName');
        const downloadBtn = document.getElementById('pdfDownloadBtn');
        const loading = document.getElementById('pdfLoading');

        if (!modal || !viewer) return;

        pdfTitle.innerText = 'Preview PDF';
        pdfFileName.innerText = title || 'Dokumen PDF';
        downloadBtn.href = url;

        if (loading) loading.style.display = 'flex';
        viewer.style.display = 'none';

        fetch(url)
            .then(response => response.blob())
            .then(blob => {
                const blobUrl = URL.createObjectURL(blob);
                viewer.src = blobUrl;
            })
            .catch(() => { viewer.src = url; });

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closePDFModal() {
        const modal = document.getElementById('modalPDF');
        const viewer = document.getElementById('pdfViewer');
        const loading = document.getElementById('pdfLoading');

        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        if (viewer) {
            if (viewer.src && viewer.src.startsWith('blob:')) URL.revokeObjectURL(viewer.src);
            viewer.src = '';
            viewer.style.display = 'none';
        }
        if (loading) loading.style.display = 'flex';
    }

    // ===================== KEYBOARD SHORTCUTS =====================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImgPreview();
            closePDFModal();
            closeCatatanModal();
        }
    });
</script>