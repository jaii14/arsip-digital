@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit MOU / Dokumen</h2>

    <form action="{{ route('mou.update', $mou->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('pages.mou.form', ['mou' => $mou])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
