@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah MOU / Dokumen</h2>

    <form action="{{ route('mou.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.mou.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
