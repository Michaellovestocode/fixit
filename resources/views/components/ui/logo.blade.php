@props(['tone' => 'light'])
<a href="{{ route('home') }}" class="logo {{ $tone === 'dark' ? 'logo--dark' : '' }}" aria-label="deciphermojoint, home">
    <img class="logo__mark" src="{{ asset('logo.jpeg') }}" width="1254" height="1254" alt="deciphermojoint logo">
    <span class="logo__word">deciphermojoint</span>
</a>