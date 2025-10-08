<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Backoffice\MessageFormRequest;
use App\Models\Message;

class MessageController extends Controller
{
    
    public function index()
    {
        return view('backoffice.message.index', [
            'messages' => Message::orderBy('created_at', 'desc')->paginate(10)
        ]);
    }


    public function create()
    {
        return view('show', [
            'message' => new Message(),
        ]);
    }

   
    public function store(MessageFormRequest $request)
    {
        $message = Message::create($request->validated());
        return to_route('message.confirmation');
    }

   
    public function edit(string $id)
    {
        //
    }

   
    public function update(Request $request, string $id)
    {
        //
    }

  
    public function destroy(Message $message)
    {
        $message->delete();
        return  redirect()->route('backoffice.message.index')->with('success', 'La demande a été bien supprimée.');
    }
}
