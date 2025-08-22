@extends('layout.admin')
@section('content')

    <h3>FAQ</h3>
    <a href="{{ route('faq.create') }}" class="tombol"><i class="fa-solid fa-plus"></i> Tambah</a>

    <!-- Form Searching -->
    <form method="GET" action="{{ route('faq.index') }}" style="margin: 15px 0;">
        <input type="text" name="search" placeholder="Cari layanan, bidang, atau pertanyaan" value="{{ request('search') }}"
            style="padding:5px; width:300px;">
        <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <a href="{{ route('faq.index') }}" class="tombol">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Layanan</th>
                <th>Nama Bidang</th>
                <th>Question</th>
                <th>Answer</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allfaq as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->layanan->nama_layanan }}</td>
                    <td>{{ $r->bidang->nama_bidang }}</td>
                    <td>{{ $r->question }}</td>
                    <td>{{ $r->answer }}</td>
                    <td>
                        <form action="{{ route('faq.destroy', $r->id) }}" method="POST">
                            <a href="{{ route('faq.show', $r->id) }}" class="tombol"><i class="fa-solid fa-circle-info"></i>
                                Detail</a>
                            <a href="{{ route('faq.edit', $r->id) }}" class="tombol"><i class="fa-solid fa-trash"></i> Edit</a>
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
                    <td colspan="6" style="text-align: center;">Data tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection