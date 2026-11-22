<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function index(Request $request)
    {
        return view('auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'staff') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role == 'customer') {
                return redirect()->route('home');
            }
        }

        return back();
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'no_telp' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ]);

        $currentCutomer = Customer::where('no_telp', $validated['no_telp'])->first();

        DB::beginTransaction();
        try {
            $user = User::create([
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);

            if ($currentCutomer) {
                $currentCutomer->update([
                    'user_id' => $user->id
                ]);
            } else {
                Customer::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'no_telp' => $validated['no_telp'],
                ]);
            }

            DB::commit();
            return back()->with('success', 'Data berhasil diproses!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error' => $th->getMessage()]);
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/');
    }
}