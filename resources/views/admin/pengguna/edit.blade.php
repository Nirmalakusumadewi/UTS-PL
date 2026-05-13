<x-app-layout>
<div class="p-6">

    <form method="POST" action="/admin/pengguna/{{ $user->id }}">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $user->name }}" class="border p-2 w-full mb-2">

        <input type="email" name="email" value="{{ $user->email }}" class="border p-2 w-full mb-2">

        <button class="bg-green-600 text-white px-4 py-2">Update</button>

    </form>

</div>
</x-app-layout>