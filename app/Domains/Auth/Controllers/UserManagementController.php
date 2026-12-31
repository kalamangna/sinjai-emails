<?php

namespace App\Domains\Auth\Controllers;

use App\Shared\BaseController;
use App\Domains\Auth\Models\UserModel;
use Exception;

class UserManagementController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'User Login',
            'users' => $this->userModel->findAll()
        ];
        return view('auth/user_index', $data);
    }

    public function add()
    {
        $data = [
            'title' => 'Tambah User'
        ];
        return view('auth/user_add', $data);
    }

    public function store()
    {
        $username = trim($this->request->getPost('username') ?? '');
        $name = trim($this->request->getPost('name') ?? '');
        
        $rules = [
            'username'   => 'required|min_length[3]|max_length[20]|is_unique[users.username]',
            'password'   => 'required|min_length[6]',
            'role'       => 'required|in_list[admin,super_admin]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: ' . implode(', ', $this->validator->getErrors()));
        }

        $role = $this->request->getPost('role');

        $insertId = $this->userModel->insert([
            'username'   => $username,
            'name'       => $name ?: null,
            'password'   => $this->request->getPost('password'),
            'role'       => $role
        ]);

        helper('audit');
        log_audit('CREATE', 'User', $insertId, "Tambah user admin: {$username} (role: {$role})");

        $this->sendUserNotification('TAMBAH USER ADMIN', '👤', [
            ['Username', $username, '🪪'],
            ['Nama', $name ?: '-', '👤'],
            ['Role', $role, '🔐'],
        ]);

        return redirect()->to('/auth/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/auth/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit User',
            'user'  => $user
        ];
        return view('auth/user_edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/auth/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'username'   => "required|min_length[3]|max_length[20]|is_unique[users.username,id,{$id}]",
            'role'       => 'required|in_list[admin,super_admin]'
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: ' . implode(', ', $this->validator->getErrors()));
        }

        $name = trim($this->request->getPost('name') ?? '');

        $data = [
            'username'   => $this->request->getPost('username'),
            'name'       => $name ?: null,
            'role'       => $this->request->getPost('role')
        ];

        $passwordChanged = (bool) $this->request->getPost('password');
        if ($passwordChanged) {
            $data['password'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $data);

        $roleInfo = $user['role'] !== $data['role']
            ? "{$user['role']} → {$data['role']}"
            : $data['role'];

        helper('audit');
        log_audit('UPDATE', 'User', $id, "Ubah user admin: {$data['username']} (role: {$roleInfo}, password: " . ($passwordChanged ? 'diubah' : 'tetap') . ")");

        $this->sendUserNotification('UBAH USER ADMIN', '✏️', [
            ['Username', $data['username'], '🪪'],
            ['Role', $roleInfo, '🔐'],
            ['Password', $passwordChanged ? 'Diubah' : 'Tetap', '🔑'],
        ]);

        return redirect()->to('/auth/users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (session()->get('id') == $id) {
            return redirect()->to('/auth/users')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user = $this->userModel->find($id);
        $this->userModel->delete($id);

        if ($user) {
            helper('audit');
            log_audit('DELETE', 'User', $id, "Hapus user admin: " . ($user['username'] ?? '-') . " (role: " . ($user['role'] ?? '-') . ")");

            $this->sendUserNotification('HAPUS USER ADMIN', '🗑️', [
                ['Username', $user['username'] ?? '-', '🪪'],
                ['Nama', $user['name'] ?: '-', '👤'],
                ['Role', $user['role'] ?? '-', '🔐'],
            ]);
        }

        return redirect()->to('/auth/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function sendUserNotification(string $title, string $emoji, array $fields): void
    {
        try {
            $esc = static fn ($val) => htmlspecialchars((string) $val, ENT_NOQUOTES, 'UTF-8');
            $executor = session()->get('name') ?: (session()->get('username') ?: 'Admin');

            $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
            $builder->setTitle($title, $emoji);

            foreach ($fields as [$label, $value, $icon]) {
                $builder->addKeyValue($label, $esc($value), $icon);
            }

            $builder->addKeyValue('Admin', $esc($executor), '👤');

            $telegram = new \App\Shared\Libraries\TelegramLibrary();
            $telegram->sendMessage($builder->build());
        } catch (\Throwable $te) {
            log_message('error', 'Failed to send Telegram notification for user management: ' . $te->getMessage());
        }
    }
}

