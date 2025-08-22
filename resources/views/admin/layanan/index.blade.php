@extends('layout.admin')
@section('content')
    <h3>Layanan</h3>
    <a href="{{ route('layanan.create') }}" class="tombol"><i class="fa-solid fa-plus"></i> Tambah</a>

    <!-- Form Filter dan Search -->
    <form method="GET" action="{{ route('layanan.index') }}" style="margin-bottom: 20px;">
        <select name="bidang_id">
            <option value="">-- Semua Bidang --</option>
            @foreach($allbidang as $bidang)
                <option value="{{ $bidang->id }}" {{ request('bidang_id') == $bidang->id ? 'selected' : '' }}>
                    {{ $bidang->nama_bidang }}
                </option>
            @endforeach
        </select>

        <input type="text" name="search" placeholder="Cari layanan..." value="{{ request('search') }}" />

        <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <a href="{{ route('layanan.index') }}" class="tombol">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Layanan</th>
                <th>Nama Bidang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alllayanan as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>Layanan {{ $r->nama_layanan }}</td>
                    <td>Bidang {{ $r->bidang->nama_bidang }}</td>
                    <td>
                        <form action="{{ route('layanan.destroy', $r->id) }}" method="POST">
                            <a href="{{ route('layanan.show', $r->id) }}" class="tombol"><i class="fa-solid fa-circle-info"></i>
                                Detail</a>
                            <a href="{{ route('layanan.edit', $r->id) }}" class="tombol"><i
                                    class="fa-solid fa-pen-to-square"></i> Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')"><i
                                    class="fa-solid fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection