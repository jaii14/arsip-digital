@extends('layouts.main')

@section('content')
<div class="container">
    <h4>Edit Data Mutasi</h4>
    <form action="{{ route('mutasi.update', $mutasi) }}" method="POST">
        @csrf @method('PUT')
        @include('pages.mutasi.form')
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
