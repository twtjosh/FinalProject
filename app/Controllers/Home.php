<?php

namespace App\Controllers;

use App\Models\PostModel;

class Home extends BaseController
{
    public function index(): string
    {
        $postModel = new PostModel();

        return view('home/index', [
            'title'       => 'Home',
            'recentPosts' => $postModel->getRecent(5),
        ]);
    }
}
