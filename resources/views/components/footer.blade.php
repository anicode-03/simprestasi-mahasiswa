<footer class="bg-[#1e3a8a] text-white pt-14 sm:pt-20 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 sm:gap-12 pb-12 sm:pb-16 border-b border-white/10">

        {{-- Brand --}}
        <div class="sm:col-span-2 lg:col-span-5">
            <h4 class="font-bold mb-4 sm:mb-6 text-sm tracking-widest">SIMPRESMA-POLIJE</h4>
            <p class="text-xs text-blue-200/80 leading-relaxed mb-6 sm:mb-8 max-w-sm">
                Website Resmi Untuk Pusat Data Prestasi Mahasiswa<br>Politeknik Negeri Jember.
            </p>
            <div class="flex items-center">
                <img src="{{ asset('assets/img/polije1.png') }}" class="h-12 sm:h-14 w-auto p-1" alt="Polije Logo">
            </div>
        </div>

        {{-- Link Terkait --}}
        <div class="lg:col-span-3 lg:px-8">
            <h4 class="font-bold mb-4 sm:mb-6 text-sm tracking-widest uppercase">LINK TERKAIT</h4>
            <ul class="space-y-3 sm:space-y-4 text-xs text-blue-100 font-medium">
                <li>
                    <a href="https://polije.ac.id/" class="hover:text-white transition-all flex items-center space-x-2">
                        <i class="fas fa-external-link-alt text-[10px] opacity-60"></i>
                        <span>Web POLIJE</span>
                    </a>
                </li>
                <li>
                    <a href="https://drive.google.com/drive/folders/15pi_OutXiL9G8ru9j-5J3dtJu86dt9XU"
                        class="hover:text-white transition-all flex items-center space-x-2">
                        <i class="fas fa-external-link-alt text-[10px] opacity-60"></i>
                        <span>E-Brosur</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Kontak --}}
        <div class="lg:col-span-4 lg:px-4">
            <h4 class="font-bold mb-4 sm:mb-6 text-sm tracking-widest uppercase">KONTAK</h4>
            <ul class="space-y-3 sm:space-y-4 text-xs text-blue-100 font-medium">
                <li class="flex items-start space-x-3">
                    <i class="fas fa-map-marker-alt mt-1 flex-shrink-0"></i>
                    <a href="https://maps.app.goo.gl/uX1R3x7GZ7GZ7GZ7G" target="_blank"
                        class="hover:text-white transition-all leading-relaxed">
                        Jl. Mastrip PO BOX 164, Jember,<br>Jawa Timur, Indonesia
                    </a>
                </li>
                <li class="flex items-center space-x-3">
                    <i class="fas fa-phone-alt flex-shrink-0"></i>
                    <a href="https://wa.me/6285179590160" target="_blank" class="hover:text-white transition-all">
                        +62 851 7959 0160
                    </a>
                </li>
                <li class="flex items-center space-x-3">
                    <i class="fab fa-instagram text-base flex-shrink-0"></i>
                    <a href="https://instagram.com/humaspolije" target="_blank" class="hover:text-white transition-all">
                        @humaspolije
                    </a>
                </li>
                <li class="flex items-center space-x-3">
                    <i class="fas fa-envelope flex-shrink-0"></i>
                    <a href="mailto:politeknik@polije.ac.id" class="hover:text-white transition-all break-all">
                        politeknik@polije.ac.id
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="text-center pt-6 sm:pt-8 text-[10px] font-bold text-blue-400/60 uppercase tracking-widest px-4">
        Copyright &copy; 2026 Arendelle Team
    </div>
</footer>