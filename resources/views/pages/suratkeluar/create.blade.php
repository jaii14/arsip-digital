@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah Surat Keluar</h2>

    <form action="{{ route('suratkeluar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.suratkeluar.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
