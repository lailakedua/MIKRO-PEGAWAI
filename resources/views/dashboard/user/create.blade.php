@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h2 class="text-2xl font-bold mb-6">Tambah pegawai Baru</h2>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4 bg-gray-800 p-6 rounded-lg">
        @csrf

        <div>
            <label class="block text-gray-300">Nama</label>
            <input type="text" name="name" class="w-full p-2 rounded bg-gray-700 text-white" required>
        </div>

        <div>
            <label class="block text-gray-300">Email</label>
            <input type="email" name="email" class="w-full p-2 rounded bg-gray-700 text-white" required>
        </div>

        <div>
            <label class="block text-gray-300">Role</label>
            <select name="role" class="w-full p-2 rounded bg-gray-700 text-white" required>
                <option value="admin">Admin</option>
                <option value="pegawai">pegawai</option>
                <option value="pelanggan">pelanggan</option>
            </select>
        </div>

        <div>
            <label class="block text-gray-300">Password</label>
            <input type="password" name="password" class="w-full p-2 rounded bg-gray-700 text-white" required>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Simpan User
        </button>

    </form>

</div>
@endsection