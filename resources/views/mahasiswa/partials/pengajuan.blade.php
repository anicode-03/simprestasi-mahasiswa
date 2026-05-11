<section id="pengajuan-section" class="hidden flex-1 flex-col overflow-hidden h-full animate-fadeIn">

    <!-- TAB NAV -->
    <div class="flex gap-2 mb-3 bg-slate-100 p-1.5 rounded-2xl self-start shrink-0 border border-slate-200"
        role="tablist">
        <button onclick="switchFormTab('form')" id="tab-form-btn" role="tab"
            class="tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all bg-blue-600 text-white flex items-center">
            <i class="fas fa-plus-circle mr-2.5"></i>Tambah Pengajuan
        </button>
        <button onclick="switchFormTab('history')" id="tab-history-btn" role="tab"
            class="tab-btn px-8 py-3 rounded-xl font-bold text-sm transition-all text-slate-500 hover:text-slate-700 flex items-center">
            <i class="fas fa-history mr-2.5 opacity-70"></i>Riwayat Pengajuan
        </button>
    </div>

    {{-- Container form & history - FULL HEIGHT --}}
    <div class="flex-1 overflow-hidden" style="height: calc(100% - 60px);">
        @include('mahasiswa.partials.form')
        @include('mahasiswa.partials.history')
    </div>
</section>
