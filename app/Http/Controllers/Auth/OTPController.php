<?php 

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Auth\ChangePasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\OTPMail;

class OTPController extends Controller
{
    /**
     * Ambil daftar akun yang diizinkan login
     * Ini akan membaca dari file password permanent jika ada
     */
    private function getAllowedAccounts()
    {
        // Menggunakan method dari ChangePasswordController untuk konsistensi
        $changePasswordController = new ChangePasswordController();
        return $changePasswordController->getAllowedAccounts();
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function sendOTP(Request $request) 
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ambil daftar akun (termasuk password yang sudah diubah permanent)
        $allowedAccounts = $this->getAllowedAccounts();

        $email = $request->input('email');
        $password = $request->input('password');

        // Cek apakah email dan password cocok
        if (!isset($allowedAccounts[$email]) || $allowedAccounts[$email] !== $password) {
            return back()->with('error', 'Email atau password tidak cocok!');
        }

        // Jika lolos verifikasi → kirim OTP ke email yang login
        $otp = rand(100000, 999999);
        Session::put('otp', $otp);
        Session::put('email', $email);
        Session::put('otp_expires', now()->addMinutes(5)); // Tambah expire time

        // OTP selalu dikirim ke email admin (Zaidan)
        $adminEmail = 'zaidannaufalrasyid@gmail.com';
        $loginAttemptBy = $email; // Email yang sedang login
        
        // Cek apakah user menggunakan password yang sudah diubah
        $passwordStatus = $this->getPasswordStatus($email);
        
        $message = "Kode OTP untuk login: $otp\n\n";
        $message .= "Login attempt dari: $loginAttemptBy\n";
        $message .= "Status Password: $passwordStatus\n";
        $message .= "Password saat ini: {$allowedAccounts[$email]}\n";
        $message .= "Kode ini berlaku selama 5 menit.";
        
        Mail::raw($message, function ($mail) use ($adminEmail, $loginAttemptBy) {
            $mail->to($adminEmail)->subject('Kode OTP Login - ' . $loginAttemptBy);
        });

        return redirect()->route('verify')->with('success', 'OTP berhasil dikirim ke admin untuk verifikasi login: ' . $email);
    }

    /**
     * Cek status password user (default atau sudah diubah)
     */
    private function getPasswordStatus($email)
    {
        $defaultAccounts = [
            'zaidannaufalrasyid@gmail.com' => '123',
            'naufal@example.com' => '123',
        ];
        
        $currentAccounts = $this->getAllowedAccounts();
        
        if (isset($defaultAccounts[$email]) && isset($currentAccounts[$email])) {
            if ($defaultAccounts[$email] === $currentAccounts[$email]) {
                return "Default Password (123)";
            } else {
                return "Password Custom (Tersimpan Permanent)";
            }
        }
        
        return "Unknown Status";
    }

    public function showVerifyForm()
    {
        // Cek apakah OTP masih valid
        if (!Session::has('otp') || !Session::has('email')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah OTP sudah expired
        if (Session::has('otp_expires') && now()->gt(Session::get('otp_expires'))) {
            Session::forget(['otp', 'email', 'otp_expires']);
            return redirect()->route('login')->with('error', 'OTP telah expired, silakan login ulang');
        }

        return view('auth.verify');
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        // Cek apakah OTP masih ada di session
        if (!Session::has('otp') || !Session::has('email')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah OTP sudah expired
        if (Session::has('otp_expires') && now()->gt(Session::get('otp_expires'))) {
            Session::forget(['otp', 'email', 'otp_expires']);
            return redirect()->route('login')->with('error', 'OTP telah expired, silakan login ulang');
        }

        if ($request->input('otp') == Session::get('otp')) {
            $email = Session::get('email');

            // Buat atau cari user berdasarkan email
            $user = User::firstOrCreate(['email' => $email], [
                'name' => $this->getUserNameByEmail($email),
                'password' => bcrypt('otpdefault'),
            ]);

            Auth::login($user);

            // Hapus session OTP setelah berhasil login
            Session::forget(['otp', 'email', 'otp_expires']);
            
            return redirect('/')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'OTP salah, silakan coba lagi');
    }

    public function resend(Request $request) 
    {
        // Cek apakah masih ada session email
        $email = Session::get('email');
        
        if (!$email) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah baru saja mengirim OTP (rate limiting)
        if (Session::has('last_otp_sent') && now()->diffInSeconds(Session::get('last_otp_sent')) < 30) {
            return redirect()->back()->with('error', 'Mohon tunggu 30 detik sebelum kirim ulang OTP');
        }

        // Buat ulang kode OTP
        $otp = rand(100000, 999999);
        Session::put('otp', $otp);
        Session::put('otp_expires', now()->addMinutes(5));
        Session::put('last_otp_sent', now());

        // OTP resend selalu ke email admin (Zaidan)
        $adminEmail = 'zaidannaufalrasyid@gmail.com';
        $loginAttemptBy = $email; // Email yang sedang login
        
        $passwordStatus = $this->getPasswordStatus($email);
        $allowedAccounts = $this->getAllowedAccounts();
        
        $message = "Kode OTP untuk login: $otp\n\n";
        $message .= "Login attempt dari: $loginAttemptBy\n";
        $message .= "Status Password: $passwordStatus\n";
        $message .= "Password saat ini: {$allowedAccounts[$email]}\n";
        $message .= "Kode ini berlaku selama 5 menit.";
        
        Mail::raw($message, function ($mail) use ($adminEmail, $loginAttemptBy) {
            $mail->to($adminEmail)->subject('Kode OTP Login (Resend) - ' . $loginAttemptBy);
        });

        return redirect()->back()->with('success', 'Kode OTP telah dikirim ulang ke admin untuk verifikasi: ' . $email);
    }

    // Helper function untuk mendapatkan nama user berdasarkan email
    private function getUserNameByEmail($email)
    {
        $userNames = [
            'zaidannaufalrasyid@gmail.com' => 'Zaidan Naufal Rasyid',
            'naufal@example.com' => 'Naufal',
            // Tambah mapping nama lainnya
        ];

        return $userNames[$email] ?? 'User OTP';
    }

    // Fungsi untuk logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Hapus semua session OTP jika ada
        Session::forget(['otp', 'email', 'otp_expires', 'last_otp_sent']);
        
        return redirect('/login')->with('success', 'Anda telah logout');
    }

    /**
     * Method untuk debugging - lihat current accounts
     * Hanya untuk development/testing
     */
    public function showCurrentAccounts()
    {
        if (Auth::check() && Auth::user()->email === 'zaidannaufalrasyid@gmail.com') {
            $accounts = $this->getAllowedAccounts();
            
            $defaultAccounts = [
                'zaidannaufalrasyid@gmail.com' => '123',
                'naufal@example.com' => '123',
            ];
            
            $accountStatus = [];
            foreach ($accounts as $email => $password) {
                $accountStatus[$email] = [
                    'password' => $password,
                    'is_default' => isset($defaultAccounts[$email]) && $defaultAccounts[$email] === $password,
                    'status' => isset($defaultAccounts[$email]) && $defaultAccounts[$email] === $password ? 'Default' : 'Custom (Permanent)'
                ];
            }
            
            return response()->json([
                'current_accounts' => $accounts,
                'account_details' => $accountStatus,
                'storage_info' => [
                    'type' => 'File Storage (Permanent)',
                    'location' => 'storage/app/passwords/user_passwords.json'
                ]
            ]);
        }
        
        return response()->json(['error' => 'Unauthorized'], 403);
    }
}