<x-mainpage>
    <x-slot:title>CRUD</x-slot:title>

    <div class="content-inner page">
        <h1>CRUD — Pizzas</h1>
        <p class="lead">Admin-only Create / Read / Update / Delete for the pizzas table.</p>

        @if (session('success'))
            <div class="flash-ok">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('crud.store') }}" class="panel form-grid cols-4" style="margin-bottom: 1.5rem;">
            @csrf
            <div>
                <label for="pname">Name</label>
                <input id="pname" type="text" name="pname" value="{{ old('pname') }}" required>
                @error('pname') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label for="categoryname">Category</label>
                <select id="categoryname" name="categoryname" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('categoryname') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                @error('categoryname') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="checkbox-row">
                <input id="vegetarian" type="checkbox" name="vegetarian" value="1" @checked(old('vegetarian'))>
                <label for="vegetarian" style="margin:0;">Vegetarian</label>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-amber">Create</button>
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Vegetarian</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pizzas as $pizza)
                        <tr>
                            <td>{{ $pizza->id }}</td>
                            <td>{{ $pizza->pname }}</td>
                            <td>{{ $pizza->categoryname }}</td>
                            <td>{{ $pizza->vegetarian ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('crud.edit', $pizza) }}">Edit</a>
                                &nbsp;|&nbsp;
                                <form class="inline-form" method="POST" action="{{ route('crud.destroy', $pizza) }}" onsubmit="return confirm('Delete {{ $pizza->pname }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="nav-btn" style="padding:0;color:#fca5a5;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-mainpage>
