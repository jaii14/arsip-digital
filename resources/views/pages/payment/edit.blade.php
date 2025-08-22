@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Edit Payment</h2>

    <form action="{{ route('payment.update', $payment->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('pages.payment.form', ['payment' => $payment])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
