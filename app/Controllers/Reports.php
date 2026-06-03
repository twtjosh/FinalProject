<?php

namespace App\Controllers;

class Reports extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        $stats = $db->query(
            'SELECT u.username, COUNT(p.id) AS post_count, MAX(p.created_at) AS latest_post
             FROM users u
             LEFT JOIN posts p ON p.user_id = u.id
             GROUP BY u.id, u.username
             ORDER BY post_count DESC',
        )->getResultArray();

        $totals = [
            'users'    => $db->table('users')->countAllResults(),
            'posts'    => $db->table('posts')->countAllResults(),
            'comments' => $db->table('comments')->countAllResults(),
        ];

        return view('reports/index', [
            'title'  => 'Board Activity',
            'stats'  => $stats,
            'totals' => $totals,
        ]);
    }
}
