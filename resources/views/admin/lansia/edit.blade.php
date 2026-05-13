<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            Edit Data Lansia
        </h2>
    </x-slot>

    <div class="p-6 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow-xl rounded-xl border overflow-hidden">

                <!-- HEADER -->
                <div class="bg-yellow-500 text-white p-5">
                    <h3 class="text-lg font-bold">Form Edit Data Lansia</h3>
                    <p class="text-sm opacity-90">Perbarui data dengan benar</p>
                </div>

                <!-- FORM -->
                <form method="POST" action="/admin/lansia/{{ $lansia->id }}" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- IDENTITAS -->
                    <div>
                        <h4 class="font-semibold text-blue-700 mb-3 border-b pb-1">
                            Data Identitas
                        </h4>

                        <div class="grid gap-3">
                            <input type="text" name="nik" value="{{ $lansia->nik }}"
                                class="w-full p-2 border rounded-lg">

                            <input type="text" name="nama" value="{{ $lansia->nama }}"
                                class="w-full p-2 border rounded-lg">

                            <input type="number" name="umur" value="{{ $lansia->umur }}"
                                class="w-full p-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div>
                        <h4 class="font-semibold text-green-700 mb-3 border-b pb-1">
                            Alamat
                        </h4>

                        <input type="text" name="alamat" value="{{ $lansia->alamat }}"
                            class="w-full p-2 border rounded-lg mb-3">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <input type="text" name="provinsi" value="{{ $lansia->provinsi }}"
                                class="p-2 border rounded-lg">

                            <input type="text" name="kabupaten" value="{{ $lansia->kabupaten }}"
                                class="p-2 border rounded-lg">

                            <input type="text" name="kecamatan" value="{{ $lansia->kecamatan }}"
                                class="p-2 border rounded-lg">
                        </div>

                        <input type="text" name="desa" value="{{ $lansia->desa }}"
                            class="w-full mt-3 p-2 border rounded-lg">
                    </div>

                    <!-- KOORDINAT -->
                    <div>
                        <h4 class="font-semibold text-purple-700 mb-3 border-b pb-1">
                            Koordinat Lokasi
                        </h4>

                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" name="latitude" value="{{ $lansia->latitude }}"
                                class="p-2 border rounded-lg">

                            <input type="text" name="longitude" value="{{ $lansia->longitude }}"
                                class="p-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="pt-6 border-t flex justify-end">
                        <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-2 rounded-lg shadow">
                            UPDATE DATA
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>