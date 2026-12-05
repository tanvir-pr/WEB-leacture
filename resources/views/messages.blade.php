<x-mainpage>
    <x-slot:title>Messages</x-slot:title>

    <div class="content-inner page">
        <h1>Messages</h1>
        <p class="lead">
            Contact messages from the database, newest first. Only logged-in users can see this page.
        </p>

        @forelse ($messages as $message)
            <article class="panel message-card">
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.5rem;align-items:baseline;">
                    <h2>{{ $message->subject }}</h2>
                    <time class="message-time">{{ $message->created_at?->format('Y-m-d H:i:s') }}</time>
                </div>
                <p class="message-meta">From {{ $message->name }} &lt;{{ $message->email }}&gt;</p>
                <p class="message-body">{{ $message->body }}</p>
            </article>
        @empty
            <p class="panel" style="color: var(--muted);">No messages yet.</p>
        @endforelse
    </div>
</x-mainpage>
