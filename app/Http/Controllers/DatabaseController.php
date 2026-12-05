<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Pizza;
use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function index(): View
    {
        return view('database', [
            'categories' => Category::query()->orderBy('cname')->get(['id', 'cname', 'price']),
            'pizzas' => Pizza::query()->orderBy('pname')->get(['id', 'pname', 'categoryname', 'vegetarian']),
            'orders' => Order::query()
                ->orderByDesc('taken')
                ->limit(50)
                ->get(['id', 'pizzaname', 'amount', 'taken', 'dispatched']),
        ]);
    }
}
