<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Auth (plain HTML)
Route::get('login', [App\Http\Controllers\Auth\LoginController::class,'show'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class,'login'])->name('login.post');
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class,'logout'])->name('logout');

// Admin dashboard - only Admin role
Route::get('admin', [App\Http\Controllers\AdminController::class,'index'])->middleware(['role:Admin'])->name('admin.index');
Route::get('admin/users/{id}', [App\Http\Controllers\AdminController::class,'show'])->middleware(['role:Admin'])->name('admin.show');

// Editor dashboard - Editor role
Route::get('editor', [App\Http\Controllers\EditorController::class,'index'])->middleware(['role:Editor'])->name('editor.index');
Route::get('editor/users/{id}/edit', [App\Http\Controllers\EditorController::class,'edit'])->middleware(['role:Editor,Admin'])->name('editor.edit');
Route::put('editor/users/{id}', [App\Http\Controllers\EditorController::class,'update'])->middleware(['role:Editor,Admin'])->name('editor.update');

// Viewer dashboard - Viewer role
Route::get('viewer', [App\Http\Controllers\ViewerController::class,'index'])->middleware(['role:Viewer'])->name('viewer.index');

// Debug: show current user's roles (local only)
if (app()->isLocal()) {
    Route::get('me/roles', function () {
        if (!auth()->check()) return response()->json(['error' => 'unauthenticated'], 401);
        $roles = \Illuminate\Support\Facades\DB::table('model_has_roles')
            ->join('roles','roles.id','=','model_has_roles.role_id')
            ->where('model_has_roles.model_id', auth()->id())
            ->where('model_has_roles.model_type', App\Models\User::class)
            ->pluck('roles.name');
        return response()->json(['roles' => $roles]);
    })->middleware('auth');

    // Local-only: password reset helper (debug only)
    Route::get('debug/reset-password', function () {
        return view('debug.reset-password');
    })->name('debug.reset-password');

    Route::post('debug/reset-password', function (Illuminate\Http\Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6',
        ]);

        $user = App\Models\User::where('email', $request->input('email'))->first();
        $user->password = Illuminate\Support\Facades\Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('login')->with('status', 'Password updated for ' . $user->email);
    })->name('debug.reset-password.post');
}
