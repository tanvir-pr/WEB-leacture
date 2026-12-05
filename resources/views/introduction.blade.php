{{-- From AUTHENTICATION chapter exercise — Blade view with dynamic layout --}}
<x-mainpage>
    <x-slot:title>Introduction</x-slot:title>

    <div class="content-inner page">
        <h1>Introduction page</h1>
        <p class="lead">
            This page comes from the AUTHENTICATION chapter solution (Blade + component layout)
            and is available to all users (guest, registered, admin).
        </p>
        <div class="panel">
            <p>
                Pizza Palace is built by further developing the Authentication lesson:
                registration / login / logout, role checks with <code>Auth::check()</code>,
                and Blade views using a shared layout component.
            </p>
        </div>
    </div>
</x-mainpage>
