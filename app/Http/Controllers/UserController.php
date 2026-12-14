<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private array $allowedRoles = ['admin', 'staff', 'user'];

    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('name', 'LIKE', $like)
                        ->orWhere('email', 'LIKE', $like)
                        ->orWhere('role', 'LIKE', $like);
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => $this->allowedRoles,
            'search' => $search,
        ]);
    }

    public function updateRole(Request $request, User $user)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in($this->allowedRoles)],
        ]);

        if (Auth::id() === $user->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan role akun admin Anda sendiri.');
        }

        $user->update([
            'role' => $validated['role'],
        ]);

        return back()->with('success', "Role untuk {$user->name} berhasil diperbarui menjadi {$validated['role']}.");
    }
}