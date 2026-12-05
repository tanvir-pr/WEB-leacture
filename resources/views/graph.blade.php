<x-mainpage>
    <x-slot:title>Graph</x-slot:title>

    <div class="content-inner page">
        <h1>Graph</h1>
        <p class="lead">Charts built with Chart.js from the Pizza MySQL database.</p>

        <div class="charts">
            <div class="panel chart-box">
                <h2>Pizzas by category</h2>
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="panel chart-box">
                <h2>Top ordered pizzas</h2>
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const byCategory = @json($byCategory);
        const ordersByPizza = @json($ordersByPizza);

        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: {
                labels: byCategory.map(p => p.label),
                datasets: [{
                    label: 'Pizzas per category',
                    data: byCategory.map(p => p.value),
                    backgroundColor: ['#f59e0b', '#ea580c', '#b45309', '#fbbf24', '#d97706']
                }]
            }
        });

        new Chart(document.getElementById('ordersChart'), {
            type: 'bar',
            data: {
                labels: ordersByPizza.map(p => p.label),
                datasets: [{
                    label: 'Ordered amount (top 10)',
                    data: ordersByPizza.map(p => p.value),
                    backgroundColor: '#f59e0b'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#fde68a' } },
                    y: { ticks: { color: '#fde68a' } }
                }
            }
        });
    </script>
</x-mainpage>

