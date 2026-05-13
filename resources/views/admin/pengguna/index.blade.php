<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Data Pengguna</h2>
    </x-slot>

    <div class="p-6">

        <a href="/admin/pengguna/create" class="bg-green-600 text-white px-3 py-2 rounded">
            + Tambah Pengguna
        </a>

        <table class="w-full border mt-4">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Email</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $u)
                <tr>
                    <td class="p-2 border">{{ $u->name }}</td>
                    <td class="p-2 border">{{ $u->email }}</td>

                    <td class="p-2 border space-x-2">

                        <a href="/admin/pengguna/{{ $u->id }}/edit"
                           class="text-green-600">Edit</a>

                        <form action="/admin/pengguna/{{ $u->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>