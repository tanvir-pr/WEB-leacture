{{-- From AUTHENTICATION chapter exercise — only logged-in users --}}
<x-mainpage>
    <x-slot:title>User</x-slot:title>

    <div class="content-inner page">
        <h1>User page</h1>
        <p class="lead">Only authenticated (registered) users can open this page.</p>

        <div class="panel">
            <p><strong>Logged in</strong></p>
            <p>ID: {{ Auth::user()->id }}</p>
            <p>Name: {{ Auth::user()->name }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Role: {{ Auth::user()->role }}</p>
        </div>
    </div>
</x-mainpage>
