@extends('layout.admin')
@section('content')
    <h3>Create Layanan</h3>
    <a href="{{ route('layanan.create') }}" class="tombol">Tambah</a>
    <table>
        <tbody>
            <td width="150px">Nama Layanan: </td>
            <td>{{ $layanan->nama_layanan }}</td>
            <td>{{ $layanan->bidang->nama_bidang ?? '-' }}</td>
        </tbody>
    </table>

@endsection