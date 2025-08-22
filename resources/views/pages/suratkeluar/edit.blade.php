@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit Surat Keluar</h2>

    <form action="{{ route('suratkeluar.update', $suratkeluar->id) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        @include('pages.suratkeluar.form', ['suratkeluar' => $suratkeluar])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
