@extends('layouts.app')

@section('title', 'Back soon')
@section('robots', 'noindex')

@section('content')
    <x-ui.status-page title="We’ll be back shortly" text="The site is down for a short update. Please check back in a few minutes.">
        <a href="{{ route('home') }}" class="btn btn--primary btn--lg">Try again</a>
    </x-ui.status-page>
@endsection
