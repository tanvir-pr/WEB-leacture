<x-mainpage>
    <x-slot:title>Database</x-slot:title>

    <div class="content-inner page stack">
        <div>
            <h1>Database</h1>
            <p class="lead">Pizza homework source — 3 tables via Eloquent ORM (Migration + Seeding).</p>
        </div>

        <section>
            <h2>Categories ({{ $categories->count() }})</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->cname }}</td>
                                <td>{{ $category->price }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2>Pizzas ({{ $pizzas->count() }})</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Vegetarian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pizzas as $pizza)
                            <tr>
                                <td>{{ $pizza->id }}</td>
                                <td>{{ $pizza->pname }}</td>
                                <td>{{ $pizza->categoryname }}</td>
                                <td>{{ $pizza->vegetarian ? 'Yes' : 'No' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2>Orders (latest {{ $orders->count() }})</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pizza</th>
                            <th>Amount</th>
                            <th>Taken</th>
                            <th>Dispatched</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->pizzaname }}</td>
                                <td>{{ $order->amount }}</td>
                                <td>{{ optional($order->taken)->format('Y-m-d H:i:s') }}</td>
                                <td>{{ optional($order->dispatched)->format('Y-m-d H:i:s') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-mainpage>
