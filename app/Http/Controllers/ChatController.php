<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Show chat page
    public function index()
    {
        $products = Products::orderBy('name')->get();

        return view('chat', [
            'products' => $products,
            'hasGroqKey' => filled(config('ai.api_key')),
        ]);
    }

    // Receive a chat message and return AI reply
    public function ask(Request $request, ChatService $chat)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $result = $chat->reply($validated['message']);

        return response()->json([
            'reply' => $result['reply'] ?? '',
        ]);
    }
}
