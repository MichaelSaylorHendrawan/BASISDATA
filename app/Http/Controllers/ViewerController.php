<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ViewerController extends Controller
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

        return view('viewer.index', ['users' => $items, 'search' => $search, 'sort' => $sort, 'dir' => $dir]);
    }
}
