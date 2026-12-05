{{-- From AUTHENTICATION chapter exercise — admin only --}}
<x-mainpage>
    <x-slot:title>Admin</x-slot:title>

    <div class="content-inner page">
        <h1>Admin panel</h1>
        <p class="lead">Only users with the admin role can open this page.</p>

        <div class="panel">
            <p>Welcome, {{ Auth::user()->name }}.</p>
            <p>
                Use the <a href="{{ route('crud.index') }}">CRUD</a> menu to manage pizzas,
                or open <a href="{{ route('messages') }}">Messages</a> to review contact form submissions.
            </p>
        </div>
    </div>
</x-mainpage>
