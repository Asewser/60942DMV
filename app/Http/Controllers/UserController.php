<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Gate;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perpage = $request->perpage ?? 2;
        return view('users', [
            'users' => User::paginate($perpage)->withQueryString()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user_create', [
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $user = new User($validated);
        $user->save();
        return redirect('/users');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('user', [
            'user' => User::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (! Gate::allows('edit-user', User::all()->where('id', $id)->first()))
            {
                return redirect('/error')->with('message',
                    'У вас нет разрешения на редактирование пользователя ' . $id);
            }
        return view('user_edit', [
            'user' => User::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);
        $user = User::all()->where('id', $id)->first();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->save();
        return redirect('/users');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (! Gate::allows('edit-user', User::all()->where('id', $id)->first()))
            {
                return redirect('/error')->with('message',
                    'У вас нет разрешения на удаление пользователя ' . $id);
            }

        User::destroy($id);
        return redirect('/users');
    }
}