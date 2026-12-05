<x-mainpage>
    <x-slot:title>Contact</x-slot:title>

    <div class="content-inner page" style="max-width: 42rem;">
        <h1>Contact</h1>
        <p class="lead">
            Send a message to the site owner. Server-side validation is applied and
            messages are stored in MySQL.
        </p>

        @if (session('success'))
            <div class="flash-ok">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="panel form-grid">
            @csrf

            <div>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="subject">Subject</label>
                <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required>
                @error('subject') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="body">Message</label>
                <textarea id="body" name="body" rows="5" required>{{ old('body') }}</textarea>
                @error('body') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <button type="submit" class="btn btn-amber">Send message</button>
            </div>
        </form>
    </div>
</x-mainpage>
