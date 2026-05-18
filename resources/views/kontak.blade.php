@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <div class="flex-1 max-w-7xl mx-auto w-full px-6 py-12 flex flex-col md:flex-row items-center md:items-start gap-12">

        <div class="w-full md:w-1/3 flex flex-col items-center md:items-start mt-10 relative z-40" data-aos="fade-right" data-aos-duration="1000">
            <div class="relative w-full h-[320px] md:h-[400px] mb-4 flex justify-center md:justify-start">
                <img src="{{ asset('assets/img/rusa.png') }}"
                    class="absolute z-50 w-auto h-[400px] md:h-[500px] max-w-none transform -translate-y-10 md:-translate-y-16 -translate-x-60 pointer-events-none"
                    alt="Maskot Polije">
            </div>
            <div class="relative z-50 px-4 md:px-0">
                <h2 class="blue-main font-black text-2xl mb-2 text-center md:text-left">SIMPRESMA-POLIJE</h2>
                <p class="text-gray-500 text-sm leading-relaxed max-w-xs font-medium text-center md:text-left">
                    Website Resmi Untuk Pusat Data Prestasi Mahasiswa Politeknik Negeri Jember
                </p>
            </div>
        </div>

        <div class="w-full md:w-2/3 relative z-20">
            <div class="contact-box extend-left p-8 md:p-10 mb-5 bg-white relative z-20" data-aos="fade-up" data-aos-duration="1000">
                <h1 class="blue-main text-3xl md:text-4xl pl-10 font-black mb-2 leading-tight">Layanan Aspirasi dan Masukan Berharga</h1>
                <p class="blue-main font-bold text-lg mb-8 pl-10">Sampaikan aspirasi Anda langsung kepada admin SIMPRESMA-POLIJE</p>
                
                <div class="flex flex-wrap gap-4 relative z-50 pl-10">
                    <a href="https://wa.me/6285179590160" target="_blank"
                        class="bg-blue-main text-white px-8 py-3 rounded-lg font-bold text-sm hover:opacity-90 transition shadow-md inline-block">WhatsApp</a>
                    <a href="mailto:humas@polije.ac.id"
                        class="bg-blue-main text-white px-8 py-3 rounded-lg font-bold text-sm hover:opacity-90 transition shadow-md inline-block">Email</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-8 relative z-20">
                <div data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <h3 class="blue-main font-black text-2xl mb-5">Media Sosial</h3>
                    <ul class="space-y-4">
                        {{-- Instagram --}}
                        <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                            <a href="https://instagram.com/humaspolije" target="_blank"
                                class="flex items-center space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shadow-sm group-hover:bg-gradient-to-br group-hover:from-purple-500 group-hover:via-pink-500 group-hover:to-orange-400 transition-all duration-300">
                                    <svg class="w-5 h-5 text-pink-600 group-hover:text-white transition-colors duration-300"
                                        viewBox="0 0 448 512" fill="currentColor">
                                        <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                                    </svg>
                                </div>
                                <span class="blue-main font-bold text-lg group-hover:underline">@humaspolije</span>
                            </a>
                        </li>

                        {{-- YouTube --}}
                        <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                            <a href="https://youtube.com/@polijesip" target="_blank"
                                class="flex items-center space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shadow-sm group-hover:bg-red-600 transition-all duration-300">
                                    <svg class="w-5 h-5 text-red-600 group-hover:text-white transition-colors duration-300"
                                        viewBox="0 0 576 512" fill="currentColor">
                                        <path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z" />
                                    </svg>
                                </div>
                                <span class="blue-main font-bold text-lg group-hover:underline">POLIJE SIP</span>
                            </a>
                        </li>

                        {{-- TikTok --}}
                        <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="500">
                            <a href="https://tiktok.com/@polijesip" target="_blank"
                                class="flex items-center space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shadow-sm group-hover:bg-black transition-all duration-300">
                                    <svg class="w-5 h-5 text-black group-hover:text-white transition-colors duration-300"
                                        viewBox="0 0 448 512" fill="currentColor">
                                        <path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z" />
                                    </svg>
                                </div>
                                <span class="blue-main font-bold text-lg group-hover:underline">@polijesip</span>
                            </a>
                        </li>

                        {{-- Facebook --}}
                        <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="600">
                            <a href="https://facebook.com/polijesip" target="_blank"
                                class="flex items-center space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shadow-sm group-hover:bg-blue-700 transition-all duration-300">
                                    <svg class="w-5 h-5 text-blue-700 group-hover:text-white transition-colors duration-300"
                                        viewBox="0 0 320 512" fill="currentColor">
                                        <path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z" />
                                    </svg>
                                </div>
                                <span class="blue-main font-bold text-lg group-hover:underline">Politeknik Negeri Jember</span>
                            </a>
                        </li>

                        {{-- X / Twitter --}}
                        <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="700">
                            <a href="https://x.com/humaspolije" target="_blank" class="flex items-center space-x-4 group">
                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center shadow-sm group-hover:bg-black transition-all duration-300">
                                    <svg class="w-5 h-5 text-black group-hover:text-white transition-colors duration-300"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                </div>
                                <span class="blue-main font-bold text-lg group-hover:underline">@humaspolije</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Location Map --}}
                <div class="flex flex-col" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    <h3 class="blue-main font-black text-2xl mb-5">Lokasi Kami</h3>
                    <div class="w-full h-72 rounded-3xl overflow-hidden border border-gray-200 shadow-xl isolation-auto">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.423502102476!2d113.71961917500854!3d-8.159955491870535!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd695b617d8f623%3A0x1d30205c083bc92c!2sPoliteknik%20Negeri%20Jember!5e0!3m2!1sid!2sid!4v1713250000000!5m2!1sid!2sid"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            class="w-full h-72 rounded-3xl" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection