<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Motor</title>
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex-grow: 1;
        }
    </style>
</head>

<body class="bg-gray-50 flex flex-col">

    @if (session('success'))
        <div class="text-green-500 bg-green-100 p-3 rounded-md mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="text-red-500 bg-red-100 p-3 rounded-md mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Navigation -->
    <nav class="bg-indigo-600 shadow-lg">
        <div class="container mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center">
            <a href="{{ route('index') }}" class="flex items-center text-white mb-2 sm:mb-0">
                <svg class="w-6 h-6 text-white mr-2" viewBox="0 0 24 24" fill="none" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <span class="text-lg font-bold">Back</span>
            </a>
            <h1 class="text-2xl font-bold text-white">Motor Service Form</h1>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="container mx-auto p-4 md:p-8 max-w-screen-lg">
            <div class="bg-white p-8 rounded-xl shadow-xl border-t-4 border-indigo-500 w-full max-w-4xl">
                <h2 class="text-3xl font-bold mb-6 text-indigo-600">Data Motor</h2>
                <form class="grid grid-cols-1 sm:grid-cols-2 gap-6" method="POST" action="{{ route('motor.store') }}"
                    enctype="multipart/form-data" id="motorForm">
                    @csrf

                    <!-- Plat Nomor -->
                    <div>
                        <label class="block text-gray-800 font-semibold mb-2" for="plat-nomor">Plat Nomor</label>
                        <input
                            class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200"
                            type="text" id="plat-nomor" name="plat_nomor" value="{{ old('plat_nomor') }}"
                            placeholder="Contoh: B 1234 XYZ" required aria-describedby="plat-nomor-error">
                        @error('plat_nomor')
                            <div id="plat-nomor-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nomor STNK -->
                    <div>
                        <label class="block text-gray-800 font-semibold mb-2" for="nip">Nomor STNK</label>
                        <input
                            class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200"
                            type="text" id="nip" name="nip" value="{{ old('nip') }}"
                            placeholder="Masukkan Nomor STNK" required minlength="5" aria-describedby="nip-error">
                        @error('nip')
                            <div id="nip-error" class="text-red-500 text-sm mt-1">Field Nomor STNK harus minimal 5 karakter.
                            </div>
                        @enderror
                    </div>

                    <!-- Tipe Motor -->
                    <div>
                        <label class="block text-gray-800 font-semibold mb-2" for="tipe-motor">Tipe Motor</label>
                        <select id="tipe-motor" name="tipe_motor" required
                            class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200"
                            aria-describedby="tipe-motor-error">
                            <option value="" disabled selected>Pilih tipe motor</option>
                            <option value="Matic" {{ old('tipe_motor') == 'Matic' ? 'selected' : '' }}>Matic</option>
                            <option value="Bebek" {{ old('tipe_motor') == 'Bebek' ? 'selected' : '' }}>Bebek</option>
                            <option value="Sport" {{ old('tipe_motor') == 'Sport' ? 'selected' : '' }}>Sport</option>
                        </select>
                        @error('tipe_motor')
                            <div id="tipe-motor-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Merek Motor -->
                    <div>
                        <label class="block text-gray-800 font-semibold mb-2" for="merek-motor">Merek Motor</label>
                        <select
                            class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200"
                            id="merek-motor" name="merek_motor" required aria-describedby="merek-motor-error">
                            <option value="">-- Pilih Merek --</option>
                            <option value="Yamaha" {{ old('merek_motor') == 'Yamaha' ? 'selected' : '' }}>Yamaha
                            </option>
                            <option value="Honda" {{ old('merek_motor') == 'Honda' ? 'selected' : '' }}>Honda</option>
                            <option value="Suzuki" {{ old('merek_motor') == 'Suzuki' ? 'selected' : '' }}>Suzuki
                            </option>
                            <option value="Kawasaki" {{ old('merek_motor') == 'Kawasaki' ? 'selected' : '' }}>Kawasaki
                            </option>
                            <option value="Vespa" {{ old('merek_motor') == 'Vespa' ? 'selected' : '' }}>Vespa</option>
                        </select>
                        @error('merek_motor')
                            <div id="merek-motor-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tahun Motor -->
                    <div>
                        <label class="block text-gray-800 font-semibold mb-2" for="tahun-motor">Tahun Motor</label>
                        <input
                            class="border border-gray-300 rounded-lg px-4 py-3 w-full focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition duration-200"
                            type="number" id="tahun-motor" name="tahun_motor" value="{{ old('tahun_motor') }}"
                            placeholder="Contoh: 2020" required min="1900" max="{{ date('Y') }}"
                            aria-describedby="tahun-motor-error">
                        @error('tahun_motor')
                            <div id="tahun-motor-error" class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="sm:col-span-2 text-right mt-6">
                        <button type="submit"
                            class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                            id="confirmMotorSubmit" aria-label="Save and Proceed to Next Step">
                            Save & Next
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 bg-indigo-600">
        <div class="container mx-auto">
            <p class="text-white text-center font-bold">© 2024 SOLO MOTOR - All Rights Reserved.</p>
        </div>
    </footer>

    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <!-- Custom Script -->
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const submitButton = document.getElementById('confirmMotorSubmit');
            const motorForm = document.getElementById('motorForm');

            submitButton.addEventListener('click', function(e) {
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
                        motorForm.submit();
                    }
                });
            });

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                });
            @endif
        });
    </script>

</body>

</html>
