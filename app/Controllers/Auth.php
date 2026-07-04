<?php

namespace App\Controllers;

use App\Models\UserModel;
use Google\Client as GoogleClient;
use Google\Service\Oauth2;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Login',
        ]);
    }

    public function processLogin()
    {
        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('username', $username)->first();

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        $stored = (string) ($user['password'] ?? '');
        $ok     = false;

        if (strlen($stored) === 32 && ctype_xdigit($stored)) {
            $ok = hash_equals($stored, md5($password));
        } elseif ($stored !== '') {
            $ok = password_verify($password, $stored);
        }

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->set([
            'id_user'      => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'         => $user['role'],
            'logged_in'    => true,
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function getGoogleClient()
    {
        $client = new GoogleClient();
        $client->setClientId((string) env('google.clientId'));
        $client->setClientSecret((string) env('google.clientSecret'));
        $client->setRedirectUri((string) env('google.redirectUri'));
        $client->addScope('email');
        $client->addScope('profile');
        $client->setPrompt('select_account');

        // Nonaktifkan verifikasi SSL di localhost (development) agar tidak terkena cURL error 60 (SSL certificate issue)
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            $guzzleClient = new \GuzzleHttp\Client([
                'verify' => false,
            ]);
            $client->setHttpClient($guzzleClient);
        }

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
            return redirect()->to('/login')->with('error', 'Login Google gagal: tidak ada authorization code');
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
}

