<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table            = 'posts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $allowedFields    = ['user_id', 'title', 'body', 'category', 'attachment'];

    protected $validationRules = [
        'title'    => 'required|min_length[3]|max_length[200]',
        'body'     => 'required|min_length[10]',
        'category' => 'required|in_list[announcement,event,lost_found,academic,general]',
    ];

    public function getWithAuthor(int $id): ?array
    {
        return $this->select('posts.*, users.username, users.avatar')
            ->join('users', 'users.id = posts.user_id')
            ->where('posts.id', $id)
            ->first();
    }

    public function getPaginatedList(
        ?string $search = null,
        ?string $category = null,
        ?int $authorId = null,
        int $perPage = 5,
    ): array {
        $this->select('posts.id, posts.title, posts.body, posts.category, posts.created_at, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC');

        if ($search !== null && $search !== '') {
            $this->like('posts.title', $search);
        }

        if ($category !== null && $category !== '' && array_key_exists($category, post_categories())) {
            $this->where('posts.category', $category);
        }

        if ($authorId !== null) {
            $this->where('posts.user_id', $authorId);
        }

        $posts = $this->paginate($perPage);

        return [
            'posts' => $posts,
            'pager' => $this->pager,
        ];
    }

    public function getRecent(int $limit = 5): array
    {
        return $this->select('posts.id, posts.title, posts.category, posts.created_at, users.username')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('posts.created_at', 'DESC')
            ->findAll($limit);
    }

    public function countByUser(int $userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }
}
