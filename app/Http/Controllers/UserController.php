<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECK ADMIN
    |--------------------------------------------------------------------------
    */

    private function checkAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdmin(),
            403,
            'Akses ditolak.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = $request->search;

        $users = User::when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");

            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view(
            'akun.index',
            compact(
                'users',
                'search'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->checkAdmin();

        return view('akun.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email',

            'role' => 'required|in:Pradana,Kerani,Pengurus,Pembina,Pelatih',
            'password' => 'required|min:6|confirmed',

        ], [

            'name.required' => 'Nama jabatan wajib diisi.',

            'email.required' => 'Email wajib diisi.',

            'email.unique' => 'Email sudah digunakan.',

            'role.required' => 'Role wajib dipilih.',

            'password.required' => 'Password wajib diisi.',

            'password.confirmed' => 'Konfirmasi password tidak sesuai.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | SATU ROLE SATU AKUN
        |--------------------------------------------------------------------------
        */

        if ($request->role !== 'Pengurus') {

        if (User::where('role', $request->role)->exists()) {

            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role tersebut sudah memiliki akun.'
                ]);

        }

    }

        User::create([

            'name' => $request->name,

            'email' => $request->email,

            'role' => $request->role,

            'password' => Hash::make($request->password),

        ]);

        return redirect()

            ->route('kelola-akun.index')

            ->with(
                'success',
                'Akun berhasil ditambahkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(User $kelola_akun)
    {
        $this->checkAdmin();

        $akun = $kelola_akun;

        return view(
            'akun.edit',
            compact('akun')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $kelola_akun
    ) {

        $this->checkAdmin();

        $akun = $kelola_akun;

        $request->validate([

            'name' => 'required',

            'email' =>
            'required|email|unique:users,email,' . $akun->id,

            'role' => 'required|in:Pradana,Kerani,Pengurus,Pembina,Pelatih',

        ]);

        /*
        |--------------------------------------------------------------------------
        | ROLE SUDAH DIGUNAKAN
        |--------------------------------------------------------------------------
        */

        $existing = false;

        if ($request->role !== 'Pengurus') {

            $existing = User::where('role', $request->role)
                ->where('id', '!=', $akun->id)
                ->exists();

        }

        if ($existing) {

            return back()

                ->withInput()

                ->withErrors([

                    'role' =>
                    'Role tersebut sudah digunakan akun lain.'

                ]);

        }

        $akun->update([

            'name' => $request->name,

            'email' => $request->email,

            'role' => $request->role,

        ]);

        /*
        |--------------------------------------------------------------------------
        | PASSWORD
        |--------------------------------------------------------------------------
        */

        if ($request->filled('password')) {

            $request->validate([

                'password' => 'min:6|confirmed'

            ]);

            $akun->update([

                'password' =>
                Hash::make($request->password)

            ]);

        }

        return redirect()

            ->route('kelola-akun.index')

            ->with(
                'success',
                'Akun berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(User $kelola_akun)
    {
        $this->checkAdmin();

        if (
            auth()->id() == $kelola_akun->id
        ) {

            return redirect()

                ->route('kelola-akun.index')

                ->with(
                    'error',
                    'Anda tidak dapat menghapus akun sendiri.'
                );

        }

        $kelola_akun->delete();

        return redirect()

            ->route('kelola-akun.index')

            ->with(
                'success',
                'Akun berhasil dihapus.'
            );
    }
}