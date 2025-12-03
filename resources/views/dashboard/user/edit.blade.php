@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6 rounded-xl shadow text-black" style="color:black !important;">


    <h2 class="text-xl font-bold mb-4 text-white">Edit pegawai</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block mb-2 text-white">Nama</label>
        <input type="text" name="name" value="{{ $user->name }}"
               class="w-full border rounded p-2 mb-3 text-black">

        <label class="block mb-2 text-white">Email</label>
        <input type="email" name="email" value="{{ $user->email }}"
               class="w-full border rounded p-2 mb-3 text-black">

        <label class="block mb-2 text-white">Role</label>
        <select name="role" class="w-full border rounded p-2 mb-3 text-black">
            <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            <option value="guru" {{ $user->role=='pegawai'?'selected':'' }}>pegawai</option>
            <option value="siswa" {{ $user->role=='pelanggan'?'selected':'' }}>pelanggan</option>
        </select>

        <label class="block mb-2 text-white">Password (isi jika ingin mengganti)</label>
        <input type="password" name="password"
               class="w-full border rounded p-2 mb-4 text-black">

        <button class="px-4 py-2 bg-blue-600 text-white rounded">
            Update
        </button>
    </form>

</div>
@endsection