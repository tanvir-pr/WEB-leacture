<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        return view('messages', [
            'messages' => ContactMessage::query()
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }
}
