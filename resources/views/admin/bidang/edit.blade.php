@extends('layout.admin')

@section('content')
    <div class="container">
        <h2>Edit Bidang</h2>
        <form action="{{ route('admin.bidang.update', $bidang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Bidang</label>
                <input type="text" name="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}"
                    class="form-control" required>
                @error('nama_bidang')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $bidang->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Foto Ketua Bidang</label><br>
                @if($bidang->foto_ketua_bidang)
                    <img src="{{ asset('storage/' . $bidang->foto_ketua_bidang) }}" width="100" class="mb-2"><br>
                @endif
                <input type="file" name="foto_ketua_bidang" class="form-control">
                @error('foto_ketua_bidang')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('bidang.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection