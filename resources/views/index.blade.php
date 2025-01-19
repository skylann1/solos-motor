<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>SOLO MOTOR</title>
    <style>
        [x-cloak] {
            display: none;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <!-- Navigasi -->
    <nav class="border-b" x-data="{ open: false }" x-cloak>
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800">SOLO MOTOR</a>
            
            <button @click="open = !open" class="md:hidden text-gray-800 focus:outline-none" aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            
            <!-- Menu Navigasi Desktop -->
            <ul class="hidden md:flex space-x-10 font-semibold items-center">
                <li><a href="/" class="hover:text-orange-500">BERANDA</a></li>
                <li><a href="#informasikami" class="hover:text-orange-500">INFORMASI KAMI</a></li>
                <li><a href="/contact" class="hover:text-orange-500">KONTAK</a></li>
                <li>
                    <a href="{{ route('motor') }}"
                        class="text-white px-5 py-2 bg-orange-500 rounded-md font-bold hover:bg-orange-600">BOOK
                        NOW</a>
                </li>
            </ul>
        </div>
        
        <!-- Menu Mobile -->
        <div :class="{'block': open, 'hidden': !open}" class="md:hidden transition-all duration-300 ease-in-out">
            <ul class="flex flex-col space-y-4 px-4 pb-4">
                <li><a href="/" class="block px-3 py-2 rounded-md text-base font-medium hover:text-orange-500">BERANDA</a></li>
                <li><a href="#informasikami" class="block px-3 py-2 rounded-md text-base font-medium hover:text-orange-500">INFORMASI KAMI</a></li>
                <li><a href="/contact" class="block px-3 py-2 rounded-md text-base font-medium hover:text-orange-500">KONTAK</a></li>
                <li>
                    <a href="{{ route('motor') }}"
                        class="block text-center text-white px-4 py-2 bg-orange-500 rounded-md font-bold hover:bg-orange-600">BOOK
                        NOW</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-gray-50">
        <div class="container mx-auto flex flex-col lg:flex-row items-center py-16 px-6">
            <div class="w-full lg:w-1/2 flex flex-col justify-center space-y-6">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800">Solusi Praktis untuk Servis Kendaraan Anda</h1>
                <p class="text-lg text-gray-600">Dengan pengalaman dan keahlian, kami memberikan layanan perawatan dan perbaikan yang tepat sasaran, cepat, dan berkualitas. Tunggu di rumah, kami yang datang. Segera jadwalkan servis kendaraan Anda.</p>
                <div class="flex justify-start">
                    <a href="{{ route('motor') }}"
                        class="inline-block text-white font-semibold px-6 py-3 bg-orange-500 rounded-md hover:bg-orange-600 transition">PESAN SEKARANG</a>
                </div>
            </div>
            <div class="w-full lg:w-1/2 mt-10 lg:mt-0 flex justify-center">
                <div class="w-80 h-80 border-2 border-cyan-600 flex items-center justify-center bg-orange-400 rounded-lg shadow-lg">
                    <img src="images/bengkel-online.png" alt="Bengkel Online" class="w-64 h-auto">
                </div>
            </div>
        </div>
    </header>
    

    <!-- Mengapa Kami -->
    <section id="informasikami" class="py-12 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl text-center font-bold text-gray-800 mb-8">Mengapa Memilih Kami?</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-orange-400 text-white rounded-lg shadow-lg p-6 flex flex-col items-center hover:shadow-xl transition-shadow">
                    <img src="images/mechanic.svg" alt="Mekanik Berpengalaman" class="w-20 h-20 mb-4">
                    <h3 class="text-xl font-semibold mb-2">Mekanik Berpengalaman</h3>
                    <p class="text-center">Mekanik kami berpengalaman dalam memperbaiki mobil dari berbagai merek.</p>
                </div>
                <div class="bg-orange-400 text-white rounded-lg shadow-lg p-6 flex flex-col items-center hover:shadow-xl transition-shadow">
                    <img src="images/booking.svg" alt="Pemesan Online" class="w-20 h-20 mb-4">
                    <h3 class="text-xl font-semibold mb-2">Pemesan Online</h3>
                    <p class="text-center">Mudah membuat janji perbaikan melalui website tanpa harus datang ke bengkel secara langsung.</p>
                </div>
                <div class="bg-orange-400 text-white rounded-lg shadow-lg p-6 flex flex-col items-center hover:shadow-xl transition-shadow">
                    <img src="images/low-price.svg" alt="Biaya Terjangkau" class="w-20 h-20 mb-4">
                    <h3 class="text-xl font-semibold mb-2">Biaya Terjangkau</h3>
                    <p class="text-center">Biaya servis terjangkau dengan kualitas layanan terbaik dari kami.</p>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-6 mt-12">
            <h2 class="text-3xl text-center font-bold text-gray-800 mb-6">Tentang Kami</h2>
            <div class="w-full md:w-3/4 lg:w-2/3 mx-auto">
                <p class="text-center text-gray-700 leading-relaxed">
                    Solo Motor adalah bengkel reparasi motor yang menyediakan layanan perbaikan lengkap, mulai dari perbaikan ringan, sedang, hingga kerusakan berat. Kami berkomitmen untuk memberikan hasil perbaikan berkualitas tinggi dengan dukungan tim profesional dan berpengalaman.

                    Dengan fokus pada kualitas dan kepuasan pelanggan, Solo Motor selalu mengutamakan komunikasi yang baik untuk memastikan setiap kebutuhan pelanggan terpenuhi. Selain itu, kami bertekad menciptakan nilai tambah bagi pemilik kendaraan, karyawan, dan pelanggan melalui layanan yang andal dan transparan.

                    Kami hadir sebagai mitra terpercaya untuk merawat dan memperbaiki kendaraan Anda, memastikan performa motor tetap optimal di setiap tahap layanan. Percayakan motor Anda kepada Solo Motor, karena kepuasan pelanggan adalah prioritas utama kami.
                </p>
            </div>
        </section>

        
    <!-- Galeri-->
    <section class="py-12 bg-gray-100" x-data="{ open: false, currentImage: '' }">
        <div class="container mx-auto px-6">
            <div class="text-center pb-6">
                <h2 class="text-3xl font-bold inline-block">Gallery</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 1" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 2" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 3" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 4" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 5" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
                <div class="px-2">
                    <img src="images/slider1.jpg" alt="Gallery Image 6" class="rounded-lg w-full h-64 object-cover shadow-md cursor-pointer" @click="open = true; currentImage='images/slider1.jpg'">
                </div>
            </div>
        </div>

        <div x-show="open" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50" @click.away="open = false" x-transition>
            <div class="relative">
                <img :src="currentImage" alt="Enlarged Image" class="max-w-3xl max-h-full rounded-lg">
                <button @click="open = false" class="absolute top-5 right-5 text-white text-3xl">&times;</button>
            </div>
        </div>
    </section>

    <!-- Lokasi Bengkel -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col items-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 pb-2 border-b-4 border-orange-500">Bengkel Solo Motor</h1>
                <h2 class="text-xl md:text-2xl font-light text-gray-700 mt-2">Penunjuk Arah Untuk Ke Bengkel Kami</h2>
            </div>
            <div class="w-full h-96 md:h-[500px] rounded-lg overflow-hidden shadow-lg">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126939.03512935774!2d106.70138833938215!3d-6.151527973700194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3c9fb4d8659%3A0xd12c5ffeaec9f844!2sSolo%20Bintang%20Motor!5e0!3m2!1sid!2sid!4v1732074207245!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row">
                <div class="w-full lg:w-1/2 flex justify-center items-center mb-8 lg:mb-0">
                    <p class="text-2xl font-bold text-gray-800">Pertanyaan yang Sering Diajukan:</p>
                </div>
                <div class="w-full lg:w-1/2 overflow-y-auto px-4">
                    <div x-data="{ open: null }" class="space-y-4">
                        <!-- Pertanyaan 1 -->
                        <div class="bg-white rounded-lg shadow">
                            <button @click="open === 1 ? open = null : open = 1"
                                class="w-full p-4 bg-orange-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Bagaimana cara memesan service?</span>
                                <svg :class="{ 'transform rotate-180': open === 1 }" class="w-5 h-5 text-white transition-transform"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 1" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Untuk memesan service bengkel online, silakan klik tombol <b>"Pemesanan/Book Now"</b> di website kami, Lengkapi formulir Motor dan Costumer.</p>
                            </div>
                        </div>
                        <!-- Pertanyaan 2 -->
                        <div class="bg-white rounded-lg shadow">
                            <button @click="open === 2 ? open = null : open = 2"
                                class="w-full p-4 bg-orange-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Apakah saya perlu mendaftar untuk menggunakan layanan?</span>
                                <svg :class="{ 'transform rotate-180': open === 2 }" class="w-5 h-5 text-white transition-transform"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 2" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Tidak, Anda hanya perlu melakukan Pengisian formulir Motor dan Costumer.</p>
                            </div>
                        </div>
                        <!-- Pertanyaan 3 -->
                        <div class="bg-white rounded-lg shadow">
                            <button @click="open === 3 ? open = null : open = 3"
                                class="w-full p-4 bg-orange-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Berapa lama waktu yang dibutuhkan untuk perbaikan?</span>
                                <svg :class="{ 'transform rotate-180': open === 3 }" class="w-5 h-5 text-white transition-transform"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 3" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Waktu perbaikan tergantung pada tingkat kerusakan dan kondisi seberapa banyak motor yang di kerjakan di bengkel, biasanya 1-3 hari kerja .</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-orange-500">
        <div class="container mx-auto px-6">
            <p class="text-white text-center font-semibold">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>

</html>
