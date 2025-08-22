@extends('layouts.main')

@section('content')
<div class="panduan-detail">
    <div class="panduan-breadcrumb">
        <a href="{{ route('panduan') }}">← Kembali ke Beranda</a>
    </div>
    
    <h1>{{ $panduanContent['title'] }}</h1>
    
    <div class="panduan-content">
        <ol class="panduan-steps">
            @foreach($panduanContent['content'] as $step)
            <li>{{ $step }}</li>
            @endforeach
        </ol>
    </div>
</div>

<style>
.panduan-detail {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.panduan-breadcrumb {
    margin-bottom: 20px;
}

.panduan-breadcrumb a {
    color: #007bff;
    text-decoration: none;
    font-size: 0.9em;
}

.panduan-breadcrumb a:hover {
    text-decoration: underline;
}

.panduan-detail h1 {
    color: #333;
    margin-bottom: 30px;
    font-size: 2em;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.panduan-content {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.panduan-steps {
    list-style: none;
    padding: 0;
    counter-reset: step-counter;
}

.panduan-steps li {
    counter-increment: step-counter;
    margin-bottom: 20px;
    padding-left: 60px;
    position: relative;
    line-height: 1.6;
    font-size: 1.1em;
}

.panduan-steps li::before {
    content: counter(step-counter);
    position: absolute;
    left: 0;
    top: 0;
    background-color: #007bff;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9em;
}

@media (max-width: 768px) {
    .panduan-detail {
        padding: 15px;
    }
    
    .panduan-content {
        padding: 20px;
    }
    
    .panduan-steps li {
        padding-left: 50px;
        font-size: 1em;
    }
    
    .panduan-steps li::before {
        width: 30px;
        height: 30px;
        font-size: 0.8em;
    }
}
</style>
@endsection