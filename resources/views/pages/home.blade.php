@extends('layouts.app')

@section('page', 'home')
@section('title', 'Computer Repair, Web & App Development')

@section('content')
    <x-sections.hero />
    <x-sections.projects />
    <x-sections.statement-band />
    <x-sections.featured-showcase />
    <x-sections.brands />
    <x-sections.testimonials />
    <x-sections.contact />
@endsection
