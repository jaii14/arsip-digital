@extends('layouts.main')

@section('title', 'FAQ - Sistem Arsip Digital')

<link href="{{ asset('css/faq.css') }}" rel="stylesheet">

@section('content')
<div class="container py-4" style="padding-top: 100px;"> {{-- Tambahkan padding agar tidak tertutup navbar --}}
    <h1 class="mb-4 text-center">Frequently Asked Questions (FAQ)</h1>
    <div class="faq-container">
        {{-- FAQ dynamic or static --}}
        @if(isset($faqs) && count($faqs) > 0)
            @foreach($faqs as $index => $faq)
                <div class="faq-item" data-faq="{{ $faq['id'] }}">
                    <div class="faq-question">
                        <h3>{{ $faq['question'] }}</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-content">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            {{-- Static fallback content --}}
            <div class="faq-item" data-faq="1">
                <div class="faq-question">
                    <h3>Apa itu Sistem Arsip Digital?</h3>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-answer">
                    <div class="faq-content">
                        <strong>Sistem Arsip Digital</strong> adalah platform teknologi modern...
                        <!-- Lanjutkan sesuai kebutuhan -->
                    </div>
                </div>
            </div>
            <div class="alert alert-info mt-4">
                <strong>💡 Catatan:</strong> Untuk mendapatkan jawaban FAQ yang lebih lengkap dan detail, 
                silakan copy konten dari template static atau implementasikan data FAQ melalui controller.
            </div>
        @endif
    </div>

    {{-- Scroll to top --}}
    <button id="scrollToTop" class="btn btn-primary position-fixed" style="bottom: 20px; right: 20px; display: none; z-index: 1000; border-radius: 50%; width: 50px; height: 50px;" onclick="scrollToTop()" title="Kembali ke atas">
        ↑
    </button>
</div>
@endsection

<script src="{{ asset('js/faq.js') }}"></script>
