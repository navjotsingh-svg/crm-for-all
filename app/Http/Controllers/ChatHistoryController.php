<?php

namespace App\Http\Controllers;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class ChatHistoryController extends Controller
{
    public function index()
    {
        $sessions = ChatSession::with('messages')
            ->latest()
            ->paginate(10);

        return view('admin.chat-history.index', compact('sessions'));
    }




}
