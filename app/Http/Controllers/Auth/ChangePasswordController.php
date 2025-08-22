<?php
// app/Http/Controllers/Auth/ChangePasswordController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ChangePasswordController extends Controller
{
    /**
     * File untuk menyimpan password yang sudah diubah
     */
    private $passwordFile = 'passwords/user_passwords.json';

    /**
     * Daftar akun default yang disimpan dalam kode
     * Format: email => password
     */
    private function getDefaultAccounts()
    {
        return [
            'zaidannaufalrasyid@gmail.com' => '123',
            'naufal@example.com' => '123',
            // Tambah email lain di sini jika ingin
        ];
    }

    /**
     * Get current accounts (default + updated passwords)
     */
    public function getAllowedAccounts()
    {
        $defaultAccounts = $this->getDefaultAccounts();
        
        // Baca password yang sudah diubah dari file
        if (Storage::exists($this->passwordFile)) {
            $updatedPasswords = json_decode(Storage::get($this->passwordFile), true);
            if (is_array($updatedPasswords)) {
                // Merge dengan default, prioritas ke updated passwords
                $defaultAccounts = array_merge($defaultAccounts, $updatedPasswords);
            }
        }
        
        return $defaultAccounts;
    }

    /**
     * Mapping nama user berdasarkan email
     */
    private function getUserNames()
    {
        return [
            'zaidannaufalrasyid@gmail.com' => 'Zaidan Naufal Rasyid',
            'naufal@example.com' => 'Naufal',
            // Tambah mapping nama lainnya
        ];
    }

    /**
     * Show the change password form
     */
    public function showChangePasswordForm()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        return view('auth.change-password-permanent');
    }

    /**
     * Handle the password change request
     */
    public function changePassword(Request $request)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validate the request - TIDAK ADA current_password
        $request->validate([
            'new_password' => 'required|min:3',
            'new_password_confirmation' => 'required|same:new_password',
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 3 karakter.',
            'new_password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'new_password_confirmation.same' => 'Konfirmasi password tidak sesuai.',
        ]);

        $userEmail = Auth::user()->email;
        $defaultAccounts = $this->getDefaultAccounts();

        // Cek apakah email user ada dalam daftar default
        if (!isset($defaultAccounts[$userEmail])) {
            return redirect()->back()->with('error', 'Akun Anda tidak memiliki akses untuk mengubah password.');
        }

        // Simpan password baru ke file secara permanen
        $this->savePasswordToFile($userEmail, $request->new_password);

        // Kirim notifikasi email ke admin
        $this->sendPasswordChangeNotification($userEmail, $request->new_password);

        // Log perubahan password
        Log::info('Password permanently changed for account: ' . $userEmail . ' at ' . now());

        return redirect()->back()->with('success', 'Password berhasil diubah secara permanen!');
    }

    /**
     * Simpan password ke file secara permanen
     */
    private function savePasswordToFile($email, $newPassword)
    {
        // Baca password yang sudah ada (jika ada)
        $updatedPasswords = [];
        if (Storage::exists($this->passwordFile)) {
            $existing = json_decode(Storage::get($this->passwordFile), true);
            if (is_array($existing)) {
                $updatedPasswords = $existing;
            }
        }

        // Update password untuk email ini
        $updatedPasswords[$email] = $newPassword;

        // Simpan kembali ke file
        Storage::put($this->passwordFile, json_encode($updatedPasswords, JSON_PRETTY_PRINT));

        // Pastikan file readable
        Storage::setVisibility($this->passwordFile, 'private');
    }

    /**
     * Kirim notifikasi email ke admin tentang perubahan password
     */
    private function sendPasswordChangeNotification($email, $newPassword)
    {
        $adminEmail = 'zaidannaufalrasyid@gmail.com';
        $userNames = $this->getUserNames();
        $userName = $userNames[$email] ?? 'Unknown User';

        $message = "NOTIFIKASI PERUBAHAN PASSWORD (PERMANEN)\n\n";
        $message .= "User: {$userName} ({$email})\n";
        $message .= "Password Baru: {$newPassword}\n";
        $message .= "Waktu: " . now()->format('d/m/Y H:i:s') . "\n";
        $message .= "Status: Password tersimpan permanen di file\n\n";
        $message .= "Password ini akan tetap berlaku hingga diubah lagi.";

        try {
            Mail::raw($message, function ($mail) use ($adminEmail, $userName) {
                $mail->to($adminEmail)->subject('Perubahan Password Permanen - ' . $userName);
            });
        } catch (\Exception $e) {
            Log::error('Failed to send password change notification: ' . $e->getMessage());
        }
    }

    /**
     * Get updated accounts (untuk digunakan di OTPController)
     * Method ini bisa dipanggil dari OTPController untuk mendapatkan password terbaru
     */
    public static function getUpdatedAccounts()
    {
        // Buat instance untuk akses method non-static
        $instance = new self();
        return $instance->getAllowedAccounts();
    }

    /**
     * Reset password ke default (untuk admin)
     */
    public function resetToDefault(Request $request)
    {
        // Hanya admin yang bisa reset ke default
        if (Auth::user()->email !== 'zaidannaufalrasyid@gmail.com') {
            return redirect()->back()->with('error', 'Hanya admin yang dapat mereset password.');
        }

        // Hapus file password custom
        if (Storage::exists($this->passwordFile)) {
            Storage::delete($this->passwordFile);
        }

        Log::info('All passwords reset to default by admin at ' . now());

        return redirect()->back()->with('success', 'Semua password telah direset ke default (123) secara permanen.');
    }

    /**
     * Reset password untuk user specific (untuk admin)
     */
    public function resetUserPassword(Request $request)
    {
        // Hanya admin yang bisa reset user password
        if (Auth::user()->email !== 'zaidannaufalrasyid@gmail.com') {
            return redirect()->back()->with('error', 'Hanya admin yang dapat mereset password user.');
        }

        $request->validate([
            'reset_email' => 'required|email',
        ]);

        $resetEmail = $request->reset_email;

        // Baca file password saat ini
        if (Storage::exists($this->passwordFile)) {
            $updatedPasswords = json_decode(Storage::get($this->passwordFile), true);
            if (is_array($updatedPasswords) && isset($updatedPasswords[$resetEmail])) {
                // Hapus password custom untuk user ini
                unset($updatedPasswords[$resetEmail]);
                
                // Simpan kembali
                if (empty($updatedPasswords)) {
                    Storage::delete($this->passwordFile);
                } else {
                    Storage::put($this->passwordFile, json_encode($updatedPasswords, JSON_PRETTY_PRINT));
                }

                Log::info("Password reset to default for user: {$resetEmail} by admin");
                return redirect()->back()->with('success', "Password untuk {$resetEmail} telah direset ke default (123).");
            }
        }

        return redirect()->back()->with('error', "User {$resetEmail} tidak memiliki password custom atau tidak ditemukan.");
    }

    /**
     * Lihat semua password saat ini (admin only)
     */
    public function viewAllPasswords()
    {
        // Hanya admin yang bisa melihat semua password
        if (!Auth::check() || Auth::user()->email !== 'zaidannaufalrasyid@gmail.com') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $allAccounts = $this->getAllowedAccounts();
        $defaultAccounts = $this->getDefaultAccounts();
        $userNames = $this->getUserNames();

        $passwordData = [];
        foreach ($allAccounts as $email => $password) {
            $passwordData[] = [
                'email' => $email,
                'name' => $userNames[$email] ?? 'Unknown',
                'password' => $password,
                'is_default' => isset($defaultAccounts[$email]) && $defaultAccounts[$email] === $password,
                'status' => isset($defaultAccounts[$email]) && $defaultAccounts[$email] === $password ? 'Default' : 'Custom'
            ];
        }

        return view('auth.admin-passwords', compact('passwordData'));
    }
}