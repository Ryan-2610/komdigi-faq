@extends('layout.admin')
@section('content')
    <h3>Edit Layanan</h3>
    <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
        @csrf
        <label>Pilih Bidang:</label>
        <select name="bidang_id" required>
            @foreach ($bidangs as $b)
                <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
            @endforeach
        </select>
        @method('PUT')
        <div class="form-group">
            <label for="">Edit Nama Layanan</label>
            <input type="text" name="nama_layanan" id="" value="{{ $layanan->nama_layanan }}">
        </div>
        <button type="submit" class="tombol">update</button>
    </form>

@endsection