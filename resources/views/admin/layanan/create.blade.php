@extends('layout.admin')
@section('content')
    <h3>Create Layanan</h3>
    <form action="{{ route('layanan.store') }}" method="POST">
        @csrf
        <label>Pilih Bidang:</label>
        <select name="bidang_id" required>
            @foreach ($bidangs as $b)
                <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
            @endforeach
        </select>
        <div class="form-group">
            <label for="">Nama Layanan</label>
            <input type="text" name="nama_layanan" id="" placeholder="Nama Layanan">
        </div>
        <button type="submit" class="tombol">Submit</button>
    </form>
@endsection