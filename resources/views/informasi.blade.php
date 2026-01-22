<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Informasi Kami - SOLO MOTOR</title>
    <style>
        [x-cloak] {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans antialiased">

    <nav class="border-b" x-data="{ open: false }" x-cloak>
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-gray-800">SOLO MOTOR</a>

            <button @click="open = !open" class="md:hidden text-gray-800 focus:outline-none"
                aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <ul class="hidden md:flex space-x-10 font-semibold items-center">
                <li><a href="/" class="hover:text-indigo-500">BERANDA</a></li>
                <li><a href="#informasikami" class="hover:text-indigo-500">INFORMASI KAMI</a></li>
                <li><a href="/kontak" class="hover:text-indigo-500">KONTAK</a></li>
                <li>
                    <a href="{{ route('motor') }}"
                        class="text-white px-5 py-2 bg-indigo-500 rounded-md font-bold hover:bg-indigo-600">Booking
                        now</a>
                </li>
            </ul>
        </div>

        <div :class="{ 'block': open, 'hidden': !open }" class="md:hidden transition-all duration-300 ease-in-out">
            <ul class="flex flex-col space-y-4 px-4 pb-4">
                <li><a href="/"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">BERANDA</a></li>
                <li><a href="#informasikami"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">INFORMASI
                        KAMI</a></li>
                <li><a href="/kontak"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">KONTAK</a></li>
                {{-- <li>
                    <a href="#"
                        class="block text-center text-white px-4 py-2 bg-indigo-500 rounded-md font-bold hover:bg-indigo-600">LOGIN</a>
                </li> --}}
            </ul>
        </div>
    </nav>

    <section class="bg-gray-100 py-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight">Tentang SOLO MOTOR</h1>
            <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">Kami adalah bengkel motor terpercaya yang
                berdedikasi untuk memberikan layanan terbaik bagi kendaraan Anda. Pelajari lebih lanjut tentang sejarah,
                misi, dan tim kami.</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <img src="{{ asset('images/slider1.jpg') }}" alt="Sejarah SOLO MOTOR" class="rounded-lg shadow-lg">
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Sejarah Kami</h2>
                    <p class="text-gray-700 leading-relaxed mb-4">Berdiri sejak tahun 2010, SOLO MOTOR berawal dari
                        sebuah bengkel kecil di pinggir kota. Dengan semangat dan dedikasi untuk memberikan pelayanan
                        terbaik, kami terus berkembang dan menjadi salah satu bengkel rujukan utama di wilayah ini.</p>
                    <p class="text-gray-700 leading-relaxed">Kami percaya bahwa setiap kendaraan berhak mendapatkan
                        perawatan terbaik, dan kami bangga dapat menjadi bagian dari perjalanan Anda di jalan raya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-indigo-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-center md:text-left">
                    <h3 class="text-2xl font-bold text-indigo-600 mb-2">Visi Kami</h3>
                    <p class="text-gray-700">Menjadi bengkel motor pilihan utama yang dikenal karena kualitas,
                        integritas, dan inovasi dalam setiap layanan yang kami berikan.</p>
                </div>
                <div class="text-center md:text-left">
                    <h3 class="text-2xl font-bold text-indigo-600 mb-2">Misi Kami</h3>
                    <p class="text-gray-700">Memberikan solusi perawatan motor yang komprehensif, efisien, dan
                        terjangkau, serta membangun hubungan jangka panjang dengan pelanggan berdasarkan kepercayaan dan
                        kepuasan.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="informasikami" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Tim Profesional Kami</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Anggota Tim 1"
                        class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold text-gray-800">Budi Santoso</h3>
                    <p class="text-indigo-500 font-semibold">Kepala Mekanik</p>
                    <p class="text-gray-600 mt-2">Dengan pengalaman lebih dari 15 tahun, Budi adalah ahli dalam
                        menangani berbagai jenis kerusakan motor.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Anggota Tim 2"
                        class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold text-gray-800">Citra Lestari</h3>
                    <p class="text-indigo-500 font-semibold">Spesialis Kelistrikan</p>
                    <p class="text-gray-600 mt-2">Ahli dalam sistem kelistrikan motor modern, memastikan semua komponen
                        elektronik berfungsi sempurna.</p>
                </div>
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <img src="https://randomuser.me/api/portraits/men/3.jpg" alt="Anggota Tim 3"
                        class="w-24 h-24 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold text-gray-800">Agus Setiawan</h3>
                    <p class="text-indigo-500 font-semibold">Mekanik Senior</p>
                    <p class="text-gray-600 mt-2">Berpengalaman dalam perbaikan mesin dan transmisi, selalu memberikan
                        hasil kerja yang presisi.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">Mengapa Memilih Kami?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-indigo-600 mb-2">Layanan Profesional</h3>
                    <p class="text-gray-700">Tim kami terdiri dari mekanik berpengalaman dan bersertifikat yang siap
                        memberikan layanan terbaik.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-indigo-600 mb-2">Suku Cadang Asli</h3>
                    <p class="text-gray-700">Kami hanya menggunakan suku cadang asli dan berkualitas untuk memastikan
                        performa motor Anda tetap optimal.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-indigo-600 mb-2">Harga Terjangkau</h3>
                    <p class="text-gray-700">Kami menawarkan harga yang kompetitif tanpa mengurangi kualitas layanan
                        yang kami berikan.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-6 bg-indigo-500">
        <div class="container mx-auto px-6">
            <p class="text-white text-center font-semibold">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>

</html>
