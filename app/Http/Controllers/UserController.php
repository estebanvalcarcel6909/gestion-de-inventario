<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $actor = $request->user();
        $q = trim((string) $request->query('q', ''));

        // Cada rol solo ve las cuentas que puede administrar.
        $users = User::query()
            ->whereIn('role', $actor->assignableRoles())
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'q'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', User::class);

        return view('users.create', ['roles' => $request->user()->assignableRoles()]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in($request->user()->assignableRoles())],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $temporal = empty($data['password']) ? Str::password(12) : null;

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'] ?? $temporal, // el cast 'hashed' lo encripta
        ]);

        $mensaje = "Cuenta creada: {$user->email}.";
        if ($temporal !== null) {
            $mensaje .= " Contraseña temporal: {$temporal}";
        }

        return redirect()->route('users.index')->with('ok', $mensaje);
    }

    public function edit(Request $request, User $user)
    {
        $this->authorize('update', $user);

        return view('users.edit', ['user' => $user, 'roles' => $request->user()->assignableRoles()]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in($request->user()->assignableRoles())],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('users.index')->with('ok', 'Cuenta actualizada correctamente.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return redirect()->route('users.index')->with('ok', 'Cuenta eliminada correctamente.');
    }
}
