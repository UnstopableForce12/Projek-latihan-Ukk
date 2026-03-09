<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kategori;
use App\Models\InputAspirasi;

class SiswaController extends Controller
{
    public function login(Request $request) {
        $input = $request->validate([
            'nis' => ['string', 'max:10'],
            'password' => ['string', 'max:255']
        ], [
            'nis.max' => 'NIS tidak lebih dari 10 karakter',
            'password' => 'Password tidak lebih dari 100 karakter'
        ]);

        $remember = $request->has('remember');

        if (Auth::guard('siswa')->attempt($input, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('siswa.dashboard');
        } else {
            return back()->with('logintidakvalid', 'Login Tidak Valid');
        }
    }

    public function index() {
        $user_id = Auth::guard('siswa')->user()->nis;
        $input_aspirasi = InputAspirasi::with('tanggapan', 'kategori')->where('nis', $user_id)->paginate(10);
        $kategories = Kategori::all();

        return view('siswa.dashboard', compact(['input_aspirasi', 'kategories']));
    }

    public function logout(Request $request) {
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
