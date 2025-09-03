<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use App\Events\MessageSentEvent;

class ChatController extends Controller
{
    
    
public function index()
{
    $users = User::whereNot('id',auth()->id())->get();
    $me = User::where('id',auth()->id())->first();
    return view('dashboard', compact('users','me'));
}

public function chat() {
   $users = User::whereNot('id',auth()->id())->get();
   return view('chat', compact('users')); 
}


public function privatechat($id) {
    $friend = User::find($id);
    return view('privatechat',compact('friend'));

}

public function chatMessage(User $friend) {
   return ChatMessage::query()
          ->where(function($query) use($friend) {
           $query->where('sender_id',auth()->id())
           ->where('reciever_id',$friend->id);

           })
           
           ->orWhere(function($query) use($friend) {
            $query->where('sender_id',$friend->id)
            ->where('reciever_id',auth()->id());
           })

           ->with(['sender','reciever'])
           ->orderBy('id','asc')
           ->get();
}


public function SendMessage(User $friend) {
 $message = ChatMessage::create([
    'sender_id' => auth()->id(),
    'reciever_id' => $friend->id,
    'text' => request()->input('message')
   ]);
  
   broadcast(new MessageSentEvent($message))->toOthers();

  return response()->json($message);

}



}
