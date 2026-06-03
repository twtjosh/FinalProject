<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Profile extends BaseController
{
    public function index(): string|RedirectResponse
    {
        if (! is_logged_in()) {
            return redirect()->to('/login');
        }

        $user = (new UserModel())->find(current_user_id());

        return view('profile/index', [
            'title' => 'Profile',
            'user'  => $user,
        ]);
    }

    public function update(): RedirectResponse
    {
        if (! is_logged_in()) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('avatar');

        if ($file === null || ! $file->isValid()) {
            return redirect()->to('/profile')->with('error', 'Please choose a valid image file.');
        }

        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'], true)) {
            return redirect()->to('/profile')->with('error', 'Only JPEG and PNG images are allowed.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->to('/profile')->with('error', 'Image must be 2MB or smaller.');
        }

        $uploadDir = WRITEPATH . 'uploads/avatars';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $userModel = new UserModel();
        $userModel->update(current_user_id(), ['avatar' => $newName]);

        return redirect()->to('/profile')->with('success', 'Avatar uploaded successfully.');
    }
}
