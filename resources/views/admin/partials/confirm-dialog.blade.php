<div id="confirmDialog" class="confirm-overlay hidden">
    <div class="confirm-box shake-target">
        <div id="confirmIcon" class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl"></div>
        <h3 id="confirmTitle" class="text-lg font-black text-slate-800 mb-2"></h3>
        <p id="confirmMsg" class="text-sm text-slate-500 font-medium mb-6"></p>
        <div class="flex gap-3">
            <button onclick="cancelConfirm()" class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button id="confirmOkBtn" class="flex-1 py-3 rounded-2xl text-sm font-black text-white transition-all">Ya, Lanjutkan</button>
        </div>
    </div>
</div>