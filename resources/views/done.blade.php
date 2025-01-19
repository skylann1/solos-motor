<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reservasi Berhasil</title>
    @vite('resources/css/app.css')
    <style>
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
    <nav class="bg-orange-600 shadow-lg w-full">
        <div class="container mx-auto px-4 py-4 flex justify-center">
            <h1 class="text-3xl font-bold text-white">Reservasi Berhasil</h1>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white p-8 rounded-xl shadow-xl border-t-4 border-orange-500 w-full max-w-md">
            <h2 class="text-2xl font-bold mb-4 text-orange-600 text-center">Reservasi Anda Telah Berhasil!</h2>
            <p class="text-gray-700 mb-6 text-center">Terima kasih telah melakukan reservasi. Kami akan segera menghubungi Anda untuk proses selanjutnya.</p>
            
            <!-- Tombol Kembali -->
            <div class="flex justify-center">
                <a href="{{ route('index') }}" 
                   class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-6 rounded-lg shadow-lg transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-orange-300"
                   id="backButton"
                   aria-label="Kembali ke Halaman Utama">
                    Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 bg-orange-600 w-full">
        <div class="container mx-auto">
            <p class="text-white text-sm font-semibold text-center">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function () {
            const backButton = document.getElementById('backButton');

            backButton.addEventListener('click', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Anda akan kembali ke halaman utama.",
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Kembali!',
                    cancelButtonText: 'Tunggu Sebentar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('index') }}';
                    }
                });
            });

            // Menghilangkan notifikasi setelah beberapa detik
            const flashMessages = document.querySelectorAll('.flash-message');

            flashMessages.forEach(function(flashMessage) {
                setTimeout(() => {
                    flashMessage.style.opacity = '0'; // Ubah opacity ke 0
                    setTimeout(() => flashMessage.remove(), 500); // Hapus elemen setelah animasi selesai
                }, 5000); // Tampilkan selama 5 detik
            });
        });
    </script>

</body>
</html>
