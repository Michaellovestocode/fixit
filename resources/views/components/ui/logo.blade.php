@props(['tone' => 'light'])
<a href="{{ route('home') }}" class="logo {{ $tone === 'dark' ? 'logo--dark' : '' }}" aria-label="DecipherMojoInt, home">
    <img class="logo__mark" src="{{ asset('logo.jpeg') }}" width="1254" height="1254" alt="DecipherMojoInt logo">
    <span class="logo__word"><span class="logo__word-main">Decipher</span><span class="logo__word-accent">MojoInt</span></span>
</a>