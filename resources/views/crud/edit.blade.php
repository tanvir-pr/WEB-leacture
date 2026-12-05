<x-mainpage>
    <x-slot:title>Edit Pizza</x-slot:title>

    <div class="content-inner page" style="max-width: 42rem;">
        <h1>Edit Pizza</h1>
        <p class="lead">Update pizza #{{ $pizza->id }} (Blade form + Form Method Spoofing).</p>

        <form method="POST" action="{{ route('crud.update', $pizza) }}" class="panel form-grid">
            @csrf
            @method('PUT')

            <div>
                <label for="pname">Name</label>
                <input id="pname" type="text" name="pname" value="{{ old('pname', $pizza->pname) }}" required>
                @error('pname') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="categoryname">Category</label>
                <select id="categoryname" name="categoryname" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('categoryname', $pizza->categoryname) === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('categoryname') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="checkbox-row">
                <input id="vegetarian" type="checkbox" name="vegetarian" value="1" @checked(old('vegetarian', $pizza->vegetarian))>
                <label for="vegetarian" style="margin:0;">Vegetarian</label>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-amber">Update</button>
                <a class="btn btn-ghost" href="{{ route('crud.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</x-mainpage>
