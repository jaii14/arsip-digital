@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit Data Driver Direksi</h2>

    <form action="{{ route('driverdireksi.update', $driverdireksi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('pages.driverdireksi.form', ['driverdireksi' => $driverdireksi])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
