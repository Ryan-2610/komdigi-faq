@extends('layout.admin')
@section('content')
    <h3>Edit Faq</h3>
    <form action="{{ route('faq.update', $faq->id) }}" method="POST">
        @csrf
        @method('PUT')
        <!-- Pilih Layanan -->
        <label for="layanan_id">Pilih Layanan:</label>
        <select name="layanan_id" id="layanan_id" required>
            <option value="">--Pilih Layanan--</option>
            @foreach ($layanan as $l)
                <option value="{{ $l->id }}" data-bidang-id="{{ $l->bidang->id }}"
                    data-bidang-nama="{{ $l->bidang->nama_bidang }}" {{ $faq->layanan_id == $l->id ? 'selected' : '' }}>
                    {{ $l->nama_layanan }}
                </option>
            @endforeach
        </select>

        <!-- Bidang (otomatis berdasarkan layanan) -->
        <label for="bidang_nama">Bidang:</label>
        <input type="text" id="bidang_nama" value="{{ $faq->layanan->bidang->nama_bidang }}" required>
        <input type="hidden" name="bidang_id" id="bidang_id" value="{{ $faq->layanan->bidang->id }}">

        <!-- Pertanyaan -->

        <input type="text" name="question" value="{{ $faq->question }}" required placeholder="Masukkan pertanyaan">

        <!-- Jawaban -->

        <input type="text" name="answer" value="{{ $faq->answer }}" required placeholder="Masukkan jawaban">
        <button type="submit" class="tombol">update</button>
    </form>
    @include('layout.footer')
    <script>
        const layananSelect = document.getElementById('layanan_id');
        const bidangNamaInput = document.getElementById('bidang_nama');
        const bidangIdInput = document.getElementById('bidang_id');

        layananSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];

            const bidangId = selectedOption.getAttribute('data-bidang-id');
            const bidangNama = selectedOption.getAttribute('data-bidang-nama');

            if (bidangId && bidangNama) {
                bidangIdInput.value = bidangId;
                bidangNamaInput.value = bidangNama;
            } else {
                bidangIdInput.value = '';
                bidangNamaInput.value = '';
            }
        });
    </script>

@endsection