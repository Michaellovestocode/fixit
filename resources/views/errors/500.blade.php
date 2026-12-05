@extends('layouts.app')

@section('title', 'Something went wrong')
@section('robots', 'noindex')

@section('content')
    <x-ui.status-page title="Something went wrong on our side" text="The page didn’t load properly. Try again in a moment, and if it keeps happening, let us know through the contact form.">
        <a href="{{ route('home') }}" class="btn btn--primary btn--lg">Back to homepage</a>
    </x-ui.status-page>
@endsection
