@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah Surat Masuk</h2>

    <form action="{{ route('suratmasuk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.suratmasuk.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
