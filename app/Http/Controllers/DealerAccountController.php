<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfileUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

class DealerAccountController extends Controller
{
    public function index()
    {
        return view('dealer_accounts.index');
    }

    public function create()
    {
        return view('dealer_accounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'Dealer',
            ]);

        ProfileUsers::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
            ]);

        return redirect()->route('dealer-accounts.index')->with('success', 'Akun Dealer berhasil dibuat.');
    }

    public function edit(User $dealerAccount)
    {
        return view('dealer_accounts.edit', ['user' => $dealerAccount]);
    }

    public function update(Request $request, User $dealerAccount)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $dealerAccount->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()], // Password opsional
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $dealerAccount->update($updateData);

        return redirect()->route('dealer-accounts.index')->with('success', 'Akun Dealer berhasil diperbarui.');
    }

    public function destroy(User $dealerAccount)
    {
        $dealerAccount->delete();
        return redirect()->route('dealer-accounts.index')->with('success', 'Akun Dealer berhasil dihapus.');
    }

    public function getData(Request $request)
    {
        $users = User::where('role', 'dealer')->select(['id', 'name', 'email', 'created_at']);

        $totalData = $users->count();
        $query = $users;

        if ($request->has('search') && !empty($request->input('search')['value'])) {
            $searchValue = $request->input('search')['value'];
            $query->where(function($q) use ($searchValue) {
                $q->where('name', 'LIKE', "%{$searchValue}%")
                  ->orWhere('email', 'LIKE', "%{$searchValue}%");
            });
        }
        
        $totalFiltered = $query->count();
        
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $data = $query->offset($start)->limit($length)->get();
        
        return response()->json([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ]);
    }
}