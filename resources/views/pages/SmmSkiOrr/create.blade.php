@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah Duka</h2>

    <form action="{{ route('duka.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.duka.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
