<script>
    // ===================== DATA STATE =====================
    let editingMhsIndex = -1;
    let editingJurusanIndex = -1;
    let editingKategoriId = null;
    let editingTingkatId = null;
    let editingPrestasiId = null;
    let confirmCallback = null;
    let selectedColor = 'blue';
    let prestasiDataGlobal = [];
    let isLoadingPrestasi = false;
    let isLoadingMahasiswa = false;

    // Pagination state for Prestasi
    let currentPage = 1;
    let rowsPerPage = 10;
    let prestasiViewMode = 'table'; // 'table' | 'card'

    // Data Mahasiswa state
    let mahasiswaDataGlobal = [];
    let currentMhsPage = 1;
    let mhsRowsPerPage = 10;

    const colorPalette = {
        blue: {
            bg: 'bg-blue-50',
            text: 'text-blue-600',
            ring: 'bg-blue-500'
        },
        emerald: {
            bg: 'bg-emerald-50',
            text: 'text-emerald-600',
            ring: 'bg-emerald-500'
        },
        amber: {
            bg: 'bg-amber-50',
            text: 'text-amber-600',
            ring: 'bg-amber-500'
        },
        purple: {
            bg: 'bg-purple-50',
            text: 'text-purple-600',
            ring: 'bg-purple-500'
        },
        rose: {
            bg: 'bg-rose-50',
            text: 'text-rose-600',
            ring: 'bg-rose-500'
        },
        orange: {
            bg: 'bg-orange-50',
            text: 'text-orange-600',
            ring: 'bg-orange-500'
        },
    };

    // ===================== HELPER FUNCTIONS =====================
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

    function getPrestasiColor(prestasi) {
        const map = {
            'Juara 1': 'text-amber-400',
            'Juara 2': 'text-slate-400',
            'Juara 3': 'text-amber-600',
            'Finalis': 'text-emerald-600',
            'Harapan 1': 'text-blue-600',
            'Harapan 2': 'text-blue-500',
            'Best Speaker': 'text-purple-600',
            'Best Paper': 'text-indigo-600',
            'Partisipan': 'text-slate-400',
        };
        return map[prestasi] || 'text-slate-700';
    }

    function getPrestasiDot(prestasi) {
        const map = {
            'Juara 1': 'bg-amber-500',
            'Juara 2': 'bg-slate-400',
            'Juara 3': 'bg-amber-700',
            'Finalis': 'bg-emerald-500',
            'Harapan 1': 'bg-blue-500',
            'Harapan 2': 'bg-blue-400',
            'Best Speaker': 'bg-purple-500',
            'Best Paper': 'bg-indigo-500',
            'Partisipan': 'bg-slate-300',
        };
        return map[prestasi] || 'bg-slate-400';
    }

    function escapeHtml(text) {
        if (!text) return '-';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // ===================== TOAST & CONFIRM =====================
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            info: 'fa-info-circle'
        };
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `<i class="fas ${icons[type]}"></i><span>${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('removing');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function showConfirm(title, msg, color, callback) {
        confirmCallback = callback;
        document.getElementById('confirmTitle').innerText = title;
        document.getElementById('confirmMsg').innerText = msg;
        const icon = document.getElementById('confirmIcon');
        const btn = document.getElementById('confirmOkBtn');

        if (color === 'red') {
            if (icon) {
                icon.className =
                    'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl bg-rose-100 text-rose-500';
                icon.innerHTML = '<i class="fas fa-trash-alt"></i>';
            }
            if (btn) {
                btn.className =
                    'flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all bg-rose-500 hover:bg-rose-600';
                btn.innerText = 'Ya, Hapus';
            }
        } else if (color === 'emerald') {
            // TEMA WARNA HIJAU UNTUK SETUJUI PRESTASI
            if (icon) {
                icon.className =
                    'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl bg-emerald-100 text-emerald-500';
                icon.innerHTML = '<i class="fas fa-check-circle"></i>';
            }
            if (btn) {
                btn.className =
                    'flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all bg-emerald-500 hover:bg-emerald-600';
                btn.innerText = 'Ya, Setujui'; // Mengubah teks tombol secara dinamis
            }
        } else {
            if (icon) {
                icon.className =
                    'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl bg-amber-100 text-amber-500';
                icon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            }
            if (btn) {
                btn.className =
                    'flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all bg-amber-500 hover:bg-amber-600';
                btn.innerText = 'Ya, Proses';
            }
        }

        // PAKSA EVENT CLICK LANGSUNG DARI JAVASCRIPT AGAR PASTI BERFUNGSI
        if (btn) {
            btn.onclick = function() {
                if (typeof confirmCallback === 'function') {
                    confirmCallback();
                }
            };
        }

        const dialog = document.getElementById('confirmDialog');
        if (dialog) dialog.classList.remove('hidden');
    }

    function cancelConfirm() {
        const dialog = document.getElementById('confirmDialog');
        if (dialog) dialog.classList.add('hidden');
    }

    // ===================== MODAL HELPERS =====================
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.remove('hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('hidden');
    }

    // ===================== NAVIGATION =====================
    function switchTab(menuName) {
        localStorage.setItem('simpresma_active_tab', menuName);

        const navLinks = document.querySelectorAll('.nav-link');
        const sectionIds = ['dashboardTab', 'verifikasiTab', 'dataprestasiTab', 'datamahasiswaTab', 'datajurusanTab',
            'kategoriTab'
        ];
        const menuNames = ['Dashboard', 'Verifikasi', 'Data Prestasi', 'Data Mahasiswa', 'Data Jurusan', 'Kategori'];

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

        const pageTitle = document.getElementById('pageTitle');
        if (pageTitle) pageTitle.innerText = menuName;

        if (menuName === 'Dashboard' && typeof initDashboardCharts === 'function') {
            initDashboardCharts();
        }
        if (menuName === 'Data Prestasi' && typeof loadPrestasiFromDatabase === 'function') {
            if (prestasiDataGlobal.length === 0) {
                loadPrestasiFromDatabase();
            } else {
                renderPrestasiTable();
            }
        }
        if (menuName === 'Data Mahasiswa' && typeof renderMahasiswaTable === 'function') {
            if (mahasiswaDataGlobal.length === 0) {
                loadMahasiswaFromDatabase();
            } else {
                renderMahasiswaTable();
            }
        }
        if (menuName === 'Data Jurusan' && typeof renderJurusanTable === 'function') {
            renderJurusanTable();
        }
        if (menuName === 'Kategori') {
            if (typeof renderKategoriList === 'function') renderKategoriList();
            if (typeof renderTingkatList === 'function') renderTingkatList();
        }
    }

    // ===================== CHARTS & DATA INTEGRATION (REAL DATA) =====================
    // Simpan instance chart secara global
    let trendChartInstance = null;
    let jurusanChartInstance = null;

    document.addEventListener("DOMContentLoaded", function() {
        // Jalankan pengambilan data secara otomatis saat halaman terbuka
        loadRealDashboardStats();
    });

    async function loadRealDashboardStats(selectedYear = null) {
        try {
            const year = selectedYear || document.getElementById('chartYearFilter').value || new Date()
                .getFullYear();

            // Panggil endpoint getStats dari DashboardController
            const response = await fetch(`/admin/dashboard-stats?year=${year}`);
            if (!response.ok) throw new Error('Gagal mengambil data statistik.');

            const data = await response.json();

            // 1. ISI DATA KARTU STATISTIK UTAMA
            if (document.getElementById('dashTotalPrestasi')) document.getElementById('dashTotalPrestasi')
                .innerText = data.total_prestasi;
            if (document.getElementById('dashMenungguVerif')) document.getElementById('dashMenungguVerif')
                .innerText = data.total_verif;
            if (document.getElementById('dashTotalMahasiswa')) document.getElementById('dashTotalMahasiswa')
                .innerText = data.total_mahasiswa;
            if (document.getElementById('dashTotalRevisi')) document.getElementById('dashTotalRevisi').innerText =
                data.total_revisi;

            // Bonus hitungan persentase (jika ada data persentase perubahan)
            if (document.getElementById('dashPercentValue') && data.percent_change !== undefined) {
                document.getElementById('dashPercentValue').innerText = `${data.percent_change}%`;
            }

            // 2. RENDERING GRAFIK TREN & DATA JURUSAN
            renderDashboardCharts(data.trend_data, data.jurusan_labels, data.jurusan_data);

            // 3. GENERATE LEGENDA DATA JURUSAN SECARA OTOMATIS
            const legendContainer = document.getElementById('jurusanLegendContainer');
            if (legendContainer) {
                if (!data.jurusan_labels || data.jurusan_labels.length === 0) {
                    legendContainer.innerHTML =
                        `<div class="text-center text-xs text-slate-400 py-2">Belum ada data prestasi jurusan</div>`;
                } else {
                    const colorPalette = ['#1e40af', '#3b82f6', '#60a5fa', '#93c5fd', '#cbd5e1'];
                    legendContainer.innerHTML = data.jurusan_labels.map((label, index) => `
                    <div class="flex items-center justify-between text-xs border-b border-slate-50 pb-1.5 last:border-0 last:pb-0">
                        <span class="flex items-center font-semibold text-slate-600 truncate mr-2">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 mr-2" style="background-color: ${colorPalette[index] || '#94a3b8'}"></span>
                            ${label}
                        </span>
                        <span class="font-bold text-slate-800 shrink-0">${data.jurusan_data[index]} Berkas</span>
                    </div>
                `).join('');
                }
            }

            // 4. ISI TABEL TOP MAHASISWA
            const topMhsContainer = document.getElementById('topMahasiswaContainer');
            if (topMhsContainer) {
                if (!data.top_mahasiswa || data.top_mahasiswa.length === 0) {
                    topMhsContainer.innerHTML =
                        `<tr><td colspan="2" class="py-4 text-center text-xs text-slate-400">Belum ada data prestasi</td></tr>`;
                } else {
                    topMhsContainer.innerHTML = data.top_mahasiswa.map((mhs, index) => {
                        const badgeColors = [
                            'bg-amber-50 text-amber-600 border border-amber-100', // Juara 1
                            'bg-slate-50 text-slate-600 border border-slate-200', // Juara 2
                            'bg-orange-50 text-orange-700 border border-orange-100' // Juara 3
                        ];
                        return `
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center font-black text-xs ${badgeColors[index] || 'bg-slate-100 text-slate-500'}">
                                        ${index + 1}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">${mhs.nama}</p>
                                        <p class="text-[10px] text-slate-400 font-medium truncate">${mhs.prodi}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-right py-3"><span class="text-xs font-black text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">${mhs.jumlah_prestasi} Berkas</span></td>
                        </tr>
                    `;
                    }).join('');
                }
            }

            // 5. ISI LOG AKTIVITAS VALIDASI ADMIN
            const logContainer = document.getElementById('adminActivityLogContainer');
            if (logContainer) {
                if (!data.activity_logs || data.activity_logs.length === 0) {
                    logContainer.innerHTML =
                        `<div class="text-center py-6 text-slate-400 text-xs">Belum ada riwayat validasi terbaru</div>`;
                } else {
                    logContainer.innerHTML = data.activity_logs.map(log => {
                        let typeConfig = {
                            color: 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            icon: 'fa-check'
                        };

                        if (log.action === 'REVISION') {
                            typeConfig = {
                                color: 'bg-amber-50 text-amber-600 border-amber-100',
                                icon: 'fa-undo-alt'
                            };
                        } else if (log.action === 'REJECTED') {
                            typeConfig = {
                                color: 'bg-rose-50 text-rose-600 border-rose-100',
                                icon: 'fa-times'
                            };
                        }

                        return `
                        <div class="flex items-start space-x-4 border-b border-slate-50 pb-4 last:border-0 last:pb-0">
                            <div class="w-9 h-9 rounded-xl ${typeConfig.color} border flex items-center justify-center shrink-0">
                                <i class="fas ${typeConfig.icon} text-xs"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-700 line-clamp-2">${log.description}</p>
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">${log.admin_name} • ${log.time_ago}</p>
                            </div>
                        </div>
                    `;
                    }).join('');
                }
            }

        } catch (error) {
            console.error("Gagal memuat data dashboard:", error);
        }
    }

    function renderDashboardCharts(trendValues, jurusanLabels, jurusanValues) {
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // --- CHART TREN PERTUMBUHAN (LINE) ---
        const ctxTrend = document.getElementById('trendChart');
        if (ctxTrend) {
            if (trendChartInstance) trendChartInstance.destroy();

            trendChartInstance = new Chart(ctxTrend.getContext('2d'), {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Berkas Disetujui',
                        data: trendValues,
                        borderColor: '#1e40af',
                        backgroundColor: 'rgba(30, 64, 175, 0.03)',
                        borderWidth: 3.5,
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#1e40af',
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f8fafc'
                            },
                            ticks: {
                                font: {
                                    size: 10,
                                    weight: 'bold'
                                },
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 10,
                                    weight: 'bold'
                                },
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        }

        // --- CHART DATA JURUSAN (DOUGHNUT) ---
        const ctxJurusan = document.getElementById('jurusanChart');
        if (ctxJurusan) {
            if (jurusanChartInstance) jurusanChartInstance.destroy();

            jurusanChartInstance = new Chart(ctxJurusan.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: jurusanLabels,
                    datasets: [{
                        data: jurusanValues,
                        backgroundColor: ['#1e40af', '#3b82f6', '#60a5fa', '#93c5fd', '#cbd5e1'],
                        borderWidth: 3,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '78%'
                }
            });
        }
    }

    // ===================== DATA PRESTASI =====================
    async function loadPrestasiFromDatabase() {
        if (isLoadingPrestasi) return;
        isLoadingPrestasi = true;

        try {
            showToast('Memuat data prestasi...', 'info');

            const response = await fetch('/admin/prestasi-data', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            console.log('Status:', response.status);
            console.log('OK:', response.ok);

            const text = await response.text();
            console.log('Response text length:', text.length);
            console.log('Response text preview:', text.substring(0, 500));

            if (!text || text.trim() === '') {
                throw new Error('Response kosong dari server');
            }

            const data = JSON.parse(text);

            prestasiDataGlobal = Array.isArray(data) ? data : [];
            currentPage = 1;
            renderPrestasiTable();
            showToast(`Berhasil memuat ${prestasiDataGlobal.length} data prestasi`, 'success');
            return prestasiDataGlobal;

        } catch (error) {
            console.error('Error loading prestasi:', error);
            showToast('Gagal memuat data prestasi: ' + error.message, 'error');
            prestasiDataGlobal = [];
            renderPrestasiTable();
            return [];
        } finally {
            isLoadingPrestasi = false;
        }
    }

    function renderPrestasiTable() {
        const search = (document.getElementById('searchFilter')?.value || '').toLowerCase();
        const jurusan = document.getElementById('jurusanFilterPrestasi')?.value || '';
        const kategori = document.getElementById('kategoriFilter')?.value || '';
        const tingkat = document.getElementById('tingkatFilter')?.value || '';
        const tahun = document.getElementById('tahunFilter')?.value || '';

        const filtered = prestasiDataGlobal.filter(item => {
            const matchSearch = !search ||
                (item.nama || '').toLowerCase().includes(search) ||
                (item.nim || '').toLowerCase().includes(search) ||
                (item.nama_kompetisi || '').toLowerCase().includes(search);

            const matchJurusan = !jurusan || item.jurusan === jurusan;
            const matchKategori = !kategori || item.kategori === kategori;
            const matchTingkat = !tingkat || item.tingkat === tingkat;
            const matchTahun = !tahun || item.tahun === tahun;

            return matchSearch && matchJurusan && matchKategori && matchTingkat && matchTahun;
        });

        if (currentPage > Math.ceil(filtered.length / rowsPerPage)) currentPage = 1;
        const totalPages = Math.ceil(filtered.length / rowsPerPage);
        const startIndex = (currentPage - 1) * rowsPerPage;
        const paginatedData = filtered.slice(startIndex, startIndex + rowsPerPage);

        const tbody = document.getElementById('prestasiTableBody');
        const noData = document.getElementById('noData');
        const table = document.getElementById('tablePrestasi');

        if (!tbody) return;

        if (paginatedData.length === 0) {
            tbody.innerHTML = '';
            if (noData) noData.classList.remove('hidden');
            if (table) table.classList.add('hidden');
        } else {
            if (noData) noData.classList.add('hidden');
            if (table) table.classList.remove('hidden');

            tbody.innerHTML = paginatedData.map(item => {
                let statusBadge = '';
                if (item.status === 'disetujui') {
                    statusBadge =
                        '<span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold border border-emerald-100 flex items-center gap-1.5 w-fit"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Disetujui</span>';
                } else if (item.status === 'ditolak') {
                    statusBadge =
                        '<span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg text-[10px] font-bold border border-rose-100 flex items-center gap-1.5 w-fit"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Ditolak</span>';
                } else {
                    statusBadge =
                        '<span class="px-2.5 py-1 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-bold border border-amber-100 flex items-center gap-1.5 w-fit"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Pending</span>';
                }

                return `
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-4">
                            <div class="font-bold text-slate-800 text-sm">${escapeHtml(item.nama)}</div>
                            <div class="text-xs font-mono text-slate-400 mt-0.5">${escapeHtml(item.nim)}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="font-semibold text-slate-700 text-xs leading-relaxed">${escapeHtml(item.nama_kompetisi)}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                                <i class="fas fa-trophy ${getPrestasiColor(item.capaian)} text-[10px]"></i> ${escapeHtml(item.capaian)}
                                <span class="text-slate-300">|</span> Oleh: ${escapeHtml(item.penyelenggara)}
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex flex-col gap-1 items-center">
                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded border border-indigo-100">${escapeHtml(item.kategori)}</span>
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-medium rounded">${escapeHtml(item.tingkat)}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-xs text-slate-700 font-medium"><i class="fas fa-calendar-alt text-slate-400 mr-1"></i>${escapeHtml(item.tahun)}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5 truncate" title="${escapeHtml(item.lokasi || '-')}">
                                <i class="fas fa-map-marker-alt text-slate-400 mr-1"></i>${escapeHtml(item.lokasi || '-')}
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="deletePrestasi(${item.id})" class="w-8 h-8 shrink-0 aspect-square inline-flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-rose-500 hover:text-white transition-all" title="Hapus Data">
                                    <i class="fas fa-trash text-[10px]"></i>
                                </button>
                                <button onclick="viewPrestasiDetail(${item.id})" class="w-8 h-8 shrink-0 aspect-square inline-flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-indigo-600 hover:text-white transition-all" title="Lihat Detail">
                                    <i class="fas fa-eye text-[10px]"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // PERBAIKAN: Mengubah target ID hitungan data ke 'visibleCountPrestasi'
        const visibleCount = document.getElementById('visibleCountPrestasi');
        if (visibleCount) visibleCount.innerText = filtered.length;

        updatePaginationUI(totalPages);

        // Sync card view jika mode card aktif
        if (prestasiViewMode === 'card') renderPrestasiCards();
    }

    function updatePaginationUI(totalPages) {
        const paginationContainer = document.getElementById('prestasiPagination');
        if (!paginationContainer) return;

        if (totalPages <= 1) {
            paginationContainer.innerHTML =
                `<button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed" disabled><i class="fas fa-chevron-left text-[10px]"></i></button><button class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-900 text-white shadow-sm font-bold text-[10px]">1</button><button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed" disabled><i class="fas fa-chevron-right text-[10px]"></i></button>`;
            return;
        }

        let html = '';
        html +=
            `<button onclick="goToPage(${currentPage - 1})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 ${currentPage === 1 ? 'text-slate-300 cursor-not-allowed' : 'text-slate-600 hover:bg-slate-100'} transition-all" ${currentPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left text-[10px]"></i></button>`;

        for (let i = 1; i <= totalPages; i++) {
            if (i === currentPage) {
                html +=
                    `<button class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-900 text-white shadow-sm font-bold text-[10px]">${i}</button>`;
            } else {
                html +=
                    `<button onclick="goToPage(${i})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 font-bold text-[10px] hover:bg-slate-100 transition-all">${i}</button>`;
            }
        }

        html +=
            `<button onclick="goToPage(${currentPage + 1})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 ${currentPage === totalPages ? 'text-slate-300 cursor-not-allowed' : 'text-slate-600 hover:bg-slate-100'} transition-all" ${currentPage === totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right text-[10px]"></i></button>`;

        paginationContainer.innerHTML = html;
    }

    function goToPage(page) {
        const search = (document.getElementById('searchFilter')?.value || '').toLowerCase();
        const jurusan = document.getElementById('jurusanFilterPrestasi')?.value || '';
        const kategori = document.getElementById('kategoriFilter')?.value || '';
        const tingkat = document.getElementById('tingkatFilter')?.value || '';
        const tahun = document.getElementById('tahunFilter')?.value || '';

        const filtered = prestasiDataGlobal.filter(p => {
            const matchSearch = !search || (p.nama || '').toLowerCase().includes(search) || (p.nim || '')
                .toLowerCase().includes(search) || (p.lomba || '').toLowerCase().includes(search);
            const matchJurusan = !jurusan || p.jurusan === jurusan;
            const matchKategori = !kategori || p.kategori === kategori;
            const matchTingkat = !tingkat || p.tingkat === tingkat;
            const matchTahun = !tahun || p.tahun === tahun;
            return matchSearch && matchJurusan && matchKategori && matchTingkat && matchTahun;
        });

        const totalPages = Math.ceil(filtered.length / rowsPerPage);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderPrestasiTable();
    }

    async function deletePrestasi(id) {
        showConfirm('Hapus Data', 'Apakah Anda yakin ingin menghapus data prestasi ini?', 'red', async () => {
            try {
                const response = await fetch(`/admin/prestasi/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            ?.getAttribute('content') || ''
                    }
                });
                const result = await response.json();
                if (result.success) {
                    showToast(result.message, 'success');
                    cancelConfirm();
                    await loadPrestasiFromDatabase();
                } else {
                    showToast(result.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Terjadi kesalahan', 'error');
            }
        });
    }

    async function editPrestasi(id) {
        try {
            const response = await fetch(`/admin/prestasi/${id}/detail`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });
            if (!response.ok) throw new Error('Gagal memuat data');
            const data = await response.json();

            document.getElementById('editPrestasiId').value = data.id;
            document.getElementById('editNamaKompetisi').value = data.nama_kompetisi || '';
            document.getElementById('editPenyelenggara').value = data.penyelenggara || '';
            document.getElementById('editTanggal').value = data.tanggal_pelaksanaan || '';
            document.getElementById('editTempat').value = data.tempat || '';
            document.getElementById('editLinkPendukung').value = data.link_pendukung || '';
            document.getElementById('editDosenPembimbing').value = data.dosen_pembimbing || '';
            document.getElementById('editDeskripsi').value = data.deskripsi || '';
            document.getElementById('editKategoriId').value = data.kategori_id || '';
            document.getElementById('editTingkatId').value = data.tingkat_id || '';
            document.getElementById('editCapaianId').value = data.capaian_id || '';

            openModal('modalEditPrestasi');
        } catch (error) {
            console.error('Error:', error);
            showToast('Gagal memuat data untuk diedit', 'error');
        }
    }

    async function submitEditPrestasi() {
        const id = document.getElementById('editPrestasiId').value;
        const payload = {
            nama_kompetisi: document.getElementById('editNamaKompetisi').value,
            penyelenggara: document.getElementById('editPenyelenggara').value,
            tanggal_pelaksanaan: document.getElementById('editTanggal').value,
            tempat: document.getElementById('editTempat').value,
            link_pendukung: document.getElementById('editLinkPendukung').value,
            dosen_pembimbing: document.getElementById('editDosenPembimbing').value,
            deskripsi: document.getElementById('editDeskripsi').value,
            kategori_id: document.getElementById('editKategoriId').value,
            tingkat_id: document.getElementById('editTingkatId').value,
            capaian_id: document.getElementById('editCapaianId').value,
        };

        try {
            const response = await fetch(`/admin/prestasi/${id}`, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (result.success) {
                showToast(result.message, 'success');
                closeModal('modalEditPrestasi');
                await loadPrestasiFromDatabase();
            } else {
                showToast(result.message || 'Gagal menyimpan perubahan', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat menyimpan', 'error');
        }
    }

    function openPrestasiModal() {
        showToast('Fitur tambah data sedang dalam pengembangan', 'info');
    }

    // ===================== VIEW MODE TOGGLE =====================
    function setPrestasiView(mode) {
        prestasiViewMode = mode;

        const btnTable = document.getElementById('btnViewTable');
        const btnCard = document.getElementById('btnViewCard');

        // Style active button
        if (mode === 'table') {
            btnTable.className =
                'px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-white text-slate-700 shadow-sm';
            btnCard.className =
                'px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-400 hover:text-slate-600';
        } else {
            btnCard.className =
                'px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-white text-slate-700 shadow-sm';
            btnTable.className =
                'px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-400 hover:text-slate-600';
        }

        // Toggle visibility containers
        const tableWrap = document.querySelector(
            '#dataprestasiTab .bg-white.rounded-2xl.border.border-slate-200.shadow-sm.overflow-hidden');
        const cardGrid = document.getElementById('prestasiCardGrid');
        const cardPagination = document.getElementById('prestasiCardPagination');

        if (mode === 'table') {
            if (tableWrap) tableWrap.classList.remove('hidden');
            if (cardGrid) cardGrid.classList.add('hidden');
            if (cardPagination) cardPagination.classList.add('hidden');
        } else {
            if (tableWrap) tableWrap.classList.add('hidden');
            if (cardGrid) cardGrid.classList.remove('hidden');
            if (cardPagination) cardPagination.classList.remove('hidden');
            renderPrestasiCards();
        }
    }

    function renderPrestasiCards() {
        const search = (document.getElementById('searchFilter')?.value || '').toLowerCase();
        const jurusan = document.getElementById('jurusanFilterPrestasi')?.value || '';
        const kategori = document.getElementById('kategoriFilter')?.value || '';
        const tingkat = document.getElementById('tingkatFilter')?.value || '';
        const tahun = document.getElementById('tahunFilter')?.value || '';

        const filtered = prestasiDataGlobal.filter(item => {
            const matchSearch = !search ||
                (item.nama || '').toLowerCase().includes(search) ||
                (item.nim || '').toLowerCase().includes(search) ||
                (item.nama_kompetisi || '').toLowerCase().includes(search);
            const matchJurusan = !jurusan || item.jurusan === jurusan;
            const matchKategori = !kategori || item.kategori === kategori;
            const matchTingkat = !tingkat || item.tingkat === tingkat;
            const matchTahun = !tahun || item.tahun === tahun;
            return matchSearch && matchJurusan && matchKategori && matchTingkat && matchTahun;
        });

        const cardGrid = document.getElementById('prestasiCardGrid');
        const cardNoData = document.getElementById('prestasiCardNoData');
        const visibleCountCard = document.getElementById('visibleCountCard');

        if (!cardGrid) return;

        if (filtered.length === 0) {
            cardGrid.innerHTML = '';
            if (cardNoData) cardNoData.classList.remove('hidden');
        } else {
            if (cardNoData) cardNoData.classList.add('hidden');

            const gradients = [
                'from-indigo-500 to-cyan-500',
                'from-violet-500 to-purple-600',
                'from-emerald-500 to-teal-500',
                'from-amber-500 to-orange-500',
                'from-rose-500 to-pink-500',
                'from-blue-500 to-indigo-500',
            ];

            cardGrid.innerHTML = filtered.map((item, idx) => {
                const grad = gradients[idx % gradients.length];
                const inisial = item.nama ?
                    item.nama.trim().split(/\s+/).slice(0, 2).map(n => n[0]).join('').toUpperCase() :
                    '??';

                let statusHtml = '';
                if (item.status === 'disetujui') {
                    statusHtml =
                        `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full text-[10px] font-black"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Disetujui</span>`;
                } else if (item.status === 'ditolak') {
                    statusHtml =
                        `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-rose-50 text-rose-600 border border-rose-100 rounded-full text-[10px] font-black"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Ditolak</span>`;
                } else {
                    statusHtml =
                        `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-600 border border-amber-100 rounded-full text-[10px] font-black"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Pending</span>`;
                }

                // File icon row (preview thumbnails)
                let filesHtml = '';
                if (item.buktis && item.buktis.length > 0) {
                    filesHtml = item.buktis.slice(0, 3).map(b => {
                        const ext = (b.file_path || '').split('.').pop().toLowerCase();
                        if (ext === 'pdf') {
                            return `<button onclick="event.stopPropagation();openPDF('${escapeHtml(b.file_path)}','Bukti Prestasi')" title="Buka PDF" class="flex items-center gap-1.5 px-2.5 py-1.5 bg-rose-50 border border-rose-100 text-rose-600 rounded-lg text-[10px] font-bold hover:bg-rose-100 transition-all">
                                        <i class="fas fa-file-pdf text-xs"></i> PDF
                                    </button>`;
                        } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                            return `<button onclick="event.stopPropagation();previewImg('${escapeHtml(b.file_path)}','Bukti Prestasi')" title="Lihat Gambar" class="flex items-center gap-1.5 px-2.5 py-1.5 bg-blue-50 border border-blue-100 text-blue-600 rounded-lg text-[10px] font-bold hover:bg-blue-100 transition-all">
                                        <i class="fas fa-image text-xs"></i> Foto
                                    </button>`;
                        } else {
                            return `<a href="${escapeHtml(b.file_path)}" target="_blank" onclick="event.stopPropagation()" class="flex items-center gap-1.5 px-2.5 py-1.5 bg-slate-50 border border-slate-200 text-slate-600 rounded-lg text-[10px] font-bold hover:bg-slate-100 transition-all">
                                        <i class="fas fa-file text-xs"></i> File
                                    </a>`;
                        }
                    }).join('');
                    if (item.buktis.length > 3) {
                        filesHtml +=
                            `<span class="flex items-center px-2 py-1.5 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-bold">+${item.buktis.length - 3}</span>`;
                    }
                } else {
                    filesHtml = `<span class="text-[10px] text-slate-400 italic">Belum ada berkas</span>`;
                }

                return `
                    <div onclick="viewPrestasiDetail(${item.id})"
                        class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer overflow-hidden group">

                        {{-- Card header gradient --}}
                        <div class="bg-gradient-to-r ${grad} px-5 pt-5 pb-8 relative">
                            <div class="flex items-start justify-between">
                                <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center">
                                    <i class="fas fa-trophy text-base"></i>
                                </div>
                                <div class="flex gap-1">
                                    ${statusHtml}
                                </div>
                            </div>
                            <p class="text-white font-black text-sm mt-3 leading-snug line-clamp-2">${escapeHtml(item.nama_kompetisi)}</p>
                            <p class="text-white/70 text-[11px] mt-0.5 truncate">${escapeHtml(item.penyelenggara || '-')}</p>
                        </div>

                        {{-- Mahasiswa chip --}}
                        <div class="mx-4 -mt-5 bg-white rounded-xl shadow border border-slate-100 px-3 py-2 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br ${grad} text-white text-xs font-black flex items-center justify-center shrink-0">${inisial}</div>
                            <div class="min-w-0">
                                <p class="text-xs font-black text-slate-800 truncate">${escapeHtml(item.nama)}</p>
                                <p class="text-[10px] font-mono text-slate-400">${escapeHtml(item.nim)}</p>
                            </div>
                        </div>

                        {{-- Meta info --}}
                        <div class="px-4 pt-3 pb-1 flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded border border-indigo-100">${escapeHtml(item.kategori || '-')}</span>
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-medium rounded">${escapeHtml(item.tingkat || '-')}</span>
                            <span class="px-2 py-0.5 bg-slate-50 text-slate-500 text-[10px] font-medium rounded flex items-center gap-1"><i class="fas fa-calendar-alt text-[9px]"></i>${escapeHtml(item.tahun || '-')}</span>
                        </div>

                        {{-- Capaian row --}}
                        <div class="px-4 pb-3 flex items-center gap-1.5">
                            <i class="fas fa-medal ${getPrestasiColor(item.capaian)} text-xs"></i>
                            <span class="text-xs font-bold text-slate-600">${escapeHtml(item.capaian || '-')}</span>
                        </div>

                        {{-- File bukti --}}
                        <div class="px-4 pb-4 border-t border-slate-100 pt-3">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Berkas</p>
                            <div class="flex flex-wrap gap-1.5">${filesHtml}</div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        if (visibleCountCard) visibleCountCard.innerText = filtered.length;
    }

    // ===================== DETAIL MODAL PRESTASI (NAMECARD) =====================
    async function viewPrestasiDetail(id) {
        const local = prestasiDataGlobal.find(p => p.id === id);

        // Data lokal sudah lengkap termasuk buktis — langsung render
        if (local) {
            _renderPrestasiDetailModal(local);
            return; // <-- STOP, tidak perlu fetch server lagi
        }

        // Fallback: fetch dari server hanya jika data lokal tidak ada
        try {
            const response = await fetch(`/admin/prestasi/${id}/detail`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });
            if (response.ok) {
                const data = await response.json();
                _renderPrestasiDetailModal(data);
            }
        } catch (e) {
            console.error('Fetch error:', e);
        }
    }

    function _renderPrestasiDetailModal(data) {
        const capaianColors = {
            'Juara 1': 'from-amber-400 to-yellow-400',
            'Juara 2': 'from-slate-400 to-slate-500',
            'Juara 3': 'from-amber-600 to-orange-500',
            'Finalis': 'from-emerald-500 to-teal-400',
            'Harapan 1': 'from-blue-500 to-cyan-400',
            'Harapan 2': 'from-blue-400 to-sky-400',
            'Best Speaker': 'from-purple-500 to-violet-500',
            'Best Paper': 'from-indigo-500 to-blue-500',
            'default': 'from-indigo-500 to-cyan-500',
        };
        const grad = capaianColors[data.capaian] || capaianColors['default'];

        const header = document.getElementById('prestasiDetailHeader');
        if (header) header.className = `relative px-6 pt-6 pb-6 bg-gradient-to-br ${grad}`;

        const set = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.innerText = val || '-';
        };

        set('prestasiDetailNamaKompetisi', data.nama_kompetisi);
        set('prestasiDetailPenyelenggara', data.penyelenggara);
        set('prestasiDetailKategori', data.kategori);
        set('prestasiDetailTingkat', data.tingkat);
        set('prestasiDetailTahun', String(data.tahun || '-'));
        set('prestasiDetailLokasi', data.lokasi || data.tempat || '-');

        // Status badge
        const statusBadge = document.getElementById('prestasiDetailStatusBadge');
        if (statusBadge) {
            const label = {
                disetujui: '✓ Disetujui',
                ditolak: '✕ Ditolak',
                pending: '◷ Pending',
                revisi: '↺ Revisi'
            };
            statusBadge.innerText = label[data.status] || data.status || '-';
        }

        // Capaian badge
        const capaianBadge = document.getElementById('prestasiDetailCapaianBadge');
        if (capaianBadge) capaianBadge.innerText = data.capaian ? data.capaian : '-';

        // Avatar mahasiswa
        const namaVal = data.nama || '-';
        const inisial = namaVal !== '-' ?
            namaVal.trim().split(/\s+/).slice(0, 2).map(n => n[0]).join('').toUpperCase() :
            '??';

        const mhsAvatar = document.getElementById('prestasiDetailMhsAvatar');
        if (mhsAvatar) {
            mhsAvatar.innerText = inisial;
            mhsAvatar.className =
                `w-10 h-10 rounded-xl bg-gradient-to-br ${grad} text-white flex items-center justify-center text-sm font-black shrink-0`;
        }

        set('prestasiDetailMhsNama', namaVal);
        set('prestasiDetailMhsNim', data.nim || '-');
        set('prestasiDetailMhsJurusan', data.jurusan || '-');

        // Dosen pembimbing
        const dosenWrap = document.getElementById('prestasiDetailDosenWrap');
        const dosenEl = document.getElementById('prestasiDetailDosen');
        if (data.dosen_pembimbing) {
            if (dosenWrap) dosenWrap.classList.remove('hidden');
            if (dosenEl) dosenEl.innerText = data.dosen_pembimbing;
        } else {
            if (dosenWrap) dosenWrap.classList.add('hidden');
        }

        // Berkas pendukung
        const buktiList = document.getElementById('prestasiDetailBuktiList');
        if (buktiList) {
            const buktis = data.buktis || data.files || [];
            if (buktis.length === 0) {
                buktiList.innerHTML = '<p class="text-slate-400 text-xs italic">Tidak ada berkas</p>';
            } else {
                buktiList.innerHTML = buktis.map(b => {
                    const filePath = b.file_path || b.path || '';
                    const ext = filePath.split('.').pop().toLowerCase();
                    const url = filePath;
                    const rawName = b.nama_file || filePath.split('/').pop() || 'File';
                    // Potong nama hash panjang jadi lebih readable
                    const dispName = rawName.length > 22 ? rawName.substring(0, 20) + '…' : rawName;

                    if (ext === 'pdf') {
                        return `<button onclick="openPDF('${url}','${rawName}')"
                        class="flex items-center gap-2 px-3 py-2 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-100 transition-all">
                        <i class="fas fa-file-pdf"></i>
                        <span class="max-w-[120px] truncate">${dispName}</span>
                        <i class="fas fa-eye text-[10px] opacity-50 ml-1"></i>
                    </button>`;
                    } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                        return `<button onclick="previewImg('${url}','${rawName}')"
                        class="flex items-center gap-2 px-3 py-2 bg-blue-50 border border-blue-200 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition-all w-full">
                        <span class="w-6 h-6 rounded-lg overflow-hidden shrink-0 bg-blue-100 flex items-center justify-center">
                            <img src="${url}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<i class=\\'fas fa-image text-blue-500 text-[10px]\\'></i>'">
                        </span>
                        <span class="truncate flex-1 text-left">${dispName}</span>
                        <i class="fas fa-eye text-[10px] opacity-50 shrink-0"></i>
                    </button>`;
                    } else {
                        return `<a href="${url}" target="_blank"
                        class="flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-100 transition-all">
                        <i class="fas fa-file"></i>
                        <span class="max-w-[120px] truncate">${dispName}</span>
                        <i class="fas fa-external-link-alt text-[10px] opacity-50 ml-1"></i>
                    </a>`;
                    }
                }).join('');
            }
        }

        // Tampilkan modal
        const modal = document.getElementById('prestasiDetailModal');
        const card = document.getElementById('prestasiDetailCard');
        if (modal && card) {
            modal.classList.remove('hidden');
            setTimeout(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 20);
        }
    }

    function closePrestasiDetailModal() {
        const modal = document.getElementById('prestasiDetailModal');
        const card = document.getElementById('prestasiDetailCard');
        if (modal && card) {
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }
    }

    function resetFilters() {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const jurusanFilterPrestasi = document.getElementById('jurusanFilterPrestasi');
        const kategoriFilter = document.getElementById('kategoriFilter');
        const tingkatFilter = document.getElementById('tingkatFilter');
        const tahunFilter = document.getElementById('tahunFilter');

        if (searchInput) searchInput.value = '';
        if (statusFilter) statusFilter.value = '';
        if (jurusanFilterPrestasi) jurusanFilterPrestasi.value = '';
        if (kategoriFilter) kategoriFilter.value = '';
        if (tingkatFilter) tingkatFilter.value = '';
        if (tahunFilter) tahunFilter.value = '';

        currentPage = 1;
        if (typeof renderPrestasiTable === 'function') {
            renderPrestasiTable();
        }

        const mhsSearchInput = document.getElementById('mhsSearchInput');
        const mhsJurusanFilter = document.getElementById('mhsJurusanFilter');
        const mhsAngkatanFilter = document.getElementById('mhsAngkatanFilter');
        const mhsStatusFilter = document.getElementById('mhsStatusFilter');

        if (mhsSearchInput) mhsSearchInput.value = '';
        if (mhsJurusanFilter) mhsJurusanFilter.value = '';
        if (mhsAngkatanFilter) mhsAngkatanFilter.value = '';
        if (mhsStatusFilter) mhsStatusFilter.value = ''

        currentMhsPage = 1;

        if (typeof renderMahasiswaTable === 'function') {
            renderMahasiswaTable();
        }

        if (typeof showToast === 'function') {
            showToast('Semua filter berhasil dibersihkan', 'success');
        }
    }

    function exportPrestasiExcel() {
        const search = document.getElementById('searchFilter')?.value || '';
        const jurusan = document.getElementById('jurusanFilterPrestasi')?.value || '';
        const kategori = document.getElementById('kategoriFilter')?.value || '';
        const tingkat = document.getElementById('tingkatFilter')?.value || '';
        const tahun = document.getElementById('tahunFilter')?.value || '';

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (jurusan) params.append('jurusan', jurusan);
        if (kategori) params.append('kategori', kategori);
        if (tingkat) params.append('tingkat', tingkat);
        if (tahun) params.append('tahun', tahun);

        const url = `/admin/prestasi/export-excel?${params.toString()}`;
        showToast('Mengekspor data yang difilter...', 'info');
        window.location.href = url;
    }

    function exportMahasiswaExcel() {
        const search = document.getElementById('mhsSearchInput')?.value || '';
        const jurusan = document.getElementById('mhsJurusanFilter')?.value || '';

        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (jurusan) params.append('jurusan', jurusan);

        const url = `/admin/mahasiswa/export-excel?${params.toString()}`;
        showToast('Mengekspor data yang difilter...', 'info');
        window.location.href = url;
    }

    // ===================== CETAK SURAT KETERANGAN PRESTASI =====================

    /**
     * Membuka Modal Cetak Surat dan Memuat Data Pendukung secara Asynchronous
     * @param {number} mahasiswaId - ID Mahasiswa yang dipilih dari tabel
     */
    async function openCetakSuratModal(mahasiswaId, nama, nim) {
        document.getElementById('suratMhsId').value = mahasiswaId;
        document.getElementById('suratMhsNama').value = nama;
        document.getElementById('suratMhsNim').value = nim;
        document.getElementById('suratKeperluan').value = '';

        document.getElementById('modalCetakSuratPrestasi').classList.remove('hidden');

        // Generate nomor surat — pakai prefix /admin/
        try {
            const res = await fetch('/admin/surat/generate-nomor');
            const data = await res.json();
            document.getElementById('suratNomorResmi').value = data.nomor_surat;
            document.getElementById('suratNomorUrut').value = data.nomor_urut;
            document.getElementById('suratKodeDokumen').value = data.kode_dokumen;
        } catch (e) {
            console.error('Gagal generate nomor:', e);
        }

        // Load prestasi mahasiswa — pakai prefix /admin/
        const select = document.getElementById('suratPilihPrestasi');
        select.innerHTML = '<option value="">-- Memuat prestasi... --</option>';
        try {
            const res = await fetch(`/admin/surat/mahasiswa/${mahasiswaId}/prestasi`);
            const prestasi = await res.json();

            if (prestasi.length === 0) {
                select.innerHTML = '<option value="">-- Tidak ada prestasi terverifikasi --</option>';
            } else {
                select.innerHTML = '<option value="">-- Pilih Prestasi --</option>';
                prestasi.forEach(p => {
                    const tgl = p.tanggal_pelaksanaan
                        ? new Date(p.tanggal_pelaksanaan).getFullYear()
                        : '';
                    const label = `${p.nama_kompetisi} — ${p.capaian} ${p.tingkat}${tgl ? ' ('+tgl+')' : ''}`;
                    select.innerHTML += `<option value="${p.id}">${label}</option>`;
                });
            }
        } catch (e) {
            select.innerHTML = '<option value="">-- Gagal memuat prestasi --</option>';
            console.error('Gagal load prestasi:', e);
        }
    }

    function closeCetakSuratModal() {
        document.getElementById('modalCetakSuratPrestasi').classList.add('hidden');
    }

    async function submitCetakSurat() {
        const mahasiswaId = document.getElementById('suratMhsId').value;
        const prestasiId = document.getElementById('suratPilihPrestasi').value;
        const nomorSurat   = document.getElementById('suratNomorResmi').value;
        const nomorUrut   = document.getElementById('suratNomorUrut').value;
        const kodeDokumen = document.getElementById('suratKodeDokumen').value;
        const keperluan = document.getElementById('suratKeperluan').value;

        if (!prestasiId) return alert('Pilih prestasi terlebih dahulu!');
        if (!keperluan) return alert('Isi keperluan penerbitan surat!');

        const btn = document.getElementById('btnSubmitSurat');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        try {
            const res = await fetch('/admin/surat/simpan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    mahasiswa_id: mahasiswaId,
                    prestasi_id:  prestasiId,
                    nomor_surat:  nomorSurat,
                    kode_dokumen: kodeDokumen,
                    nomor_urut:   nomorUrut,
                    keperluan:    keperluan,
                })
            });

            const data = await res.json();
            if (data.success) {
                closeCetakSuratModal();
                window.open(`/admin/surat/cetak-pdf/${data.surat_id}`, '_blank');
            } else {
                alert('Gagal: ' + (data.message ?? 'Unknown error'));
            }
        } catch (e) {
            alert('Error: ' + e.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-print"></i> Simpan & Cetak Surat';
        }
    }

    // ===================== DATA MAHASISWA =====================
    async function loadMahasiswaFromDatabase() {
        if (isLoadingMahasiswa) return;
        isLoadingMahasiswa = true;

        try {
            showToast('Memuat data mahasiswa...', 'info');
            const response = await fetch('/admin/mahasiswa-data', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data');

            const data = await response.json();
            mahasiswaDataGlobal = data;
            currentMhsPage = 1;
            renderMahasiswaTable();
            showToast(`Berhasil memuat ${data.length} data mahasiswa`, 'success');
            return data;
        } catch (error) {
            console.error('Error loading mahasiswa:', error);
            showToast('Gagal memuat data mahasiswa', 'error');
            mahasiswaDataGlobal = [];
            renderMahasiswaTable();
            return [];
        } finally {
            isLoadingMahasiswa = false;
        }
    }

    function renderMahasiswaTable() {
        const search = (document.getElementById('mhsSearchInput')?.value || '').toLowerCase();
        const jurusan = document.getElementById('mhsJurusanFilter')?.value || '';

        // Filter data mahasiswa
        const filtered = mahasiswaDataGlobal.filter(m => {
            const matchSearch = !search ||
                (m.nim || '').toLowerCase().includes(search) ||
                (m.nama || '').toLowerCase().includes(search) ||
                (m.prodi || '').toLowerCase().includes(search) ||
                (m.email || '').toLowerCase().includes(search) ||
                (m.no_hp || '').toLowerCase().includes(search) ||
                (m.alamat || '').toLowerCase().includes(search);
            const matchJurusan = !jurusan || m.jurusan === jurusan;
            return matchSearch && matchJurusan;
        });

        if (currentMhsPage > Math.ceil(filtered.length / mhsRowsPerPage)) currentMhsPage = 1;
        const totalPages = Math.ceil(filtered.length / mhsRowsPerPage);
        const startIndex = (currentMhsPage - 1) * mhsRowsPerPage;
        const paginatedData = filtered.slice(startIndex, startIndex + mhsRowsPerPage);

        const tbody = document.getElementById('mhsTableBody');
        const noData = document.getElementById('mhsNoData');
        const table = document.querySelector('#datamahasiswaTab table');

        if (!tbody) return;

        if (paginatedData.length === 0) {
            tbody.innerHTML = '';
            if (noData) noData.classList.remove('hidden');
            if (table) table.classList.add('hidden');
        } else {
            if (noData) noData.classList.add('hidden');
            if (table) table.classList.remove('hidden');

            // Render baris data mahasiswa (Tanpa tombol edit)
            tbody.innerHTML = paginatedData.map(m => `
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded">
                            ${escapeHtml(m.nim)}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800 text-sm">${escapeHtml(m.nama)}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs text-slate-700">${escapeHtml(m.prodi || m.program_studi || '-')}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs text-slate-600">${escapeHtml(m.jurusan)}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center text-xs font-medium text-slate-700">
                                <i class="fas fa-phone text-[10px] text-slate-400 w-4 shrink-0"></i>
                                <span>${escapeHtml(m.no_hp || m.nomor_hp || '-')}</span>
                            </div>
                            <div class="flex items-center text-[11px] text-slate-400">
                                <i class="fas fa-envelope text-[10px] text-slate-400 w-4 shrink-0"></i>
                                <span class="truncate" title="${escapeHtml(m.email || '-')}">${escapeHtml(m.email || '-')}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs text-slate-600 max-w-[200px] truncate" title="${escapeHtml(m.alamat || '-')}">
                            ${escapeHtml(m.alamat || '-')}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="deleteMahasiswa(${m.id})" class="w-8 h-8 shrink-0 aspect-square inline-flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-rose-500 hover:text-white transition-all" title="Hapus Mahasiswa">
                                <i class="fas fa-trash text-[10px]"></i>
                            </button>
                            <button onclick="viewMahasiswaDetail(${m.id})" class="w-8 h-8 shrink-0 aspect-square inline-flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-indigo-600 hover:text-white transition-all" title="Lihat Detail">
                                <i class="fas fa-eye text-[10px]"></i>
                            </button>
                            <button onclick="openCetakSuratModal(${m.id}, '${(m.nama||'').replace(/'/g, String.fromCharCode(39))}', '${m.nim||''}')" class="w-8 h-8 shrink-0 aspect-square inline-flex items-center justify-center rounded-lg bg-slate-100 text-slate-500 hover:bg-emerald-600 hover:text-white transition-all" title="Cetak Surat Keterangan">
                                <i class="fas fa-print text-[10px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        const visibleCount = document.getElementById('visibleCount');
        if (visibleCount) visibleCount.innerText = filtered.length;

        updateMhsPaginationUI(totalPages);
    }

    function updateMhsPaginationUI(totalPages) {
        const paginationContainer = document.getElementById('mahasiswaPagination');
        if (!paginationContainer) return;

        if (totalPages <= 1) {
            paginationContainer.innerHTML =
                `<button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed" disabled><i class="fas fa-chevron-left text-[10px]"></i></button><button class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-900 text-white shadow-sm font-bold text-[10px]">1</button><button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 cursor-not-allowed" disabled><i class="fas fa-chevron-right text-[10px]"></i></button>`;
            return;
        }

        let html = '';
        html +=
            `<button onclick="goToMhsPage(${currentMhsPage - 1})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 ${currentMhsPage === 1 ? 'text-slate-300 cursor-not-allowed' : 'text-slate-600 hover:bg-slate-100'} transition-all" ${currentMhsPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left text-[10px]"></i></button>`;

        for (let i = 1; i <= totalPages; i++) {
            if (i === currentMhsPage) {
                html +=
                    `<button class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-900 text-white shadow-sm font-bold text-[10px]">${i}</button>`;
            } else {
                html +=
                    `<button onclick="goToMhsPage(${i})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 font-bold text-[10px] hover:bg-slate-100 transition-all">${i}</button>`;
            }
        }

        html +=
            `<button onclick="goToMhsPage(${currentMhsPage + 1})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 ${currentMhsPage === totalPages ? 'text-slate-300 cursor-not-allowed' : 'text-slate-600 hover:bg-slate-100'} transition-all" ${currentMhsPage === totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right text-[10px]"></i></button>`;

        paginationContainer.innerHTML = html;
    }

    // 1. FUNGSI UNTUK MEMBUKA POPUP NAMECARD MAHASISWA
    function viewMahasiswaDetail(id) {
        // Cari data mahasiswa berdasarkan ID dari data global
        const m = mahasiswaDataGlobal.find(item => item.id === id);

        if (!m) {
            if (typeof showToast === 'function') showToast('Data mahasiswa tidak ditemukan', 'error');
            return;
        }

        // =========================================================================
        // PERBAIKAN TOTAL LOGIKA INISIAL: Wajib menggunakan n untuk mengambil huruf pertama
        // =========================================================================
        const inisial = m.nama ?
            m.nama.trim().split(/\s+/).slice(0, 2).map(n => n[0]).join('').toUpperCase() :
            '??';

        // Suntikkan data mahasiswa ke dalam element template popup namecard
        document.getElementById('mhsDetailAvatar').innerText = inisial;
        document.getElementById('mhsDetailNama').innerText = m.nama || '-';
        document.getElementById('mhsDetailNim').innerText = m.nim || '-';
        document.getElementById('mhsDetailJurusan').innerText = m.jurusan || '-';
        document.getElementById('mhsDetailProdi').innerText = m.prodi || m.program_studi || '-';
        document.getElementById('mhsDetailNoHp').innerText = m.no_hp || m.nomor_hp || '-';
        document.getElementById('mhsDetailEmail').innerText = m.email || '-';
        document.getElementById('mhsDetailAlamat').innerText = m.alamat || '-';

        // Tampilkan Modal Utama (Menghapus class hidden)
        const modal = document.getElementById('mhsDetailModal');
        const card = document.getElementById('mhsDetailCard');

        if (modal && card) {
            modal.classList.remove('hidden');

            // Berikan jeda microsecond agar efek transisi CSS terasa halus
            setTimeout(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 20);
        }
    }

    // 2. FUNGSI UNTUK MENUTUP POPUP NAMECARD MAHASISWA
    function closeMhsDetailModal() {
        const modal = document.getElementById('mhsDetailModal');
        const card = document.getElementById('mhsDetailCard');

        if (modal && card) {
            // Pasang kembali class transisi menyusut dan menghilang
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');

            // Tunggu 300ms (sesuai duration-300 di HTML) baru sembunyikan container modal
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    }



    function goToMhsPage(page) {
        const search = (document.getElementById('mhsSearchInput')?.value || '').toLowerCase();
        const jurusan = document.getElementById('mhsJurusanFilter')?.value || '';
        const angkatan = document.getElementById('mhsAngkatanFilter')?.value || '';
        const status = document.getElementById('mhsStatusFilter')?.value || '';

        const filtered = mahasiswaDataGlobal.filter(m => {
            const matchSearch = !search || (m.nim || '').toLowerCase().includes(search) || (m.nama || '')
                .toLowerCase().includes(search);
            const matchJurusan = !jurusan || m.jurusan === jurusan;
            const matchAngkatan = !angkatan || m.angkatan === angkatan;
            const matchStatus = !status || m.status === status;
            return matchSearch && matchJurusan && matchAngkatan && matchStatus;
        });

        const totalPages = Math.ceil(filtered.length / mhsRowsPerPage);
        if (page < 1 || page > totalPages) return;
        currentMhsPage = page;
        renderMahasiswaTable();
    }

    function editMahasiswa(id) {
        showToast('Fitur edit sedang dalam pengembangan', 'info');
    }

    function deleteMahasiswa(id) {
        showConfirm('Hapus Data', 'Apakah Anda yakin ingin menghapus data mahasiswa ini?', 'red', async () => {
            try {
                const response = await fetch(`/admin/mahasiswa/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            ?.getAttribute('content') || ''
                    }
                });
                const result = await response.json();
                if (result.success) {
                    showToast(result.message, 'success');
                    cancelConfirm();
                    await loadMahasiswaFromDatabase();
                } else {
                    showToast(result.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Terjadi kesalahan', 'error');
            }
        });
    }

    function resetMhsFilters() {
        /* Implement if needed */
    }

    // ===================== JURUSAN =====================
    async function renderJurusanTable() {
        try {
            const response = await fetch('/admin/jurusan-data', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data');

            const jurusanData = await response.json();
            const tbody = document.getElementById('jurusanTableBody');
            if (!tbody) return;

            tbody.innerHTML = jurusanData.map((j, idx) => `
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-6 py-4"><span class="font-bold text-primary text-sm">${escapeHtml(j.kode)}</span></td>
                <td class="px-6 py-4"><div class="font-bold text-slate-800">${escapeHtml(j.nama)}</div></td>
                <td class="px-6 py-4"><span class="text-sm text-slate-600">${escapeHtml(j.kajur)}</span></td>
                <td class="px-6 py-4 text-center"><span class="text-sm font-black text-primary">${j.total_prodi || 0}</span></td>
                <td class="px-6 py-4 text-center"><div class="flex items-center justify-center gap-2"><button onclick="editJurusan(${j.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-emerald-600 hover:text-white transition-all"><i class="fas fa-edit text-[10px]"></i></button><button onclick="deleteJurusan(${j.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-500 hover:text-white transition-all"><i class="fas fa-trash text-[10px]"></i></button></div></td>
            </tr>
        `).join('');
        } catch (error) {
            console.error('Error loading jurusan:', error);
            showToast('Gagal memuat data jurusan', 'error');
        }
    }

    function editJurusan(id) {
        showToast('Fitur edit sedang dalam pengembangan', 'info');
    }

    function deleteJurusan(id) {
        showToast('Fitur hapus sedang dalam pengembangan', 'info');
    }

    // ===================== KATEGORI & TINGKAT =====================
    async function renderKategoriList() {
        try {
            const response = await fetch('/admin/kategori-data', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data');

            const kategoriData = await response.json();
            const container = document.getElementById('kategoriList');
            if (!container) return;

            container.innerHTML = kategoriData.map(k => `
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl ${colorPalette[k.color]?.bg || 'bg-blue-50'} ${colorPalette[k.color]?.text || 'text-blue-600'} flex items-center justify-center text-xl">
                        <i class="${k.icon || 'fas fa-tag'}"></i>
                    </div>
                    <div class="flex gap-1">
                        <button onclick="editKategori(${k.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-emerald-600 hover:text-white transition-all"><i class="fas fa-edit text-[10px]"></i></button>
                        <button onclick="deleteKategori(${k.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-500 hover:text-white transition-all"><i class="fas fa-trash text-[10px]"></i></button>
                    </div>
                </div>
                <h3 class="font-black text-slate-800 mb-1">${escapeHtml(k.nama)}</h3>
                <p class="text-[10px] text-slate-400 font-medium">Total Prestasi: ${k.total_prestasi || 0}</p>
            </div>
        `).join('');
        } catch (error) {
            console.error('Error loading kategori:', error);
        }
    }

    async function renderTingkatList() {
        try {
            const response = await fetch('/admin/tingkat-data', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data');

            const tingkatData = await response.json();
            const container = document.getElementById('tingkatList');
            if (!container) return;

            container.innerHTML = tingkatData.map(t => `
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="${t.icon || 'fas fa-trophy'}"></i>
                    </div>
                    <div class="flex gap-1">
                        <button onclick="editTingkat(${t.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-emerald-600 hover:text-white transition-all"><i class="fas fa-edit text-[10px]"></i></button>
                        <button onclick="deleteTingkat(${t.id})" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-rose-500 hover:text-white transition-all"><i class="fas fa-trash text-[10px]"></i></button>
                    </div>
                </div>
                <h3 class="font-black text-slate-800 mb-1">${escapeHtml(t.nama)}</h3>
                <div class="flex justify-between items-center mt-2">
                    <span class="text-[10px] font-bold text-primary">${t.poin || 0} Poin</span>
                    <span class="text-[10px] text-slate-400">${t.total_prestasi || 0} Prestasi</span>
                </div>
            </div>
        `).join('');
        } catch (error) {
            console.error('Error loading tingkat:', error);
        }
    }

    function editKategori(id) {
        showToast('Fitur edit sedang dalam pengembangan', 'info');
    }

    function deleteKategori(id) {
        showToast('Fitur hapus sedang dalam pengembangan', 'info');
    }

    function editTingkat(id) {
        showToast('Fitur edit sedang dalam pengembangan', 'info');
    }

    function deleteTingkat(id) {
        showToast('Fitur hapus sedang dalam pengembangan', 'info');
    }

    // ===================== VERIFIKASI =====================
    let currentPrestasiId = null;
    let currentAction = null;

    async function verifikasiAction(action, id) {
        currentPrestasiId = id;
        currentAction = action;

        if (action === 'disetujui') {
            closeModal('verificationDetailModal');

            showConfirm(
                'Setujui Prestasi',
                'Apakah Anda yakin ingin menyetujui data prestasi mahasiswa ini?',
                'emerald',
                async () => {
                    cancelConfirm();
                    await submitVerification(id, action, '');
                }
            );
        } else {
            const title = action === 'revisi' ? 'Minta Revisi' : 'Tolak Prestasi';
            const modalTitle = document.getElementById('catatanModalTitle');
            if (modalTitle) modalTitle.innerText = title;

            const catatanText = document.getElementById('catatanText');
            if (catatanText) catatanText.value = '';

            openModal('modalCatatan');
        }
    }

    function closeCatatanModal() {
        closeModal('modalCatatan');
    }

    async function executeAction() {
        const catatan = document.getElementById('catatanText')?.value || '';

        if (!catatan) {
            showToast('Catatan harus diisi!', 'error');
            return;
        }

        await submitVerification(currentPrestasiId, currentAction, catatan);
        closeCatatanModal();
    }

    async function submitVerification(id, action, catatan) {
        try {
            showToast('Memproses...', 'info');

            const response = await fetch(`/admin/verifikasi/${id}`, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                },
                body: JSON.stringify({
                    status: action,
                    catatan_admin: catatan
                })
            });

            const result = await response.json();

            if (result.success) {
                showToast(result.message, 'success');

                // Cari elemen card pengajuan berdasarkan id untuk dihapus dari view browser
                const card = document.getElementById(`prestasi-${id}`);
                if (card) {
                    card.remove();
                } else {
                    // Cadangan jika pembungkus list verifikasi Anda menggunakan elemen TR tabel
                    const row = document.getElementById(`row-prestasi-${id}`);
                    if (row) row.remove();
                }

                await updateVerifikasiCount();

                const container = document.getElementById('verifikasiContainer');
                if (container && container.children.length === 0) {
                    container.innerHTML = `
                    <div class="text-center py-20 col-span-full">
                        <i class="fas fa-check-circle text-5xl text-emerald-300 mb-4 block"></i>
                        <p class="text-slate-400 text-lg font-medium">Tidak ada pengajuan yang menunggu verifikasi</p>
                        <p class="text-slate-300 text-sm mt-1">Semua prestasi sudah diverifikasi</p>
                    </div>
                `;
                }
            } else {
                showToast(result.message || 'Gagal memproses', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan: ' + error.message, 'error');
        }
    }

    async function updateVerifikasiCount() {
        try {
            const response = await fetch('/admin/verifikasi/count', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (response.ok) {
                const data = await response.json();
                const pendingCount = document.getElementById('pendingCount');
                if (pendingCount) {
                    pendingCount.innerText = data.count || 0;
                }
            }
        } catch (error) {
            console.error('Error updating count:', error);
        }
    }

    async function viewVerificationDetail(id) {
        try {
            showToast('Memuat detail prestasi...', 'info');

            const response = await fetch(`/admin/verifikasi/${id}/detail`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content') || ''
                }
            });

            if (!response.ok) throw new Error('Gagal memuat detail');

            const data = await response.json();

            document.getElementById('detailNama').innerText = data.mahasiswa?.user?.name || data.nama || '-';
            document.getElementById('detailNim').innerText = data.mahasiswa?.nim || data.nim || '-';
            document.getElementById('detailJurusan').innerText = data.mahasiswa?.jurusan || data.jurusan || '-';
            document.getElementById('detailKompetisi').innerText = data.nama_kompetisi || '-';
            document.getElementById('detailPenyelenggara').innerText = data.penyelenggara || '-';
            document.getElementById('detailKategori').innerText = data.kategori?.nama_kategori || data.kategori ||
                '-';
            document.getElementById('detailTingkat').innerText = data.tingkat?.nama_tingkat || data.tingkat || '-';
            document.getElementById('detailCapaian').innerText = data.capaian?.nama_capaian || data.capaian || '-';
            document.getElementById('detailTanggal').innerText = data.tanggal_pelaksanaan || '-';
            document.getElementById('detailLokasi').innerText = data.lokasi || '-';
            document.getElementById('detailDosen').innerText = data.dosen_pembimbing || '-';
            document.getElementById('detailDeskripsi').innerText = data.deskripsi || '-';

            const detailLink = document.getElementById('detailLink');
            if (detailLink) {
                if (data.link_pendukung) {
                    detailLink.innerHTML =
                        `<a href="${data.link_pendukung}" target="_blank" class="text-blue-600 hover:underline">${data.link_pendukung}</a>`;
                } else {
                    detailLink.innerHTML = '-';
                }
            }

            const detailStatus = document.getElementById('detailStatus');
            if (detailStatus) {
                const statusClass = getStatusBadgeClass(data.status);
                detailStatus.innerHTML =
                    `<span class="px-2 py-1 rounded-full text-xs font-bold ${statusClass}">${data.status}</span>`;
            }

            const detailBukti = document.getElementById('detailBukti');
            if (detailBukti && data.buktis && data.buktis.length > 0) {
                detailBukti.innerHTML = data.buktis.map(b => {
                    const ext = b.file_path.split('.').pop().toLowerCase();
                    if (ext === 'pdf') {
                        return `<a href="${b.file_path}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-red-100 text-red-600 rounded-lg text-xs"><i class="fas fa-file-pdf"></i> Lihat PDF</a>`;
                    } else {
                        return `<img src="${b.file_path}" class="w-32 h-32 object-cover rounded-lg cursor-pointer m-1" onclick="previewImg('${b.file_path}', 'Bukti Prestasi')">`;
                    }
                }).join('');
            } else if (detailBukti) {
                detailBukti.innerHTML = '<p class="text-slate-400 text-sm">Tidak ada bukti</p>';
            }

            openModal('verificationDetailModal');
            showToast('Detail berhasil dimuat', 'success');

        } catch (error) {
            console.error('Error:', error);
            showToast('Gagal memuat detail prestasi', 'error');
        }
    }

    function getStatusBadgeClass(status) {
        const map = {
            'pending': 'bg-yellow-100 text-yellow-700',
            'disetujui': 'bg-green-100 text-green-700',
            'ditolak': 'bg-red-100 text-red-700',
            'revisi': 'bg-blue-100 text-blue-700'
        };
        return map[status] || 'bg-gray-100 text-gray-700';
    }

    // ===================== IMAGE & PDF PREVIEW =====================
    function previewImg(url, caption) {
        const modal = document.getElementById('imgPreviewModal');
        const img = document.getElementById('imgPreviewSrc');
        const title = document.getElementById('imgPreviewTitle');
        const fileName = document.getElementById('imgPreviewFileName');
        const downloadBtn = document.getElementById('imgDownloadBtn');

        if (!modal || !img) return;

        const loadingDiv = document.getElementById('imgLoading');
        if (loadingDiv) {
            loadingDiv.style.display = 'flex';
            img.style.display = 'none';
        }

        img.src = url;
        if (title) title.innerText = 'Preview Gambar';
        if (fileName) fileName.innerText = caption || 'Gambar';
        if (downloadBtn) downloadBtn.href = url;

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeImgPreview() {
        const modal = document.getElementById('imgPreviewModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        const img = document.getElementById('imgPreviewSrc');
        if (img) img.src = '';
    }

    // Ganti fungsi openPDF yang lama dengan ini:
    function openPDF(url, title) {
        const modal = document.getElementById('modalPDF');
        const iframe = document.getElementById('pdfViewer');
        const loading = document.getElementById('pdfLoading');
        const pdfTitle = document.getElementById('pdfTitle');
        const pdfFileName = document.getElementById('pdfFileName');
        const downloadBtn = document.getElementById('pdfDownloadBtn');

        if (!modal || !iframe) return;

        // Reset state
        if (loading) loading.style.display = 'flex';
        iframe.style.display = 'none';
        iframe.src = '';

        // Set data
        if (pdfTitle) pdfTitle.innerText = 'Preview PDF';
        if (pdfFileName) pdfFileName.innerText = title || 'Dokumen PDF';
        if (downloadBtn) downloadBtn.href = url;

        // Load iframe
        iframe.src = url;

        // Tampilkan modal
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closePDFModal() {
        const modal = document.getElementById('modalPDF');
        const iframe = document.getElementById('pdfViewer');
        const loading = document.getElementById('pdfLoading');

        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        if (iframe) iframe.src = '';
        if (loading) loading.style.display = 'flex';
    }

    function toggleAccordion(id) {
        const body = document.getElementById(id);
        const chevron = document.getElementById('chevron-' + id);

        if (!body) return;

        const isOpen = body.classList.contains('accordion-open');

        if (isOpen) {
            body.style.maxHeight = body.scrollHeight + 'px';
            requestAnimationFrame(() => {
                body.style.maxHeight = '0px';
                body.style.opacity = '0';
            });
            body.classList.remove('accordion-open');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        } else {
            body.style.maxHeight = body.scrollHeight + 'px';
            body.style.opacity = '1';
            body.classList.add('accordion-open');
            if (chevron) chevron.style.transform = 'rotate(180deg)';

            body.addEventListener('transitionend', function handler() {
                if (body.classList.contains('accordion-open')) {
                    body.style.maxHeight = 'none';
                }
                body.removeEventListener('transitionend', handler);
            });
        }
    }

    // ===================== KEYBOARD SHORTCUTS =====================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImgPreview();
            closePDFModal();
            closePrestasiDetailModal();
        }
    });

    // ==================== DOM CONTENT LOADED =====================
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const span = this.querySelector('span');
                if (span) switchTab(span.innerText.trim());
            });
        });

        const last = localStorage.getItem('simpresma_active_tab') || 'Dashboard';
        setTimeout(() => switchTab(last), 100);

        // ========== FILTER LISTENERS PRESTASI ==========
        const searchFilter = document.getElementById('searchFilter');
        if (searchFilter) {
            searchFilter.addEventListener('input', function() {
                currentPage = 1;
                renderPrestasiTable();
            });
        }

        const jurusanFilter = document.getElementById('jurusanFilterPrestasi');
        if (jurusanFilter) {
            jurusanFilter.addEventListener('change', function() {
                currentPage = 1;
                renderPrestasiTable();
            });
        }

        const kategoriFilter = document.getElementById('kategoriFilter');
        if (kategoriFilter) {
            kategoriFilter.addEventListener('change', function() {
                currentPage = 1;
                renderPrestasiTable();
            });
        }

        const tingkatFilter = document.getElementById('tingkatFilter');
        if (tingkatFilter) {
            tingkatFilter.addEventListener('change', function() {
                currentPage = 1;
                renderPrestasiTable();
            });
        }

        const tahunFilter = document.getElementById('tahunFilter');
        if (tahunFilter) {
            tahunFilter.addEventListener('change', function() {
                currentPage = 1;
                renderPrestasiTable();
            });
        }

        // ========== FILTER LISTENERS MAHASISWA ==========
        const mhsSearchInput = document.getElementById('mhsSearchInput');
        if (mhsSearchInput) {
            mhsSearchInput.addEventListener('input', function() {
                currentMhsPage = 1;
                renderMahasiswaTable();
            });
        }

        const mhsJurusanFilter = document.getElementById('mhsJurusanFilter');
        if (mhsJurusanFilter) {
            mhsJurusanFilter.addEventListener('change', function() {
                currentMhsPage = 1;
                renderMahasiswaTable();
            });
        }

        const mhsAngkatanFilter = document.getElementById('mhsAngkatanFilter');
        if (mhsAngkatanFilter) {
            mhsAngkatanFilter.addEventListener('change', function() {
                currentMhsPage = 1;
                renderMahasiswaTable();
            });
        }

        const mhsStatusFilter = document.getElementById('mhsStatusFilter');
        if (mhsStatusFilter) {
            mhsStatusFilter.addEventListener('change', function() {
                currentMhsPage = 1;
                renderMahasiswaTable();
            });
        }
    });
</script>