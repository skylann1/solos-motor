<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite('resources/css/app.css')
    <title>SOLO MOTOR</title>
    <style>
        [x-cloak] {
            display: none;
        }
    </style>
</head>

<body class="font-sans antialiased relative">

    <!-- Navigasi -->
    <nav class=" absolute top-0 w-full z-50" x-data="{ open: false }" x-cloak>
        <div class="container mx-auto px-4 py-4 flex justify-end items-center">
            {{-- <a href="/" class="text-2xl font-bold text-white">SOLO MOTOR</a> --}}

            <button @click="open = !open" class="md:hidden text-white focus:outline-none" aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <ul class="hidden md:flex space-x-10 font-semibold items-center text-white">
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

        <div :class="{ 'block': open, 'hidden': !open }" class="md:hidden transition-all duration-300 ease-in-out">
            <ul class="flex flex-col space-y-4 px-4 pb-4 ">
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

    <header x-data="carousel()" x-init="() => {
        if (!window.alpineInitDone) {
            init();
            window.alpineInitDone = true
        }" class="relative h-screen overflow-hidden">
        <!-- Background Layer -->
        <div x-ref="bg"
            class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-all duration-1000 ease-in-out brightness-50 contrast-125 -z-10">
        </div>

        <!-- Text Content -->
        <div class="w-full h-full flex flex-col items-center relative z-10 justify-center">
            <div
                class="container mx-auto px-6 text-white w-full h-full flex flex-col justify-center items-center text-center">
                <span class="text-4xl md:text-5xl font-bold mb-4 flex opacity-90">Hai <img src="/images/hi.png"
                        alt="efsdf" class="object-cover object-center w-6 mx-2"> selamat datang!</span>
                <p class="text-lg md:text-xl max-w-[420px]">Dengan pengalaman dan keahlian kami, kami siap membantu Anda
                    dalam menjelajahi dunia motor.</p>
                <div class="mt-8">
                    <a href="{{ route('motor') }}"
                        class="text-white px-5 py-2 bg-indigo-500 rounded-md font-bold">Booking now</a>
                </div>
            </div>
        </div>
    </header>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        function carousel() {
            return {
                images: ['/images/mesin1.jpg', '/images/mesin2.jpg'],
                currentIndex: 0,
                init() {
                    this.$refs.bg.style.backgroundImage = `url('${this.images[this.currentIndex]}')`;
                    setInterval(() => {
                        this.currentIndex = (this.currentIndex + 1) % this.images.length;
                        this.$refs.bg.style.backgroundImage = `url('${this.images[this.currentIndex]}')`;
                        console.log(`Background changed to: ${this.images[this.currentIndex]}`);
                    }, 3000);
                }
            };
        }
    </script>

</body>

</html>
