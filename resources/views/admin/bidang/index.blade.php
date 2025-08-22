@extends('layout.admin')

@section('content')
    <div class="container">
        <h2>Daftar Bidang</h2>
        <a href="{{ route('bidang.create') }}" class="btn btn-primary mb-3">+ Tambah Bidang</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bidang</th>
                    <th>Deskripsi</th>
                    <th>Foto Ketua</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bidangs as $index => $bidang)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $bidang->nama_bidang }}</td>
                        <td>{{ $bidang->deskripsi }}</td>
                        <td>
                            @if($bidang->foto_ketua_bidang)
                                <img src="{{ asset('storage/' . $bidang->foto_ketua_bidang) }}" width="80">
                            @else
                                <small>Tidak ada foto</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('bidang.edit', $bidang->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('bidang.destroy', $bidang->id) }}" method="POST"
                                style="display:inline-block;" class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data bidang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // konfirmasi hapus
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // notifikasi sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        // notifikasi gagal
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
            });
        @endif
    </script>
@endpush