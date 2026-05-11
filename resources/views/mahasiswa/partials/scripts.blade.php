<script>
    /* ===== DATA CATATAN (DARI SERVER) ===== */
    const catatanData = @json($prestasi->pluck('catatan_admin', 'id')->filter());
    const prestasiStatusData = @json($prestasi->pluck('status', 'id'));
    const prestasiWaktuData = @json($prestasi->pluck('verified_at', 'id')->filter());

    /* ===== FILE MANAGEMENT ===== */
    let filesToDelete = {
        cert: [],
        photo: []
    };

    //notifikasi
        function toggleNotifications() {
            const dropdown = document.getElementById('notifDropdown');
            if (!dropdown) return;

            dropdown.classList.toggle('hidden');
            if (!dropdown.classList.contains('hidden')) {
                fetchNotifications();
            }
        }

        function fetchNotifications() {
            fetch('/mahasiswa/notifications')
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('notifList');
                    const badge = document.getElementById('notifBadge');

                    if (!list) return;

                    list.innerHTML = '';

                    if (data.notifications.length === 0) {
                        list.innerHTML = '<p class= "text-center text-sm text-slate-400 py-4">Tidak ada notifikasi</p>';
                        badge.classList.add('hidden');
                        return;
                    }

                    if (data.unreadCount > 0 && badge) {
                        badge.classList.remove('hidden');
                    }else if (badge) {
                        badge.classList.add('hidden');
                    }

                    data.notifications.forEach(n => {
                        const isRead = n.read_at !== null;
                        const color = n.data.status === 'disetujui' ? 'bg-green-50 border-green-200' :
                            (n.data.status === 'ditolak' ? 'bg-rose-50 border-rose-200' : 'bg-amber-50 border-amber-200');
                        
                        list.innerHTML += `
                            <div class="p-3 rounded-lg border ${color} ${isRead ? 'opacity-60' : ''} cursor-pointer hover:shadow-sm transition"
                            onclick="window.location.href='/mahasiswa/prestasi/${n.data.prestasi_id}'">
                            <p class="text-sm font-medium ${isRead ? 'text-slate-500' : 'text-slate-800'}">${n.data.message}</p>
                            <p class="text-xs text-slate-400 mt-1">${new Date(n.created_at).toLocaleString('id-ID')}</p>
                        </div>
                    `;

                    });
                })
                .catch(err => console.error('Gagal load notifikasi:', err));
        }

        function markAllRead() {
            fetch('/mahasiswa/notifications/read', {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ ids: [] })
            }).then(() => {
                document.getElementById('notifBadge').classList.add('hidden');
                fetchNotifications();
            });
        }

        document.addEventListener('click', function(e){
            const wrapper = document.getElementById('notificationWrapper');
            const dropdown = document.getElementById('notifDropdown');

            if (wrapper && dropdown && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

    /* ===== UPDATE PRESTASI POPUP ===== */
    /**
 * Buka modal update & isi data dari object item
 * @param {Object} item - Data prestasi dari Blade (dikirim via onclick)
 * 
 */

        function openUpdateModal(item) {
            
            const modal = document.getElementById('modalUpdatePrestasi');
            const form = document.getElementById('formUpdatePrestasi');
            form.action = `/mahasiswa/prestasi/${item.id}`;
            
            const btnSubmit = document.getElementById('btnSubmitPrestasi');
            const btnIcon = document.getElementById('btnSubmitIcon');
            const btnText = document.getElementById('btnSubmitText');

            

            if (!modal || !form) {
                console.error('Modal or form not found');
                return;
            }

            // Set ID ke hidden input agar bisa divalidasi saat submit
            const idInput = document.getElementById('update_prestasi_id');
            if (idInput) idInput.value = item.id;


            
            const isRevisi = item.status === 'revisi';
            form.action = isRevisi 
                ? `/mahasiswa/prestasi/${item.id}/resubmit` 
                : `/mahasiswa/prestasi/${item.id}`;
            
            
            let methodInput = form.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = isRevisi ? 'POST' : 'PUT';

            
            if (isRevisi) {
                btnIcon.className = 'fas fa-paper-plane mr-2';
                btnText.textContent = 'Simpan & Ajukan Kembali';
            } else {
                btnIcon.className = 'fas fa-save mr-2';
                btnText.textContent = 'Simpan Perubahan';
            }

            
            const fields = {
                'update_nama': item.nama_kompetisi,
                'update_penyelenggara': item.penyelenggara,
                'update_tanggal': item.tanggal_pelaksanaan,
                'update_kategori': item.kategori_id,
                'update_tingkat': item.tingkat_id,
                'update_capaian': item.capaian_id,
                'update_dosen': item.dosen_pembimbing,
                'update_lokasi': item.lokasi,
                'update_link': item.link_pendukung,
                'update_deskripsi': item.deskripsi,
            };

            Object.entries(fields).forEach(([id, value]) => {
                const el = document.getElementById(id);
                if (el) el.value = value || '';
            });

            
            if (item.buktis && Array.isArray(item.buktis)) {
                const previewContainer = document.getElementById('buktiPreview');
                if (previewContainer) {
                    previewContainer.innerHTML = item.buktis.map(bukti => `
                        <div class="flex items-center gap-2 p-2 bg-slate-50 rounded-lg">
                            <i class="fas fa-file-${bukti.name.endsWith('.pdf') ? 'pdf' : 'image'} text-slate-500"></i>
                            <span class="text-sm text-slate-600 truncate">${bukti.name}</span>
                            <a href="${bukti.url}" target="_blank" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-external-link-alt text-xs"></i>
                            </a>
                        </div>
                    `).join('');
                }
            }

            modal.classList.remove('hidden');
            
            
            const firstInput = form.querySelector('input:not([type="hidden"]), textarea');
            if (firstInput) firstInput.focus();
        }
    
    

    function closeUpdateModal() {
        const modal = document.getElementById('modalUpdatePrestasi');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        document.getElementById('formUpdatePrestasi')?.reset();
        resetUpdateFilePreviews();
        document.querySelectorAll('[id^="update-delete-"]').forEach(el => el.remove());
    }

    function renderUpdateFiles(files) {
        const container = document.getElementById('update-existing-files');
        if (!container) return;

        if (!files || files.length === 0) {
            container.innerHTML = `
            <div class="text-center py-4 text-[11px] text-slate-400 italic border-2 border-dashed border-slate-200 rounded-2xl">
                📂 Belum ada file yang diupload
            </div>`;
            return;
        }

        container.innerHTML = files.map((file, index) => {
        
            const ext = file.name ? file.name.split('.').pop().toLowerCase() : '';
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'].includes(ext);

            let iconBg, iconFa;
            if (ext === 'pdf') {
                iconBg = 'bg-rose-100 text-rose-600';
                iconFa = 'fa-file-pdf';
            } else if (isImage) {
                iconBg = 'bg-blue-100 text-blue-600';
                iconFa = 'fa-image';
            } else {
                iconBg = 'bg-slate-100 text-slate-600';
                iconFa = 'fa-file';
            }

            return `
        <div class="file-card-edit" id="update-file-${index}">
            ${isImage ? `
                
                <div class="w-8 h-8 rounded-lg overflow-hidden border border-slate-200 shrink-0">
                    <img src="${file.url}" class="w-full h-full object-cover" alt="Preview" 
                        onerror="this.style.display='none'; this.parentElement.querySelector('.file-icon').style.display='flex';">
                    <div class="file-icon w-full h-full rounded-lg ${iconBg} flex items-center justify-center text-sm" style="display: none;">
                        <i class="fas ${iconFa}"></i>
                    </div>
                </div>
            ` : `
                <div class="w-8 h-8 rounded-lg ${iconBg} flex items-center justify-center text-sm">
                    <i class="fas ${iconFa}"></i>
                </div>
            `}
            <div class="flex-1 min-w-0">
                <p class="text-xs font-bold text-slate-700 truncate">${file.name || 'File'}</p>
                <p class="text-[10px] text-slate-400">Bukti Prestasi · ${ext.toUpperCase()}</p>
            </div>
            ${isImage ? `
               
                <button type="button" onclick="previewImg('${file.url}', '${file.name}')" 
                    class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-all"
                    title="Lihat gambar">
                    <i class="fas fa-eye text-[10px]"></i>
                </button>
            ` : `
                {{-- Tombol buka di tab baru untuk non-gambar --}}
                <a href="${file.url}" target="_blank" 
                    class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-all"
                    title="Buka file">
                    <i class="fas fa-external-link-alt text-[10px]"></i>
                </a>
            `}
            <button type="button" onclick="markUpdateFileForDeletion(${index}, '${file.id}')" 
                    class="remove-btn" title="Hapus file ini">
                <i class="fas fa-times"></i>
            </button>
        </div>
        `;
        }).join('');
    }

    function markUpdateFileForDeletion(index, fileId) {
        const form = document.getElementById('formUpdatePrestasi');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'delete_files[]';
        input.value = fileId;
        input.id = `update-delete-${fileId}`;
        form.appendChild(input);

        const card = document.getElementById(`update-file-${index}`);
        if (card) {
            card.style.transition = 'all 0.2s ease';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => card.remove(), 200);
        }

        showToast('info', 'File ditandai untuk dihapus.', 'File Dihapus');
    }

        function submitUpdatePrestasi() {
        const form = document.getElementById('formUpdatePrestasi');
        if (!form) {
            showToast('error', 'Form tidak ditemukan!', 'Error');
            return;
        }
    

        const idInput = document.getElementById('update_prestasi_id');
        const id = idInput ? idInput.value : null;
        const isRevisi = form.action.includes('resubmit');
        const nama = document.getElementById('update_nama')?.value.trim();
        const penyelenggara = document.getElementById('update_penyelenggara')?.value.trim();
    
        if (!nama || !penyelenggara) {
            showToast('error', 'Nama kompetisi dan penyelenggara wajib diisi!', 'Validasi');
            return;
        }
    
        if (!id) {
            showToast('error', 'ID prestasi tidak ditemukan!', 'Error');
            return;
        }

        if (isRevisi === false) {
            console.log('Mode: Update Prestasi Biasa');
            if (!confirm('Yakin ingin menyimpan perubahan?')) return;
        }else {
            console.log('Mode: Resubmit / Ajukan Kembali');
            if (!confirm('Yakin ingin mengajukan kembali prestasi ini ke admin?')) return;
        }


        const btn = document.getElementById('btnSubmitPrestasi');
        const btnIcon = document.getElementById('btnSubmitIcon');
        const btnText = document.getElementById('btnSubmitText');
    
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            if (btnIcon) btnIcon.className = 'fas fa-spinner fa-spin mr-2';
            if (btnText) btnText.textContent = 'Menyimpan...';
        }
    
        form.submit();
    }

    /* ===== SECTION NAVIGATION ===== */
    function showSection(id) {
        const headers = {
            dashboard: {
                title: 'Selamat Datang, <span class="text-blue-700">{{ auth()->user()->name }}</span>',
                sub: 'Pantau terus perkembangan prestasimu hari ini.'
            },
            pengajuan: {
                title: 'Pengajuan <span class="text-blue-700">Prestasi</span>',
                sub: 'Ajukan prestasi akademik atau non-akademik terbaru Anda.'
            },
            pengaturan: {
                title: 'Pengaturan <span class="text-blue-700">Profil</span>',
                sub: 'Kelola informasi diri dan keamanan akun sistem Anda.'
            },
        };

        const headerTitle = document.getElementById('header-title');
        const headerSub = document.getElementById('header-subtitle');

        if (headers[id] && headerTitle && headerSub) {
            headerTitle.innerHTML = headers[id].title;
            headerSub.textContent = headers[id].sub;
        }

        document.querySelectorAll('.nav-link').forEach(link => {
            const isClickTarget = link.getAttribute('onclick')?.includes(id) ||
                link.dataset.section === id;
            link.classList.toggle('active', isClickTarget);
            link.classList.toggle('opacity-70', !isClickTarget);
            link.classList.toggle('opacity-100', isClickTarget);
            link.setAttribute('aria-current', isClickTarget ? 'page' : 'false');
        });

        ['dashboard', 'pengajuan', 'pengaturan'].forEach(s => {
            const el = document.getElementById(s + '-section');
            if (!el) return;

            if (s === id) {
                el.classList.remove('hidden');
                el.style.display = 'flex';
                el.classList.add('section-transition');

                if (id === 'dashboard') {
                    el.classList.add('flex-row', 'gap-10');
                    el.classList.remove('flex-col');
                } else {
                    el.classList.add('flex-col');
                    el.classList.remove('flex-row', 'gap-10');
                }
            } else {
                el.classList.add('hidden');
                el.style.display = 'none';
                el.classList.remove('section-transition', 'flex-row', 'flex-col', 'gap-10');
            }
        });
    }

    /* ===== FORM TABS ===== */
    function switchFormTab(tab) {
        const formTab = document.getElementById('subtab-form');
        const histTab = document.getElementById('subtab-history');
        const formBtn = document.getElementById('tab-form-btn');
        const histBtn = document.getElementById('tab-history-btn');

        if (tab === 'form') {
            formTab.classList.remove('hidden');
            formTab.style.display = 'block';
            histTab.classList.add('hidden');
            histTab.style.display = 'none';
            formBtn.className =
                "tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all bg-blue-600 text-white flex items-center";
            histBtn.className =
                "tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all text-slate-500 hover:text-slate-700 flex items-center";
        } else {
            formTab.classList.add('hidden');
            formTab.style.display = 'none';
            histTab.classList.remove('hidden');
            histTab.style.display = 'block';
            histBtn.className =
                "tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all bg-blue-600 text-white flex items-center";
            formBtn.className =
                "tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all text-slate-500 hover:text-slate-700 flex items-center";
        }
    }

    /* ===== CATATAN ADMIN MODAL ===== */
    function showCatatanDetail(event, id) {
        event.stopPropagation();

        const modal = document.getElementById('modalCatatanDetail');
        if (!modal) return;

        const catatan = catatanData[id] || 'Tidak ada catatan.';
        const status = prestasiStatusData[id] || '';
        const waktu = prestasiWaktuData[id] || null;

        document.getElementById('catatanIsi').innerText = catatan;

        if (status === 'revisi') {
            document.getElementById('catatanStatusLabel').innerHTML =
                '<span class="px-2 py-1 bg-amber-100 text-amber-600 rounded-lg text-[10px] font-bold">STATUS: REVISI</span>';
            document.getElementById('catatanTindakan').innerText =
                'Silakan perbarui data prestasi Anda sesuai dengan catatan yang diberikan oleh admin. Klik tombol "Update" untuk memperbaiki data.';
        } else if (status === 'ditolak') {
            document.getElementById('catatanStatusLabel').innerHTML =
                '<span class="px-2 py-1 bg-rose-100 text-rose-600 rounded-lg text-[10px] font-bold">STATUS: DITOLAK</span>';
            document.getElementById('catatanTindakan').innerText =
                'Pengajuan Anda ditolak. Anda dapat mengajukan ulang dengan data yang benar atau menghubungi admin untuk informasi lebih lanjut.';
        }

        if (waktu) {
            const date = new Date(waktu);
            document.getElementById('catatanWaktu').innerText =
                'Diverifikasi pada ' + date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
        } else {
            document.getElementById('catatanWaktu').innerText = '';
        }

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCatatanDetail() {
        const modal = document.getElementById('modalCatatanDetail');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    /* ===== FILE MANAGEMENT FUNCTIONS ===== */
    function renderExistingCertFiles(files) {
        const container = document.getElementById('existing-cert-files');
        if (!container) return;

        if (!files || files.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 text-[11px] text-slate-400 italic">
                    Belum ada sertifikat yang diupload
                </div>`;
            return;
        }

        container.innerHTML = files.map((file, index) => `
            <div class="file-card-edit" id="cert-file-${index}">
                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-sm">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-slate-700 truncate">${file.name || (typeof file === 'string' ? file.split('/').pop() : 'Sertifikat')}</p>
                    <p class="text-[10px] text-slate-400">PDF Document</p>
                </div>
                <button type="button" onclick="markFileForDeletion('cert', ${index}, '${file.id || file}')" 
                        class="remove-btn" title="Hapus file ini">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
    }

    function renderExistingPhotoFiles(files) {
        const container = document.getElementById('existing-photo-files');
        if (!container) return;

        if (!files || files.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 text-[11px] text-slate-400 italic w-full">
                    Belum ada foto yang diupload
                </div>`;
            return;
        }

        container.innerHTML = files.map((file, index) => {
            const url = file.url || (typeof file === 'string' ? '/storage/' + file :
                'https://via.placeholder.com/150');
            const name = file.name || (typeof file === 'string' ? file.split('/').pop() : 'Foto');
            return `
            <div class="photo-card-edit" id="photo-file-${index}">
                <img src="${url}" class="w-full h-full object-cover" alt="${name}" onerror="this.src='https://via.placeholder.com/150'">
                <button type="button" onclick="markFileForDeletion('photo', ${index}, '${file.id || file}')" class="remove-btn" title="Hapus foto ini">
                    <i class="fas fa-times"></i>
                </button>
            </div>`;
        }).join('');
    }

    function markFileForDeletion(type, index, fileId) {
        filesToDelete[type].push(fileId);

        const form = document.getElementById('form-edit-konten');
        if (!form) return;

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = `delete_${type}[]`;
        input.value = fileId;
        input.id = `delete-input-${type}-${fileId}`;
        form.appendChild(input);

        const card = document.getElementById(`${type}-file-${index}`);
        if (card) {
            card.style.transition = 'all 0.2s ease';
            card.style.opacity = '0';
            card.style.transform = 'scale(0.9)';
            setTimeout(() => card.remove(), 200);
        }

        showToast('info', 'File ditandai untuk dihapus. Simpan perubahan untuk menerapkan.', 'File Dihapus');
    }

    function handleFileSelect(input, type) {
        const files = input.files;
        if (!files || files.length === 0) return;

        const previewContainer = document.getElementById(`new-${type}-preview`);
        const listContainer = document.getElementById(`new-${type}-list`);
        if (!previewContainer || !listContainer) return;

        previewContainer.classList.remove('hidden');
        listContainer.innerHTML = '';

        Array.from(files).forEach((file) => {
            if (type === 'cert') {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                listContainer.innerHTML += `
                    <div class="file-card-edit bg-blue-50 border-blue-200">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm"><i class="fas fa-file-pdf"></i></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-700 truncate">${file.name}</p>
                            <p class="text-[10px] text-slate-400">${fileSize} MB</p>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-500"><i class="fas fa-check-circle"></i> Baru</span>
                    </div>`;
            } else {
                const reader = new FileReader();
                reader.onload = function(e) {
                    listContainer.innerHTML += `
                        <div class="photo-card-edit border-blue-400">
                            <img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center"><i class="fas fa-check text-white text-[8px]"></i></span>
                        </div>`;
                };
                reader.readAsDataURL(file);
            }
        });

        showToast('success', `${files.length} file ${type === 'cert' ? 'sertifikat' : 'foto'} baru dipilih.`,
            'File Dipilih');
    }

    /* ===== TOAST ===== */
    const toastIcons = {
        success: 'fa-check',
        error: 'fa-times',
        info: 'fa-info',
        warning: 'fa-exclamation'
    };

    function showToast(type, message, title) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML =
            `
            <div class="toast-icon"><i class="fas ${toastIcons[type] || 'fa-info'}"></i></div>
            <div class="flex-1">
                ${title ? `<div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.08em;opacity:.6;margin-bottom:2px;">${title}</div>` : ''}
                <div style="font-size:13px;font-weight:600;">${message}</div>
            </div>
            <button class="dismiss-btn" style="opacity:.4;font-size:12px;padding:2px 6px;" aria-label="Tutup">&times;</button>`;
        container.appendChild(toast);
        toast.querySelector('.dismiss-btn').onclick = () => dismissToast(toast);
        setTimeout(() => dismissToast(toast), 4500);
    }

    function dismissToast(toast) {
        if (!toast || toast.classList.contains('removing')) return;
        toast.classList.add('removing');
        toast.addEventListener('animationend', () => toast.remove(), {
            once: true
        });
    }

    /* ===== ANIMATIONS ===== */
    function applyPressAnimation(selector) {
        document.querySelectorAll(selector).forEach(btn => {
            btn.addEventListener('mousedown', () => {
                btn.style.transform = 'scale(0.97) translateY(1px)';
                btn.style.transition = 'transform 0.08s ease';
            });
            const reset = () => {
                btn.style.transform = '';
                btn.style.transition = 'transform 0.18s cubic-bezier(0.34,1.56,0.64,1)';
            };
            btn.addEventListener('mouseup', reset);
            btn.addEventListener('mouseleave', reset);
        });
    }

    function createRipple(e, el) {
        const existing = el.querySelector('.btn-ripple');
        if (existing) existing.remove();
        const rect = el.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 2;
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        const ripple = document.createElement('span');
        ripple.className = 'btn-ripple';
        ripple.style.cssText =
            `position:absolute;width:${size}px;height:${size}px;left:${x}px;top:${y}px;border-radius:50%;background:rgba(255,255,255,0.3);pointer-events:none;transform:scale(0);animation:rippleAnim 0.6s ease-out forwards;`;
        if (window.getComputedStyle(el).position === 'static') el.style.position = 'relative';
        el.style.overflow = 'hidden';
        el.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove());
    }

    /* ===== VALIDATION ===== */
    function setFieldState(input, valid, errorId, msg) {
        if (!input) return;
        const errEl = document.getElementById(errorId);
        input.classList.toggle('input-error', !valid);
        input.classList.toggle('input-ok', valid);
        if (errEl) {
            if (msg) errEl.textContent = msg;
            errEl.classList.toggle('visible', !valid);
        }
    }

    /* ===== FILE UPLOAD ===== */
    function updateFileName(input, targetId) {
        const target = document.getElementById(targetId);
        if (!input.files?.length || !target) return;
        const count = input.files.length;
        const display = count === 1 ? input.files[0].name : `${count} file terpilih`;
        target.innerHTML =
            `<i class="fas fa-check-circle text-4xl text-green-500 mb-3"></i><p class="text-sm font-bold text-slate-700">${display}</p><span class="mt-2 text-[10px] text-blue-500 font-bold uppercase tracking-tighter cursor-pointer">Ganti Semua</span>`;
        showToast('success', `${display} siap diunggah.`, 'File Berhasil');
    }

    function setupDragDrop(zoneId, inputId, labelId) {
        const zone = document.getElementById(zoneId);
        const input = document.getElementById(inputId);
        if (!zone || !input) return;
        ['dragenter', 'dragover'].forEach(evt => {
            zone.addEventListener(evt, e => {
                e.preventDefault();
                zone.classList.add('border-blue-400', 'bg-blue-50');
            });
        });
        ['dragleave', 'dragend', 'drop'].forEach(evt => {
            zone.addEventListener(evt, e => {
                e.preventDefault();
                zone.classList.remove('border-blue-400', 'bg-blue-50');
                if (evt === 'drop' && e.dataTransfer?.files?.length) {
                    input.files = e.dataTransfer.files;
                    updateFileName(input, labelId);
                }
            });
        });
    }

    /* ===== AVATAR ===== */
    function selectAvatar(url, element) {
        const img = document.getElementById('current-avatar');
        if (img) img.src = url;
        const input = document.getElementById('avatar-input-hidden');
        if (input) input.value = url;
        document.querySelectorAll('.avatar-btn').forEach(b => b.classList.remove('avatar-btn-selected', 'ring-4',
            'ring-blue-500'));
        if (element) element.classList.add('avatar-btn-selected', 'ring-4', 'ring-blue-500');
        toggleAvatarModal();
        showToast('info', 'Foto profil dipilih. Jangan lupa simpan perubahan.', 'Avatar');
    }

    function toggleAvatarModal() {
        const modal = document.getElementById('avatar-modal');
        if (modal) modal.classList.toggle('hidden');
    }

    function renderExistingFiles(data, containerId, type) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.innerHTML = '';
        const files = Array.isArray(data) ? data : (data ? [data] : []);
        files.forEach(file => {
            const wrapper = document.createElement('div');
            if (type === 'pdf') {
                wrapper.className =
                    "flex items-center gap-2 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl";
                wrapper.innerHTML =
                    `<i class="fas fa-file-pdf text-blue-500 text-xs"></i><span class="text-[10px] font-bold text-blue-700 truncate max-w-[120px]">${file.split('/').pop()}</span><i class="fas fa-check-circle text-blue-500 text-[10px]"></i>`;
            } else {
                wrapper.className = "relative w-12 h-12 group";
                wrapper.innerHTML =
                    `<img src="/storage/${file}" class="w-full h-full object-cover rounded-xl border border-slate-200 shadow-sm" onerror="this.src='https://via.placeholder.com/150'"><div class="absolute inset-0 bg-indigo-500/20 rounded-xl flex items-center justify-center"><i class="fas fa-check-circle text-white text-[10px]"></i></div>`;
            }
            container.appendChild(wrapper);
        });
    }

    /* ===== EDIT MODAL LOGIC ===== */
    function openEditModal(buttonElement) {
        const data = JSON.parse(buttonElement.getAttribute('data-item'));
        const modal = document.getElementById('modal-edit-prestasi');
        const form = document.getElementById('form-edit-konten');
        if (!modal || !form) return;

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        form.action = `/mahasiswa/prestasi/${data.id}`;
        filesToDelete = {
            cert: [],
            photo: []
        };

        document.getElementById('edit_nama').value = data.nama_kompetisi || '';
        document.getElementById('edit_penyelenggara').value = data.penyelenggara || '';
        document.getElementById('edit_tanggal').value = data.tanggal_pelaksanaan || data.tanggal || '';
        if (data.kategori_id) document.getElementById('edit_kategori_id').value = data.kategori_id;
        if (data.tingkat_id) document.getElementById('edit_tingkat_id').value = data.tingkat_id;
        if (data.capaian_id) document.getElementById('edit_capaian_id').value = data.capaian_id;
        document.getElementById('edit_dosen').value = data.dosen_pembimbing || data.dosen || '';
        document.getElementById('edit_lokasi').value = data.lokasi || '';
        document.getElementById('edit_link').value = data.link_pendukung || '';
        document.getElementById('edit_deskripsi').value = data.deskripsi || '';

        if (data.file_sertifikat) {
            renderExistingCertFiles(Array.isArray(data.file_sertifikat) ? data.file_sertifikat : [data
                .file_sertifikat
            ]);
        } else {
            renderExistingCertFiles([]);
        }
        if (data.file_foto) {
            renderExistingPhotoFiles(Array.isArray(data.file_foto) ? data.file_foto : [data.file_foto]);
        } else {
            renderExistingPhotoFiles([]);
        }

        document.getElementById('new-cert-preview')?.classList.add('hidden');
        document.getElementById('new-photo-preview')?.classList.add('hidden');
        document.getElementById('new-cert-list').innerHTML = '';
        document.getElementById('new-photo-list').innerHTML = '';
        document.getElementById('file-cert-edit').value = '';
        document.getElementById('file-photo-edit').value = '';
        document.querySelectorAll('[id^="delete-input-"]').forEach(el => el.remove());
        resetUploadLabels();
        showToast('info', 'Anda sedang mengedit data: ' + data.nama_kompetisi, 'Mode Edit');
    }

    function resetUploadLabels() {
        const certLabel = document.getElementById('label-cert');
        const photoLabel = document.getElementById('label-photo');
        if (certLabel) certLabel.innerHTML =
            `<div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center mx-auto mb-2"><i class="fas fa-file-medical text-blue-500"></i></div><p class="text-[9px] font-black uppercase text-slate-500 tracking-wider">Ganti / Tambah File</p>`;
        if (photoLabel) photoLabel.innerHTML =
            `<div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center mx-auto mb-2"><i class="fas fa-camera text-indigo-500"></i></div><p class="text-[9px] font-black uppercase text-slate-500 tracking-wider">Ganti / Tambah Foto</p>`;
    }

    function closeEditModal() {
        const modal = document.getElementById('modal-edit-prestasi');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    /* ===== DOM READY ===== */
    document.addEventListener('DOMContentLoaded', () => {
        if (!document.getElementById('ripple-style')) {
            const s = document.createElement('style');
            s.id = 'ripple-style';
            s.textContent = `@keyframes rippleAnim{to{transform:scale(1);opacity:0}}`;
            document.head.appendChild(s);
        }

        @if (session('last_section'))
            showSection("{{ session('last_section') }}");
        @else
            showSection('dashboard');
        @endif

        const pengajuanForm = document.getElementById('pengajuan-form');
        if (pengajuanForm) {
            pengajuanForm.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = this.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    const errorMsg = document.getElementById('err-' + field.id);
                    if (!field.value || field.value === "" || (field.tagName === 'SELECT' &&
                            field.selectedIndex === 0)) {
                        isValid = false;
                        field.classList.remove('bg-slate-50', 'border-slate-200');
                        field.classList.add('bg-red-50', 'border-red-400');
                        if (errorMsg) {
                            errorMsg.classList.remove('hidden');
                            errorMsg.classList.add('flex');
                        }
                    } else {
                        field.classList.remove('bg-red-50', 'border-red-400');
                        field.classList.add('bg-slate-50', 'border-slate-200');
                        if (errorMsg) {
                            errorMsg.classList.add('hidden');
                            errorMsg.classList.remove('flex');
                        }
                    }
                });
                if (!isValid) {
                    e.preventDefault();
                    const firstError = document.querySelector('.border-red-400');
                    if (firstError) firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                } else {
                    const btn = document.getElementById('submit-btn');
                    if (btn) {
                        const spinner = document.getElementById('submit-spinner');
                        const label = document.getElementById('submit-label');
                        if (spinner) spinner.style.display = 'block';
                        if (label) label.innerText = 'Memproses...';
                        btn.disabled = true;
                        btn.classList.add('opacity-70', 'cursor-not-allowed');
                    }
                }
            });
        }

        const deskripsi = document.getElementById('deskripsi');
        if (deskripsi) {
            deskripsi.addEventListener('input', function() {
                const counter = document.getElementById('deskripsi-counter');
                if (!counter) return;
                const len = this.value.length;
                const max = this.maxLength || 1000;
                counter.textContent = `${len} / ${max}`;
                counter.className = 'text-xs font-medium ' + (len > max * 0.9 ? 'text-red-500' : (len >
                    max * 0.7 ? 'text-amber-500' : 'text-slate-400'));
            });
        }

        setupDragDrop('zone-cert', 'file-cert', 'label-cert');
        setupDragDrop('zone-photo', 'file-photo', 'label-photo');
        applyPressAnimation('button, a.btn, [role="button"]');
        document.querySelectorAll('#submit-btn, #profil-submit-btn, .tab-btn').forEach(el => {
            el.addEventListener('mousedown', e => createRipple(e, el));
        });
        document.querySelectorAll('[required]').forEach(field => {
            field.addEventListener('input', function() {
                if (this.value.trim() !== "") {
                    this.classList.remove('bg-red-50', 'border-red-400');
                    this.classList.add('bg-slate-50', 'border-slate-200');
                    const errorMsg = document.getElementById('err-' + this.id);
                    if (errorMsg) errorMsg.classList.add('hidden');
                }
            });
        });
    });

    // Modal Close Handlers
    window.onclick = function(event) {
        const avatarModal = document.getElementById('avatar-modal');
        if (event.target === avatarModal) toggleAvatarModal();
        const catatanModal = document.getElementById('modalCatatanDetail');
        if (event.target === catatanModal) closeCatatanDetail();
        const editModal = document.getElementById('modal-edit-prestasi');
        if (event.target === editModal) closeEditModal();
        const updateModal = document.getElementById('modalUpdatePrestasi');
        if (event.target === updateModal) closeUpdateModal();
    };

    // Keyboard Shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditModal();
            toggleAvatarModal();
            closeCatatanDetail();
            closeUpdateModal();
        }
    });

    /* ===== HANDLE FILE SELECT UNTUK MODAL UPDATE ===== */
    function handleUpdateFileSelect(input, type) {
        const files = input.files;
        if (!files || files.length === 0) return;

        const previewContainer = document.getElementById(`update-${type}-preview`);
        if (!previewContainer) return;

        // Tampilkan container preview
        previewContainer.classList.remove('hidden');
        previewContainer.innerHTML = '';

        Array.from(files).forEach((file, index) => {
            if (type === 'cert') {
                // Preview untuk PDF/Sertifikat
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                previewContainer.innerHTML += `
                <div class="file-card-edit bg-blue-50 border-blue-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-700 truncate">${file.name}</p>
                        <p class="text-[10px] text-slate-400">${fileSize} MB · Baru</p>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-500 shrink-0">
                        <i class="fas fa-check-circle"></i> Dipilih
                    </span>
                </div>
            `;
            } else {
                // Preview untuk Foto/Gambar
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML += `
                    <div class="relative w-16 h-16 rounded-xl overflow-hidden border-2 border-emerald-400 shadow-sm">
                        <img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-[7px]"></i>
                        </span>
                    </div>
                `;
                };
                reader.readAsDataURL(file);
            }
        });

        showToast('success', `${files.length} file ${type === 'cert' ? 'sertifikat' : 'foto'} dipilih!`,
            'File Dipilih');
    }

    /* ===== RESET PREVIEW SAAT MODAL DIBUKA ===== */
    function resetUpdateFilePreviews() {
        const certPreview = document.getElementById('update-cert-preview');
        const photoPreview = document.getElementById('update-photo-preview');

        if (certPreview) {
            certPreview.classList.add('hidden');
            certPreview.innerHTML = '';
        }
        if (photoPreview) {
            photoPreview.classList.add('hidden');
            photoPreview.innerHTML = '';
        }

        // Reset input file
        const certInput = document.querySelector('#modalUpdatePrestasi input[name="file_sertifikat[]"]');
        const photoInput = document.querySelector('#modalUpdatePrestasi input[name="file_foto[]"]');
        if (certInput) certInput.value = '';
        if (photoInput) photoInput.value = '';
    }

    /* ===== PREVIEW GAMBAR ===== */
    function previewImg(url, caption) {
        const modal = document.getElementById('imgPreviewModal');
        const img = document.getElementById('imgPreviewSrc');
        const captionEl = document.getElementById('imgPreviewCaption');

        if (!modal || !img) return;

        img.src = url;
        captionEl.innerText = caption || '';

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

    // Tutup dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImgPreview();
        }
    });
</script>
