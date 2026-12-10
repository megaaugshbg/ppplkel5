<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AuthController extends Controller
{
    private const PESAN_BELUM_VERIFIKASI = 'Email belum diverifikasi. Cek inbox kamu atau kirim ulang email verifikasi.';

    /** Balasan kirim ulang selalu sama, supaya tidak membocorkan apakah email terdaftar. */
    private const PESAN_KIRIM_ULANG = 'Jika email terdaftar dan belum terverifikasi, kami sudah mengirim ulang link verifikasi.';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email belum benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $attempt = Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $request->boolean('remember')
        );

        if (! $attempt) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        // Dicek setelah password terbukti benar, jadi pesan ini hanya terlihat oleh pemilik akun.
        if (! $request->user()->hasVerifiedEmail()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->withErrors(['email' => self::PESAN_BELUM_VERIFIKASI])
                ->with('email_verifikasi', $credentials['email']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_depan'   => ['required', 'string', 'max:100'],
            'nama_belakang'=> ['nullable', 'string', 'max:100'],
            'alamat'       => ['required', 'string', 'max:255'],
            'jenis_kelamin'=> ['required', 'in:' . User::JK_LAKI . ',' . User::JK_PEREMPUAN],
            'nik'          => ['required', 'digits:16', 'unique:users,nik'],
            'no_hp'        => ['required', 'regex:/^[0-9]{8,13}$/'],
            'email'        => ['required', 'email', 'unique:users,email'],
            'password'     => ['required', 'min:8', 'confirmed'],
        ], [
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis kelamin wajib dipilih.',
            'nik.digits'      => 'NIK harus 16 digit angka.',
            'nik.unique'      => 'NIK sudah terdaftar.',
            'no_hp.regex'     => 'Nomor HP diisi tanpa +62, contoh: 81234567890.',
            'email.unique'    => 'Email sudah terdaftar.',
            'password.min'    => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Verifikasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'         => trim($data['nama_depan'] . ' ' . ($data['nama_belakang'] ?? '')),
            'email'        => $data['email'],
            'no_hp'        => '+62' . ltrim($data['no_hp'], '0'),
            'alamat'       => $data['alamat'],
            'jenis_kelamin'=> $data['jenis_kelamin'],
            'nik'          => $data['nik'],
            'password'     => $data['password'], // di-hash otomatis oleh casts()
            'status_verif' => false,
        ]);

        // Belum login: akun baru bisa dipakai setelah link di email dibuka.
        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $e) {
            // Akun sudah dibuat: jangan 500, arahkan ke halaman kirim ulang.
            report($e);

            return redirect()->route('verifikasi-email.info')
                ->with('email_verifikasi', $user->email)
                ->with('error', 'Email verifikasi belum terkirim. Coba kirim ulang.');
        }

        return redirect()->route('verifikasi-email.info')->with('email_verifikasi', $user->email);
    }

    public function infoVerifikasi()
    {
        return view('auth.verifikasi-email', ['email' => session('email_verifikasi')]);
    }

    /** Link dari email. Tanda tangan URL sudah diperiksa middleware 'signed'. */
    public function verifikasi(string $id, string $hash)
    {
        $user = User::find($id);
        abort_unless($user && hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('status', 'Email sudah terverifikasi. Silakan masuk.');
        }

        $user->markEmailAsVerified();

        return redirect()->route('login')->with('status', 'Email terverifikasi. Silakan masuk.');
    }

    public function kirimUlangVerifikasi(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email belum benar.',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user && ! $user->hasVerifiedEmail()) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (Throwable $e) {
                report($e); // gagal kirim tidak boleh mengubah balasan
            }
        }

        return redirect()->route('verifikasi-email.info')
            ->with('status', self::PESAN_KIRIM_ULANG)
            ->with('email_verifikasi', $data['email']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
