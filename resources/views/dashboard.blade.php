<x-mainpage>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="content-inner page">
        <h1>Dashboard</h1>
        <p class="lead">
            You are logged in as <strong>{{ Auth::user()->name }}</strong>
            (role: {{ Auth::user()->role }}).
        </p>

        <div class="panel" style="margin-bottom: 1rem;">
            <p>Continue to the site pages:</p>
            <div class="hero-actions" style="margin-top: 1rem;">
                <a class="btn btn-amber" href="{{ route('home') }}">Go to Mainpage</a>
                <a class="btn btn-ghost" href="{{ route('database') }}">Database</a>
                <a class="btn btn-ghost" href="{{ route('messages') }}">Messages</a>
                @if (Auth::user()->role === 'admin')
                    <a class="btn btn-ghost" href="{{ route('crud.index') }}">CRUD</a>
                @endif
            </div>
        </div>

        <div class="card-grid">
            <article class="card">
                <h2>Introduction</h2>
                <p>Authentication chapter Blade page for all users.</p>
                <p style="margin-top:0.75rem;"><a href="{{ route('introduction') }}">Open →</a></p>
            </article>
            <article class="card">
                <h2>User page</h2>
                <p>Your account details (registered users).</p>
                <p style="margin-top:0.75rem;"><a href="{{ route('user') }}">Open →</a></p>
            </article>
            @if (Auth::user()->role === 'admin')
                <article class="card">
                    <h2>Admin panel</h2>
                    <p>Admin-only Blade page from the Authentication chapter.</p>
                    <p style="margin-top:0.75rem;"><a href="{{ route('admin') }}">Open →</a></p>
                </article>
            @endif
        </div>
    </div>
</x-mainpage>
