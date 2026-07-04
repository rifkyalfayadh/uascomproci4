# Tugas Praktikum - Google OAuth Login dengan CodeIgniter 4

## Ringkasan Pengerjaan (90 Menit)

### 1. Konfigurasi Environment (.env)
```env
CI_ENVIRONMENT = development
google.clientId = '1026774460004-8113f5ba4uhldsjimti8j6p6tprjr73o.apps.googleusercontent.com'
google.clientSecret = 'ISI_CLIENT_SECRET'
google.redirectUri = 'http://localhost:8080/auth/google-callback'
```

### 2. Routes (app/Config/Routes.php)
```php
// Auth
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::processLogin');
$routes->get('/login/google', 'Auth::google');
$routes->get('/auth/google-callback', 'Auth::googleCallback');
$routes->get('/logout', 'Auth::logout', ['filter' => 'auth']);
```

### 3. UserModel (app/Models/UserModel.php)
```php
protected $allowedFields = ['username', 'password', 'nama_lengkap', 'role', 'email', 'google_id', 'role_id', 'mahasiswa_id', 'dosen_id'];

public function findByEmail(string $email)
{
    $user = $this->where('email', $email)->first();
    if ($user && isset($user['role'])) {
        $user['role_name'] = $user['role'];
    }
    return $user;
}
```

### 4. Auth Controller - Google Methods (app/Controllers/Auth.php)
```php
use Google\Client as GoogleClient;
use Google\Service\Oauth2;

private function getGoogleClient()
{
    $client = new GoogleClient();
    $client->setClientId((string) env('google.clientId'));
    $client->setClientSecret((string) env('google.clientSecret'));
    $client->setRedirectUri((string) env('google.redirectUri'));
    $client->addScope('email');
    $client->addScope('profile');
    $client->setPrompt('select_account');
    return $client;
}

public function google()
{
    $client = $this->getGoogleClient();
    return redirect()->to($client->createAuthUrl());
}

public function googleCallback()
{
    $code = $this->request->getGet('code');
    if (!$code) {
        return redirect()->to('/login')->with('error', 'Login Google gagal');
    }

    try {
        $client = $this->getGoogleClient();
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            return redirect()->to('/login')->with('error', 'Google Error: ' . $token['error_description']);
        }

        $client->setAccessToken($token);
        $oauth2 = new Oauth2($client);
        $googleUser = $oauth2->userinfo->get();

        $email = $googleUser->email ?? null;
        $googleId = $googleUser->id ?? null;

        if (!$email) {
            return redirect()->to('/login')->with('error', 'Tidak bisa mendapatkan email dari Google');
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Email ' . $email . ' belum terdaftar di sistem');
        }

        if (empty($user['google_id']) && $googleId) {
            $userModel->update($user['id'], ['google_id' => $googleId]);
        }

        session()->set([
            'logged_in'    => true,
            'id_user'      => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'] ?? $user['username'] ?? 'User',
            'role'         => $user['role_name'] ?? $user['role'] ?? 'user',
            'email'        => $email,
        ]);

        return redirect()->to('/dashboard');
    } catch (\Exception $e) {
        return redirect()->to('/login')->with('error', 'Error: ' . $e->getMessage());
    }
}
```

### 5. Login View - Google Button (app/Views/auth/login.php)
```html
<div class="row">
    <div class="col-12">
        <a href="<?= base_url('/login/google') ?>" class="btn btn-danger btn-block">
            <i class="fab fa-google mr-2"></i> Login dengan Google
        </a>
    </div>
</div>
```

### 6. UserAdmin Controller - Email Management (app/Controllers/UserAdmin.php)
```php
// Tambah/Edit User dengan Email
$rules = [
    'username'     => 'required|min_length[3]|is_unique[users.username]',
    'password'     => 'required|min_length[6]',
    'nama_lengkap' => 'required|min_length[3]',
    'email'        => 'permit_empty|valid_email|is_unique[users.email]',
    'role'         => 'required|in_list[admin]',
];

$this->userModel->insert([
    'username'     => (string) $this->request->getPost('username'),
    'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
    'nama_lengkap' => (string) $this->request->getPost('nama_lengkap'),
    'email'        => (string) $this->request->getPost('email'),
    'role'         => (string) $this->request->getPost('role'),
]);
```

### 7. Database Schema (users table)
```sql
ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL UNIQUE;
ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL;
```

---

## Langkah Pengerjaan Tugas

### A. Setup Google Cloud Console
1. Buat project di Google Cloud Console
2. Enable Google+ API atau Google People API
3. Buat OAuth 2.0 Credentials
4. Set Authorized redirect URI: `http://localhost:8080/auth/google-callback`
5. Copy Client ID dan Client Secret ke .env

### B. Setup Database
1. Pastikan tabel `users` punya kolom `email` dan `google_id`
2. Isi email untuk user yang akan login via Google

### C. Testing Flow
1. Akses `/login`
2. Klik "Login dengan Google"
3. Pilih akun Google
4. Jika email terdaftar → masuk dashboard
5. Jika email belum terdaftar → error message

### D. Kelola Admin (Nilai Plus)
1. Login dengan username/password
2. Masuk ke `/user-admin`
3. Edit user → tambahkan email Google
4. Simpan, lalu coba login dengan Google

---

## Deliverables untuk Dosen

### Yang Perlu Divideokan:
1. **Consent Screen**: Tampilan saat memilih akun Google
2. **Route**: Penjelasan route di browser
3. **Database Users**: Struktur tabel users dengan kolom email
4. **Hasil Login Dashboard**: Sukses login dan masuk ke dashboard admin

### Upload ke YouTube
- Upload video demonstrasi
- Kirim link ke: **wp3lr@gmail.com**

### Kriteria Penilaian:
- Berhasil login dengan Google OAuth
- Email tidak terdaftar ditolak
- Session tersimpan dengan benar
- Nilai plus: Menu Kelola Admin berfungsi
