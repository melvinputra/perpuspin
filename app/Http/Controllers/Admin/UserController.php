<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get("search");
        $role = $request->get("role");

        $users = User::when($search, function ($query, $search) {
            return $query->where("name", "like", "%" . $search . "%")
                         ->orWhere("email", "like", "%" . $search . "%")
                         ->orWhere("nis", "like", "%" . $search . "%");
        })
        ->when($role, function ($query, $role) {
            return $query->where("role", $role);
        })
        ->orderBy("created_at", "desc")
        ->paginate(10);

        return view("admin.users.index", compact("users", "search", "role"));
    }

    public function create()
    {
        return view("admin.users.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "required|string|min:8|confirmed",
            "role" => ["required", Rule::in(["admin", "siswa"])],
            "nis" => "nullable|string|unique:users,nis",
            "kelas" => "nullable|string|max:255",
            "poin" => "nullable|integer|min:0",
        ]);

        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => $request->role,
            "nis" => $request->nis,
            "kelas" => $request->kelas,
            "poin" => $request->poin ?? 100,
        ]);

        return redirect()->route("admin.users.index")
            ->with("success", "Pengguna berhasil ditambahkan!");
    }

    public function show(User $user)
    {
        return view("admin.users.show", compact("user"));
    }

    public function edit(User $user)
    {
        return view("admin.users.edit", compact("user"));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => ["required", "string", "email", "max:255", Rule::unique("users", "email")->ignore($user->id)],
            "password" => "nullable|string|min:8|confirmed",
            "role" => ["required", Rule::in(["admin", "siswa"])],
            "nis" => ["nullable", "string", Rule::unique("users", "nis")->ignore($user->id)],
            "kelas" => "nullable|string|max:255",
            "poin" => "nullable|integer|min:0",
        ]);

        $userData = $request->except(["password", "password_confirmation"]);

        if ($request->filled("password")) {
            $userData["password"] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route("admin.users.index")
            ->with("success", "Pengguna berhasil diperbarui!");
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route("admin.users.index")
            ->with("success", "Pengguna berhasil dihapus!");
    }
}


