@extends('layout.admin')

@section('content')
    <h3>Daftar Masukan</h3>
    <table style="border:3px;" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Saran</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($masukan as $index => $m)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->email }}</td>
                    <td>{{ $m->saran }}</td>
                    <td>{{ $m->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection