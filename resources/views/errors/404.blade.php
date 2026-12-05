@extends('layouts.app')

@section('title', 'Page not found')
@section('robots', 'noindex')

@section('content')
    <x-ui.status-page title="We can’t find that page" text="The link may be out of date or the address may have a typo. Head back to the homepage or get in touch and we’ll point you in the right direction.">
        <a href="{{ route('home') }}" class="btn btn--primary btn--lg">Back to homepage</a>
        <x-ui.enquiry-button variant="outline-light" size="lg">Contact us</x-ui.enquiry-button>
    </x-ui.status-page>
@endsection
