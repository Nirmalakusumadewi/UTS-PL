<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            Formulir Data Lansia
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-4xl mx-auto px-4">

            <!-- CARD -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden border">

                <!-- HEADER -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white p-6">
                    <h3 class="text-lg font-bold">Form Input Data Lansia</h3>
                    <p class="text-sm opacity-90">Silakan isi data dengan lengkap dan benar</p>
                </div>

                <!-- FORM -->
                <form action="/admin/lansia" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- IDENTITAS -->
                    <div>
                        <h4 class="font-semibold text-blue-700 mb-3 border-b pb-2">
                            Data Identitas
                        </h4>

                        <div class="grid gap-4">
                            <input type="text" name="nik" placeholder="NIK"
                                class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-400 outline-none">

                            <input type="text" name="nama" placeholder="Nama Lengkap"
                                class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-400 outline-none">

                            <input type="number" name="umur" placeholder="Umur"
                                class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-400 outline-none">
                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div>
                        <h4 class="font-semibold text-green-700 mb-3 border-b pb-2">
                            Alamat
                        </h4>

                        <input type="text" name="alamat" placeholder="Alamat Lengkap"
                            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-green-400 mb-4 outline-none">

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            <select id="provinsi" name="provinsi"
                                class="p-3 border rounded-xl focus:ring-2 focus:ring-green-400 outline-none">
                                <option value="">Pilih Provinsi</option>
                                <option value="NTB">NTB</option>
                            </select>

                            <select id="kabupaten" name="kabupaten"
                                class="p-3 border rounded-xl focus:ring-2 focus:ring-green-400 outline-none"></select>

                            <select id="kecamatan" name="kecamatan"
                                class="p-3 border rounded-xl focus:ring-2 focus:ring-green-400 outline-none"></select>

                        </div>

                        <select id="desa" name="desa"
                            class="w-full mt-4 p-3 border rounded-xl focus:ring-2 focus:ring-green-400 outline-none"></select>
                    </div>

                    <!-- KOORDINAT -->
                    <div>
                        <h4 class="font-semibold text-purple-700 mb-3 border-b pb-2">
                            Koordinat Lokasi
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="latitude"
                                placeholder="Latitude"
                                class="p-3 border rounded-xl focus:ring-2 focus:ring-purple-400 outline-none">

                            <input type="text" name="longitude"
                                placeholder="Longitude"
                                class="p-3 border rounded-xl focus:ring-2 focus:ring-purple-400 outline-none">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl shadow-md transition">
                            💾 SIMPAN DATA
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- SCRIPT (TETAP) -->
    <script>
        const dataWilayah = {
            "NTB": {
                "Lombok Tengah": {
                    "Jonggat": ["Sukarara", "Sukamulia"],
                    "Pringgarata": ["Aik Bual", "Bilelando"]
                },
                "Lombok Barat": {
                    "Gerung": ["Dasan Tapen", "Gapuk"]
                }
            }
        };

        const provinsi = document.getElementById("provinsi");
        const kabupaten = document.getElementById("kabupaten");
        const kecamatan = document.getElementById("kecamatan");
        const desa = document.getElementById("desa");

        provinsi.addEventListener("change", function () {
            kabupaten.innerHTML = "<option>Pilih Kabupaten</option>";
            kecamatan.innerHTML = "";
            desa.innerHTML = "";

            if (dataWilayah[this.value]) {
                Object.keys(dataWilayah[this.value]).forEach(kab => {
                    kabupaten.innerHTML += `<option value="${kab}">${kab}</option>`;
                });
            }
        });

        kabupaten.addEventListener("change", function () {
            kecamatan.innerHTML = "<option>Pilih Kecamatan</option>";
            desa.innerHTML = "";

            const prov = provinsi.value;
            const kab = this.value;

            Object.keys(dataWilayah[prov][kab]).forEach(kec => {
                kecamatan.innerHTML += `<option value="${kec}">${kec}</option>`;
            });
        });

        kecamatan.addEventListener("change", function () {
            desa.innerHTML = "<option>Pilih Desa</option>";

            const prov = provinsi.value;
            const kab = kabupaten.value;
            const kec = this.value;

            dataWilayah[prov][kab][kec].forEach(d => {
                desa.innerHTML += `<option value="${d}">${d}</option>`;
            });
        });
    </script>

</x-app-layout>