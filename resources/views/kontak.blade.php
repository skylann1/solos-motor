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

            <button @click="open = !open" class="md:hidden text-gray-800 focus:outline-none"
                aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Menu Navigasi Desktop -->
            <ul class="hidden md:flex space-x-10 font-semibold items-center">
                <li><a href="/" class="hover:text-indigo-500">BERANDA</a></li>
                <li><a href="/informasikami" class="hover:text-indigo-500">INFORMASI KAMI</a></li>
                <li><a href="/kontak" class="hover:text-indigo-500">KONTAK</a></li>
                <li>
                    <a href="{{ route('motor') }}"
                        class="text-white px-5 py-2 bg-indigo-500 rounded-md font-bold hover:bg-indigo-600">Booking
                        now</a>
                </li>
            </ul>
        </div>

        <!-- Menu Mobile -->
        <div :class="{ 'block': open, 'hidden': !open }" class="md:hidden transition-all duration-300 ease-in-out">
            <ul class="flex flex-col space-y-4 px-4 pb-4">
                <li><a href="/"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">BERANDA</a></li>
                <li><a href="/informasikami"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">INFORMASI
                        KAMI</a></li>
                <li><a href="/contact"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:text-indigo-500">KONTAK</a></li>
                <li>
                    <a href="{{ route('motor') }}"
                        class="block text-center text-white px-4 py-2 bg-indigo-500 rounded-md font-bold hover:bg-indigo-600">LOGIN</a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- kontak form --}}
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-12">
        <div class="max-w-6xl w-full grid grid-cols-1 md:grid-cols-2 gap-16 bg-white p-8 rounded-lg shadow-md">
            {{-- Left Side - Form --}}
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Silahkan ajukan pertanyaan anda!</h2>
                <p class="text-gray-600 mb-6">Kami membantu semua pelanggan kami yang membutuhkan layanan.</p>

                {{-- Flash Message --}}
                @if (session('success'))
                    <div class="p-4 mb-4 text-green-800 bg-green-100 rounded-lg shadow">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama depan</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring focus:ring-indigo-200"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama belakang</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring focus:ring-indigo-200"
                                required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No telepon</label>
                            <input type="text" name="no_telepon" value="{{ old('No_telepon') }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring focus:ring-indigo-200"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring focus:ring-indigo-200"
                                required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pesan</label>
                        <textarea name="message" rows="4"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 shadow-sm focus:ring focus:ring-indigo-200"
                            required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md font-semibold hover:bg-indigo-700 transition">
                        Kirim pesan
                    </button>

                    <p class="text-sm text-gray-500 text-center mt-2">
                        Dengan mengirimkan formulir ini, saya menyetujui <a href="#"
                            class="text-indigo-600 underline">kebijakan privasi</a>.
                    </p>
                </form>

            </div>

            {{-- Right Side - Testimonial --}}
            <div class="flex flex-col justify-center items-start space-y-4">
                <div class="flex items-center space-x-2">
                    <svg class="w-6 h-6 text-indigo-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 ..." />
                    </svg>
                    <h3 class="text-indigo-600 font-bold text-lg">SOLO MOTOR</h3>
                </div>
                <p class="text-gray-700 text-lg leading-relaxed">
                    “Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo expedita voluptas culpa sapiente
                    alias
                    molestiae. Numquam corrupti in laborum sed rerum et corporis.”
                </p>
                <div class="flex items-center space-x-4 mt-4">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="CEO"
                        class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="text-sm font-bold text-gray-900">Iman haqiem abdurahim</p>
                        <p class="text-sm text-gray-500">CEO of SOLO MOTOR</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Kami -->
    <section class="py-16 px-4 md:px-12 bg-white">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Kontak kami</h2>
        <p class="text-gray-500 max-w-2xl mb-12">
            Kontak kami untuk pertanyaan, saran, atau bantuan lebih lanjut. Kami siap membantu Anda dengan cepat dan
            efisien.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Office Item --}}
            <div class="border-l-2 border-indigo-600 pl-4">
                <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                <p class="text-gray-500">info@SOLO MOTOR.com</p>
                <p class="text-gray-500">Senin - Jumat, 8:00 - 17:00</p>
            </div>

            <div class="border-l-2 border-indigo-600 pl-4">
                <h3 class="text-lg font-semibold text-gray-900">WhatsApp</h3>
                <p class="text-gray-500">+1 (123) 456-7890</p>
                <p class="text-gray-500">Senin - Jumat, 8:00 - 17:00</p>
            </div>

            <div class="border-l-2 border-indigo-600 pl-4">
                <h3 class="text-lg font-semibold text-gray-900">Instagram</h3>
                <p class="text-gray-500">@solo_motor</p>
                <p class="text-gray-500">Senin - Jumat, 8:00 - 17:00</p>
            </div>

            <div class="border-l-2 border-indigo-600 pl-4">
                <h3 class="text-lg font-semibold text-gray-900">Facebook</h3>
                <p class="text-gray-500">@solo_motor</p>
                <p class="text-gray-500">Senin - Jumat, 8:00 - 17:00</p>
            </div>
        </div>
    </section>


    <!-- Lokasi Bengkel -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col items-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 pb-2 border-b-4 border-indigo-500">Bengkel Solo
                    Motor</h1>
                <h2 class="text-xl md:text-2xl font-light text-gray-700 mt-2">Penunjuk Arah Untuk Ke Bengkel Kami</h2>
            </div>
            <div class="w-full h-96 md:h-[500px] rounded-lg overflow-hidden shadow-lg">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126939.03512935774!2d106.70138833938215!3d-6.151527973700194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3c9fb4d8659%3A0xd12c5ffeaec9f844!2sSolo%20Bintang%20Motor!5e0!3m2!1sid!2sid!4v1732074207245!5m2!1sid!2sid"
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
                                class="w-full p-4 bg-indigo-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Bagaimana cara memesan service?</span>
                                <svg :class="{ 'transform rotate-180': open === 1 }"
                                    class="w-5 h-5 text-white transition-transform" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 1" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Untuk memesan service bengkel online, silakan klik tombol
                                    <b>"Pemesanan/Book Now"</b> di website kami, Lengkapi formulir Motor dan Costumer.
                                </p>
                            </div>
                        </div>
                        <!-- Pertanyaan 2 -->
                        <div class="bg-white rounded-lg shadow">
                            <button @click="open === 2 ? open = null : open = 2"
                                class="w-full p-4 bg-indigo-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Apakah saya perlu mendaftar untuk menggunakan
                                    layanan?</span>
                                <svg :class="{ 'transform rotate-180': open === 2 }"
                                    class="w-5 h-5 text-white transition-transform" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 2" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Tidak, Anda hanya perlu melakukan Pengisian formulir Motor dan
                                    Costumer.</p>
                            </div>
                        </div>
                        <!-- Pertanyaan 3 -->
                        <div class="bg-white rounded-lg shadow">
                            <button @click="open === 3 ? open = null : open = 3"
                                class="w-full p-4 bg-indigo-400 text-left flex justify-between items-center rounded-t-lg focus:outline-none transition">
                                <span class="text-white font-semibold">Berapa lama waktu yang dibutuhkan untuk
                                    perbaikan?</span>
                                <svg :class="{ 'transform rotate-180': open === 3 }"
                                    class="w-5 h-5 text-white transition-transform" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open === 3" x-transition class="p-4 border-t bg-gray-50">
                                <p class="text-gray-700">Waktu perbaikan tergantung pada tingkat kerusakan dan kondisi
                                    seberapa banyak motor yang di kerjakan di bengkel, biasanya 1-3 hari kerja .</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-indigo-500">
        <div class="container mx-auto px-6">
            <p class="text-white text-center font-semibold">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>

</html>
