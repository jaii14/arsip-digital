@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit Surat Masuk</h2>

    <form action="{{ route('suratmasuk.update', $suratmasuk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('pages.suratmasuk.form', ['suratmasuk' => $suratmasuk])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
