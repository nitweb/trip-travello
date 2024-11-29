@extends('frontend.master')

@section('frontend_title', 'Home | Mohammad A Zaman - Chartered Accountants')

@section('frontend_content')

    {{-- ############### SLIDER ############### --}}
    @include('frontend.home.slider')

    {{-- ############### WHO WE ARE ############### --}}
    @include('frontend.home.who_we_are')

    {{-- ############### SERVICES ############### --}}
    @include('frontend.home.services')

    {{-- ############### BLOG ############### --}}
    @include('frontend.home.blog')

@endsection
