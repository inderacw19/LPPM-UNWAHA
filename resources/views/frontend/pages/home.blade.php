@extends('frontend.layout.app')

@section('content')

{{-- HERO --}}
@include('frontend.components.hero')

@include('frontend.components.layanan-online')

@include('frontend.components.katalog-buku')

@include('frontend.components.berita-pengumuman')

@include('frontend.components.footer')


@endsection