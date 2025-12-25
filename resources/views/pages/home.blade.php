@extends('layouts.main')

@section('title', 'Anasayfa')

@section('content')

    @include('components.home.slidertop')
    @include('components.home.aracmarka')
    @include('components.home.bestdeals')

@endsection