<nav class="navbar">

    <a href="{{ route('home') }}" class="logo">
        findora<span>.</span>
    </a>

    <div class="nav-links">
        @foreach (['home' => 'Home', 'product' => 'Product', 'testimoni' => 'Testimonials'] as $name => $label)
            @continue(auth()->user()?->is_admin && $name === 'product')

            <a href="{{ route($name) }}" @class(['active' => request()->routeIs($name)])>{{ $label }}</a>
        @endforeach

        @auth
            @if (auth()->user()->is_admin)
                <a href="{{ route('data.index') }}" @class(['active' => request()->routeIs('data.*')])>Data</a>
                <a href="{{ route('admin.products.index') }}" @class(['active' => request()->routeIs('admin.products.*')])>Manage Products</a>
            @endif
        @endauth
    </div>

    <div class="nav-actions">

        @auth
            <a href="{{ route('account.edit') }}" class="nav-account" aria-label="My Account" title="My Account">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.4 0-8 2.5-8 5.5V21h16v-1.5c0-3-3.6-5.5-8-5.5Z" fill="currentColor"/>
                </svg>
            </a>
        @else
            <a href="{{ route('login') }}" class="nav-login">Login</a>
        @endauth

        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="nav-whatsapp">
            WhatsApp
        </a>

    </div>

</nav>
