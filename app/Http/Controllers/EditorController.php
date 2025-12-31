<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class EditorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = in_array($request->input('sort'), ['id','name','email','role']) ? $request->input('sort') : 'id';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $query = User::select('users.id','users.name','users.email','roles.name as role')
            ->leftJoin('model_has_roles', function ($join) {
                $join->on('model_has_roles.model_id', '=', 'users.id')
                     ->where('model_has_roles.model_type', User::class);
            })
            ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('all')) {
            $items = $query->orderBy($sort, $dir)->get();
        } else {
            $items = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        }

        return view('editor.index', ['users' => $items, 'search' => $search, 'sort' => $sort, 'dir' => $dir]);
    }

    public function edit($id)
    {
        $user = User::select('users.*', 'roles.name as role')
            ->leftJoin('model_has_roles', function ($join) {
                $join->on('model_has_roles.model_id', '=', 'users.id')
                     ->where('model_has_roles.model_type', User::class);
            })
            ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('users.id', $id)
            ->firstOrFail();

        return view('editor.edit', ['user' => $user]);
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        return redirect()->route('editor.index')->with('status', 'User updated.');
    }
}
