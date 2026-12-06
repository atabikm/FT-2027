<?php

namespace App\Http\Controllers;
use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(){
        return Message::latest('id')->limit(50)->get()->reverse()->values();
    }
    public function store(Request $request){
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'body' => ['required', 'string', 'max:500'],
        ]);
        $message = Message::create($data);

        broadcast(new MessageSent($message));
        
        return response()->json($message, 201);
    }
}
