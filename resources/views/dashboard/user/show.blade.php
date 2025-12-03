@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-gray p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Detail User</h2>

    <p><strong>Nama:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ $user->role }}</p>

    <div class="mt-4 flex gap-3">
        <a href="{{ route('admin.users.edit', $user->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">
            Edit
        </a>

        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus user ini?')" 
                class="px-4 py-2 bg-red-600 text-white rounded">Hapus</button>
        </form>
    </div>

</div>
@endsection