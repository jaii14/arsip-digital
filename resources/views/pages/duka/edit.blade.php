@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit Duka</h2>

    <form action="{{ route('duka.update', $duka->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('pages.duka.form', ['duka' => $duka])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
