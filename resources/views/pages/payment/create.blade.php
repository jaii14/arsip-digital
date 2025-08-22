@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Tambah Payment</h2>

    <form action="{{ route('payment.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('pages.payment.form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
