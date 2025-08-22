<!-- resources/views/home.blade.php -->
@extends('layouts.main')

@section('content')
{{-- Hero Section --}}
<div class="hero-section">
    <div class="overlay"></div>
    <div class="hero-text">
        <span class="hero-title animate-text" style="font-family: Impact, Arial; font-size: 80px; font-weight: 400;">
            ARSIP DIGITAL
        </span><br>
        <span class="hero-title animate-text" style="font-family: Impact, Arial; font-size: 80px; font-weight: 400;">
            HUMAN CAPITAL SERVICES
        </span>
    </div>
</div>

{{-- Menu Section --}}
<div class="menu-section container">
    @php
        $menus = [
            ['title' => 'SURAT MASUK', 'image' => 'mail_in.png', 'page' => 'suratmasuk'],
            ['title' => 'SURAT KELUAR', 'image' => 'mail_out.png', 'page' => 'suratkeluar'],
            ['title' => 'PAYMENT', 'image' => 'payment.png', 'page' => 'payment'],
            ['title' => 'DRIVER DIREKSI', 'image' => 'driver.png', 'page' => 'driverdireksi'],
            ['title' => 'SURAT PERSETUJUAN MUTASI', 'image' => 'mutasi.png', 'page' => 'mutasi'],
            ['title' => 'SMM/SKI/ORR', 'image' => 'checklist.png', 'page' => 'smm'],
            ['title' => 'MOU & DOKUMEN LAINNYA', 'image' => 'mou.png', 'page' => 'mou'],
            ['title' => 'SURAT DUKA CITA', 'image' => 'duka.png', 'page' => 'duka'],
        ];
    @endphp 

    <div class="menu-grid">
        @foreach ($menus as $menu)
            <a href="{{ route($menu['page'] . '.index') }}" class="card-item animate-on-load" style="text-decoration: none; color: inherit;">
                <img src="{{ asset('images/' . $menu['image']) }}" alt="{{ $menu['title'] }}">
                <p>{{ $menu['title'] }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection