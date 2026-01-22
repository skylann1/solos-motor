<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none;
        }

        .flash-message {
            z-index: 9999; 
            opacity: 1; 
            transition: opacity 0.5s ease-in-out; 
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Notifikasi Mengambang (Floating Notifications) -->
    @if(session('success'))
    <div class="fixed top-5 right-5 bg-green-100 text-green-700 px-4 py-3 rounded-lg shadow-lg flash-message">
        {{ session('success') }}
    </div>
    @endif

    <!-- Header -->
    <nav class="bg-indigo-600 shadow-lg">
        <div class="container mx-auto px-4 py-4 flex justify-center">
            <h1 class="text-2xl font-bold text-white">Data Pelanggan</h1>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow container mx-auto p-4 md:p-8 flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl shadow-xl border-t-4 border-indigo-500 w-full max-w-4xl">
            <h2 class="text-3xl font-bold mb-6 text-indigo-600">Data Pelanggan</h2>
            <form action="{{ route('costumer.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6" id="pelangganForm">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block text-gray-800 font-semibold mb-2" for="nama">Nama</label>
                    <input 
                        class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200" 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        placeholder="Masukkan nama" 
                        required
                        aria-describedby="nama-error"
                    >
                    @error('nama')
                        <div id="nama-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- No STNK -->
                {{-- <div>
                    <label class="block text-gray-800 font-semibold mb-2" for="nip">No STNK</label>
                    <input 
                        class="border border-gray-300 rounded-lg px-4 py-3 w-full bg-gray-100 cursor-not-allowed" 
                        type="text" 
                        id="nip" 
                        name="nip" 
                        value="{{ session('nip') }}" 
                        placeholder="Masukkan NIP" 
                        readonly
                        aria-describedby="nip-error"
                    >
                    @error('nip')
                        <div id="nip-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div> --}}

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-gray-800 font-semibold mb-2" for="alamat">Alamat</label>
                    <textarea 
                        class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200" 
                        id="alamat" 
                        name="alamat" 
                        rows="4" 
                        placeholder="Masukkan alamat lengkap" 
                        required
                        aria-describedby="alamat-error"
                    ></textarea>
                    @error('alamat')
                        <div id="alamat-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- No Telepon -->
                <div>
                    <label class="block text-gray-800 font-semibold mb-2" for="telepon">No. Telepon</label>
                    <input 
                        class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200" 
                        type="tel" 
                        id="telepon" 
                        name="telepon" 
                        placeholder="Masukkan nomor telepon" 
                        required
                        aria-describedby="telepon-error"
                    >
                    @error('telepon')
                        <div id="telepon-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-800 font-semibold mb-2" for="email">Email</label>
                    <input 
                        class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200" 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email" 
                        required
                        aria-describedby="email-error"
                    >
                    @error('email')
                        <div id="email-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Cancel dan Submit -->
                <div class="md:col-span-2 flex justify-end space-x-4 mt-6">
                    <!-- Tombol Cancel -->
                    <a href="{{ route('index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200">
                        Cancel
                    </a>
                    <!-- Tombol Save & Send -->
                    <button 
                        type="submit" 
                        class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-300" 
                        id="confirmPelangganSubmit"
                        aria-label="Save and Send Data Pelanggan"
                    >
                        Save & Send
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 bg-indigo-600">
        <div class="container mx-auto">
            <p class="text-white text-center font-bold">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Alpine.js (Sudah termasuk 'x-cloak' handling) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    <!-- Owl Carousel JS -->
    <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js" defer></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function () {

            const flashMessages = document.querySelectorAll('.flash-message');

            flashMessages.forEach(function(flashMessage) {
                setTimeout(() => {
                    flashMessage.style.opacity = '0'; // Ubah opacity ke 0
                    setTimeout(() => flashMessage.remove(), 500); // Hapus elemen setelah animasi selesai
                }, 5000); // Tampilkan selama 5 detik
            });

            const submitButton = document.getElementById('confirmPelangganSubmit');
            const pelangganForm = document.getElementById('pelangganForm');

            submitButton.addEventListener('click', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah data sudah benar?',
                    text: "Pastikan semua data sudah sesuai sebelum melanjutkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Cek Lagi'
                }).then((result) => {
                    if (result.isConfirmed) {
                        pelangganForm.submit();
                    }
                });
            });
        });
    </script>

</body>
</html>
