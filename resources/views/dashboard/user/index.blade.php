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

        {{-- Search + Filter --}}
        <div class="flex gap-3 mb-4">
            <input id="searchInput" type="text" placeholder="Cari nama/email..."
                class="w-60 px-3 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600">

            <select id="filterRole"
                class="px-3 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600">
                <option value="">Semua Role</option>
                <option value="admin">Admin</option>
                <option value="pegawai">pegawai</option>
                <option value="pelanggan">pelanggan</option>
            </select>
        </div>

        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700">
                + Tambah User
            </a>
        </div>

        {{-- ========================= --}}
        {{-- TABEL USER --}}
        {{-- ========================= --}}
        <table id="userTable" class="w-full border border-gray-700 border-collapse text-center">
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
                                <option value="pegawai" {{ $user->role=='pegawai'?'selected':'' }}>pegawai</option>
                                <option value="pelanggan" {{ $user->role=='pelanggan'?'selected':'' }}>pelanggan</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

    </div>
</div>

{{-- ======================= --}}
{{-- CHART JS --}}
{{-- ======================= --}}
<script>
new Chart(document.getElementById('chartUser'), {
    type: 'bar',
    data: {
        labels: ['Admin', 'pegawai', 'pelanggan'],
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

{-- ======================= --}}
{{-- SEARCH + FILTER --}}
{{-- ======================= --}}
<script>
const searchInput = document.getElementById('searchInput');
const filterRole = document.getElementById('filterRole');
const rows = document.querySelectorAll('#userTable tbody tr');
{
function filterTable() {
    const search = searchInput.value.toLowerCase();
    const role = filterRole.value.toLowerCase();

    rows.forEach(row => {
        const name = row.children[0].textContent.toLowerCase();
        const email = row.children[1].textContent.toLowerCase();
        const userRole = row.children[2].textContent.toLowerCase();

        const matchSearch = name.includes(search) || email.includes(search);
        const matchRole = role === '' || userRole === role;

        row.style.display = (matchSearch && matchRole) ? '' : 'none';
    });
}

searchInput.addEventListener('keyup', filterTable);
filterRole.addEventListener('change', filterTable);
</script>

@endsection
