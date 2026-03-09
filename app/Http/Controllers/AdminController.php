<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Siswa;
use App\Models\InputAspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login(Request $request) {

        $input = $request->validate([
            'username' => ['string', 'max:100'],
            'password' => ['string', 'max:100'],
        ], [
            'username.max' => 'Username tidak lebih dari 100 karakter',
            'password.max' => ''
        ]);
        $remember = $request->has('remember');

        if (Auth::guard('admin')->attempt($input, $remember)) {
            $request->session()->regenerate();
            return redirect(route('admin.dashboard'));
        } else {
            return back()->with('logintidakvalid', 'Login Tidak Valid');
        }
    }

    public function logout(Request $request) {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    
    public function index()
    {
        return view('admin.dashboard', [
            'inputAspirasi' => InputAspirasi::with(['kategori', 'tanggapan'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreadminRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateadminRequest $request, admin $admin)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(admin $admin)
    {
        //
    }
}
