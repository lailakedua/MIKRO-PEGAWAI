@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mt-6">

    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    {{-- ======================= --}}
    {{-- GRAFIK --}}
    {{-- ======================= --}}
    <div class="mt-12 bg-white dark:bg-gray-800 shadow p-6 rounded-xl">
        <h2 class="text-xl font-semibold mb-4">Grafik Statistik Pengguna</h2>
        <canvas id="chartUser"></canvas>
    </div>

    {{-- ========================== --}}
    {{-- MANAGEMEN USER --}}
    {{-- ========================== --}}
    <div class="mt-12">
        <h2 class="text-2xl font-semibold mb-4">Manajemen Pengguna</h2>

        {{-- Search + Filter SERVER-SIDE --}}
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex gap-3 mb-4">
            <input name="search" value="{{ request('search') }}" type="text" placeholder="Cari nama/email..."
                class="w-60 px-3 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600">

            <select name="role"
                class="px-3 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600"
                onchange="this.form.submit()">

                <option value="">Semua Role</option>
                <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                <option value="pegawai" {{ request('role')=='pegawai'?'selected':'' }}>Pegawai</option>
                <option value="pelanggan" {{ request('role')=='pelanggan'?'selected':'' }}>Pelanggan</option>
            </select>

            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Cari</button>
        </form>

        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700">
                + Tambah User
            </a>
        </div>

        {{-- ========================= --}}
        {{-- TABEL USER --}}
        {{-- ========================= --}}
        <table class="w-full border border-gray-700 border-collapse text-center">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="border border-gray-700 px-4 py-3">Nama</th>
                    <th class="border border-gray-700 px-4 py-3">Email</th>
                    <th class="border border-gray-700 px-4 py-3">Role</th>
                    <th class="border border-gray-700 px-4 py-3">Detail</th>
                    <th class="border border-gray-700 px-4 py-3">Ubah Role</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr class="hover:bg-gray-800">
                    <td class="border border-gray-700 px-4 py-3 text-gray-200">{{ $user->name }}</td>
                    <td class="border border-gray-700 px-4 py-3 text-gray-200">{{ $user->email }}</td>
                    <td class="border border-gray-700 px-4 py-3">{{ ucfirst($user->role) }}</td>

                    <td class="border border-gray-700 px-4 py-3">
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Detail
                        </a>
                    </td>

                    <td class="border border-gray-700 px-4 py-3">
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="role" onchange="this.form.submit()"
                                class="px-3 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600">
                                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                                <option value="pegawai" {{ $user->role=='pegawai'?'selected':'' }}>Pegawai</option>
                                <option value="pelanggan" {{ $user->role=='pelanggan'?'selected':'' }}>Pelanggan</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- PAGINATION --}}
        <div class="mt-4 text-white">
            Total: {{ $users->total() }} |
            Page: {{ $users->currentPage() }} dari {{ $users->lastPage() }}
        </div>

        <div class="mt-2">
            {{ $users->appends(request()->query())->links() }}
        </div>

    </div>
</div>

{{-- Chart --}}
<script>
new Chart(document.getElementById('chartUser'), {
    type: 'bar',
    data: {
        labels: ['Admin', 'Pegawai', 'Pelanggan'],
        datasets: [{
            label: 'Jumlah Pengguna',
            data: [
                {{ \App\Models\User::where('role','admin')->count() }},
                {{ \App\Models\User::where('role','pegawai')->count() }},
                {{ \App\Models\User::where('role','pelanggan')->count() }},
            ],
            borderWidth: 1
        }]
    }
});
</script>
@endsection
