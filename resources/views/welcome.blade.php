@extends('layouts.app')

@section('title', 'NISKALA — KREMA ISI Yogyakarta 2026 | Pameran & Sinema Mahasiswa')

@section('content')

    <!-- =========================================================================
         BABAK 0 — THE NISKALA COVER AWAKENING (EXACT PDF PAGE 1 COMPOSITION)
         Deep Burgundy-Night Canvas + Sacred Title + 7 Fanned Tarot Cards + Glowing Orb
    ========================================================================= -->
    @include('sections.hero')
    @include('sections.tentang')
    @include('sections.katalog')
    @include('sections.artikel')
    @include('sections.jadwal')
    @include('sections.daftar-pass')
@endsection

@push('modals')
    @include('modals.book-reader')
    @include('modals.film-dossier')
    @include('modals.flying-disc')
    @include('modals.constellation-detail')
@endpush

@push('scripts')
        <script>
        @include('scripts.countdown')
        @include('scripts.katalog-filter')
        @include('scripts.constellation-space')
        @include('scripts.film-modal')
        @include('scripts.passport-engraver')
        @include('scripts.grimoire-reader')
    </script>
@endpush
