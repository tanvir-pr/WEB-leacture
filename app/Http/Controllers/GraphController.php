<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pizza;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GraphController extends Controller
{
    public function index(): View
    {
        $byCategory = Pizza::query()
            ->select('categoryname', DB::raw('COUNT(*) as total'))
            ->groupBy('categoryname')
            ->orderBy('categoryname')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->categoryname,
                'value' => (int) $row->total,
            ])
            ->values();

        $ordersByPizza = Order::query()
            ->select('pizzaname', DB::raw('SUM(amount) as total'))
            ->groupBy('pizzaname')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(fn ($row) => [
                'label' => $row->pizzaname,
                'value' => (int) $row->total,
            ])
            ->values();

        return view('graph', [
            'byCategory' => $byCategory,
            'ordersByPizza' => $ordersByPizza,
        ]);
    }
}
