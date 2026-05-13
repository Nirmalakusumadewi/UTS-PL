<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Peran & Izin
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- CARD INFO UTAMA -->
        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">

            <h3 class="text-xl font-bold text-gray-800 mb-2">
                Halaman Peran & Izin
            </h3>

            <p class="text-gray-600 leading-relaxed">
                Halaman ini digunakan untuk mengatur role pengguna seperti Admin, Petugas, dan User.
                Saat ini masih tahap awal dan akan dikembangkan menjadi sistem permission yang lebih lengkap.
            </p>

        </div>

        <!-- ROLE CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- ADMIN -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 shadow-sm hover:shadow-md transition">
                <h4 class="text-lg font-bold text-blue-700 mb-1">Admin</h4>
                <p class="text-sm text-gray-700">
                    Akses penuh sistem: kelola lansia, pengguna, dan pengaturan.
                </p>
            </div>

            <!-- PETUGAS -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-5 shadow-sm hover:shadow-md transition">
                <h4 class="text-lg font-bold text-green-700 mb-1">Petugas</h4>
                <p class="text-sm text-gray-700">
                    Mengelola data lansia dan verifikasi data lapangan.
                </p>
            </div>

            <!-- USER -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5 shadow-sm hover:shadow-md transition">
                <h4 class="text-lg font-bold text-yellow-700 mb-1">User</h4>
                <p class="text-sm text-gray-700">
                    Input data lansia dan melihat status pengajuan.
                </p>
            </div>

        </div>

    </div>
</x-app-layout>