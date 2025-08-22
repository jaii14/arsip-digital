@extends('layouts.main')

@section('content')
<div class="container">
    <h4>Tambah Data Mutasi</h4>
    <form action="{{ route('mutasi.store') }}" method="POST">
        @csrf
        @include('pages.mutasi.form')
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
