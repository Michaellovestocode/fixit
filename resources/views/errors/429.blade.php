@extends('layouts.app')

@section('title', 'Too many requests')
@section('robots', 'noindex')

@section('content')
    <x-ui.status-page title="Too many requests" text="You’ve made a lot of requests in a short time. Please wait a minute and try again.">
        <a href="{{ route('home') }}" class="btn btn--primary btn--lg">Back to homepage</a>
    </x-ui.status-page>
@endsection
