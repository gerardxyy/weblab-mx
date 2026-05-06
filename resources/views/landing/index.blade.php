@extends('layouts.app')

@section('content')
    @include('landing.partials.hero')
    @include('landing.partials.services', ['services' => $services])
    @include('landing.partials.portfolio',  ['portfolio' => $portfolio])
    @include('landing.partials.contact')
@endsection
