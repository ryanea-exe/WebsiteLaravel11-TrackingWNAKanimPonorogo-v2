@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold text-purple-700">
        Data WNA
    </h1>

    <div class="flex gap-2">
        <button onclick="openImportModal()"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
            Import Excel
        </button>

        <button onclick="openModal()"
            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
            + Tambah WNA
        </button>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">No</th>
                <th class="p-3">Paspor</th>
                <th class="p-3">Nama</th>
                <th class="p-3">Jenis Kelamin</th>
                <th class="p-3">Kewarganegaraan</th>
                <th class="p-3">Kabupaten</th>
            </tr>
        </thead>
        <tbody>
            @foreach($wna as $item)
            <tr class="border-t">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $item->no_paspor }}</td>
                <td class="p-3">{{ $item->nama_lengkap }}</td>
                <td class="p-3">{{ $item->jenis_kelamin }}</td>
                <td class="p-3">{{ $item->kewarganegaraan }}</td>
                <td class="p-3">{{ $item->kabupaten }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- MODAL IMPORT -->
<div id="importModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
    <div class="bg-white rounded-xl w-full max-w-md p-6">

        <h2 class="text-lg font-semibold mb-4 text-green-700">
            Import Data WNA (Excel)
        </h2>

        <form action="{{ route('wna.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="file" name="file"
                class="w-full border p-2 rounded mb-4"
                accept=".xls,.xlsx" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeImportModal()"
                    class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button class="px-4 py-2 bg-green-600 text-white rounded">
                    Import
                </button>
            </div>

        </form>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
    <div class="bg-white rounded-xl w-full max-w-lg p-6">

        <h2 class="text-lg font-semibold mb-4 text-purple-700">
            Tambah Data WNA
        </h2>

        <form action="{{ route('wna.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-3">

                <input type="text" name="no_paspor" placeholder="No Paspor"
                    class="border p-2 rounded col-span-2" required>

                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                    class="border p-2 rounded col-span-2" required>

                <select name="jenis_kelamin" class="border p-2 rounded col-span-2">
                    <option value="">Jenis Kelamin</option>
                    <option>Laki-Laki</option>
                    <option>Perempuan</option>
                </select>

                <input type="text" name="kewarganegaraan" placeholder="Kewarganegaraan"
                    class="border p-2 rounded col-span-2">

                <select name="kabupaten" class="border p-2 rounded col-span-2">
                    <option value="">Kabupaten</option>
                    <option>Ponorogo</option>
                    <option>Trenggalek</option>
                    <option>Pacitan</option>
                </select>

            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded">
                    Batal
                </button>
                <button class="px-4 py-2 bg-purple-600 text-white rounded">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
}

function openImportModal() {
    document.getElementById('importModal').classList.remove('hidden');
    document.getElementById('importModal').classList.add('flex');
}

function closeImportModal() {
    document.getElementById('importModal').classList.add('hidden');
    document.getElementById('importModal').classList.remove('flex');
}
</script>

@endsection