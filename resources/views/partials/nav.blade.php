<nav>
    <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
    <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>About</a>
    <a href="{{ route('projects') }}" @class(['active' => request()->routeIs('projects*')])>Projects</a>
    <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a>
</nav>