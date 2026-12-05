@extends('layouts.app')

@section('page', 'home')

@section('content')
    <x-sections.hero />
    <x-sections.statement-band />
    <x-sections.featured-showcase />
    <x-sections.projects />
    <x-sections.brands />
    <x-sections.testimonials />
    <x-sections.contact />
@endsection
