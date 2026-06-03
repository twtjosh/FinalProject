<?php

if (! function_exists('current_user_id')) {
    function current_user_id(): ?int
    {
        $id = session()->get('user_id');

        if ($id === null || $id === false || $id === '') {
            return null;
        }

        $id = (int) $id;

        return $id > 0 ? $id : null;
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        $userId = current_user_id();

        if ($userId === null) {
            return false;
        }

        $user = (new \App\Models\UserModel())->find($userId);

        if ($user === null) {
            session()->remove(['user_id', 'username']);

            return false;
        }

        return true;
    }
}

if (! function_exists('current_username')) {
    function current_username(): ?string
    {
        $name = session()->get('username');

        if ($name !== null) {
            return (string) $name;
        }

        $userId = current_user_id();
        if ($userId === null) {
            return null;
        }

        $user = (new \App\Models\UserModel())->find($userId);
        if ($user !== null) {
            session()->set('username', $user['username']);

            return $user['username'];
        }

        return null;
    }
}
