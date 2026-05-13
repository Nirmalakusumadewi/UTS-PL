<x-app-layout>
<div class="p-6">

    <form method="POST" action="/admin/pengguna">
        @csrf

        <input type="text" name="name" placeholder="Nama" class="border p-2 w-full mb-2">

        <input type="email" name="email" placeholder="Email" class="border p-2 w-full mb-2">

        <input type="password" name="password" placeholder="Password" class="border p-2 w-full mb-2">

        <button class="bg-blue-600 text-white px-4 py-2">Simpan</button>

    </form>

</div>
</x-app-layout>