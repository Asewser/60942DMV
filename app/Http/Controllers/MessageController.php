<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('messages', [
            'messages' => Message::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('message_create', [
            'users' => User::all()
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_id' => 'required|integer',
            'to_id' => 'required|integer',
            'text' => 'required|string|max:255',
            'private' => 'required|integer|in:0,1',
        ]);
        $validated['time'] = now();

        $message = new Message($validated);
        $message->save();
        return redirect('/messages');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('message', [
            'message' => Message::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('message_edit', [
            'users' => User::all(),
            'message' => Message::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'from_id' => 'required|integer',
            'to_id' => 'required|integer',
            'text' => 'required|string|max:255',
            'private' => 'required|integer|in:0,1',
        ]);
        $message = Message::all()->where('id', $id)->first();
        $message->from_id = $validated['from_id'];
        $message->to_id = $validated['to_id'];
        $message->text = $validated['text'];
        $message->private = $validated['private'];
        $message->save();
        return redirect('/messages');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Message::destroy($id);
        return redirect('/messages');
    }
}
