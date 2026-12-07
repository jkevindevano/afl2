<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Findora personal shopping and proxy buying. Discover more, shop easier.')">

    <title>@yield('title', 'Findora')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    @guest
        <a href="{{ route('login') }}" class="login-bar">
            <span class="login-bar-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3C6.5 3 2 6.6 2 11c0 2.2 1.1 4.2 2.9 5.6L4 21l4.6-1.7c1.1.3 2.2.5 3.4.5 5.5 0 10-3.6 10-8S17.5 3 12 3Z" fill="currentColor"/>
                </svg>
            </span>

            <span class="login-bar-text">
                <strong>Log in or create a Findora account</strong>
                <span>Save your profile and account details on Findora.</span>
            </span>

            <span class="login-bar-action">Log in &rarr;</span>
        </a>
    @endguest

    @include('navbar')

    <main>
        @yield('main_content')
    </main>

    @include('footer')

</body>

</html>
