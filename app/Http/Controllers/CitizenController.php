<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CitizenController extends Controller
{
    // Tampilkan daftar seluruh warga
    public function index()
    {
        $citizens = User::forCurrentTenant()->latest()->get();

        return view('admin.citizens.index', compact('citizens'));
    }

    // Form tambah warga baru oleh admin
    public function create()
    {
        return view('admin.citizens.create');
    }

    // Simpan data warga baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'nik' => 'required|string|unique:users',
            'phone' => 'required|string',
            'address' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nik' => $request->nik,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'role' => 'warga',
            'is_verified' => true, // Otomatis terverifikasi jika didaftarkan admin
            'subscription_id' => TenantContext::subscriptionId(),
        ]);

        return redirect()->route('admin.citizens.index')->with('success', 'Data warga berhasil ditambahkan!');
    }

    // Form edit data warga
    public function edit($id)
    {
        $citizen = User::forCurrentTenant()->findOrFail($id);

        return view('admin.citizens.edit', compact('citizen'));
    }

    // Perbarui data warga
    public function update(Request $request, $id)
    {
        $citizen = User::forCurrentTenant()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'nik' => 'required|string|unique:users,nik,'.$id,
            'phone' => 'required|string',
            'address' => 'required|string',
            'role' => 'sometimes|in:admin,warga',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'nik' => $request->nik,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->has('role')) {
            if ($citizen->is(Auth::user()) && $request->input('role') !== $citizen->role) {
                return back()->withErrors(['role' => 'Anda tidak dapat mengubah hak akses akun sendiri.'])->withInput();
            }

            if ($citizen->role === 'admin' && $request->input('role') !== 'admin' && User::forCurrentTenant()->where('role', 'admin')->count() <= 1) {
                return back()->withErrors(['role' => 'Setidaknya harus ada satu akun admin.'])->withInput();
            }

            $data['role'] = $request->input('role');
        }

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $citizen->update($data);

        return redirect()->route('admin.citizens.index')->with('success', 'Data warga berhasil diperbarui!');
    }

    // Hapus data warga
    public function destroy($id)
    {
        $citizen = User::forCurrentTenant()->findOrFail($id);

        if ($citizen->is(Auth::user())) {
            return back()->withErrors(['account' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        if ($citizen->subscription()->exists()) {
            return back()->withErrors(['account' => 'Akun pemilik langganan tidak dapat dihapus dari pengelolaan warga.']);
        }

        if ($citizen->role === 'admin' && User::forCurrentTenant()->where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['account' => 'Setidaknya harus ada satu akun admin.']);
        }

        $citizen->delete();

        return redirect()->route('admin.citizens.index')->with('success', 'Data warga berhasil dihapus!');
    }
}
