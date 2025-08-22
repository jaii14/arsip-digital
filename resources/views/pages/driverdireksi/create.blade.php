@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah Data Driver Direksi</h2>

    <form action="{{ route('driverdireksi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.driverdireksi.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
