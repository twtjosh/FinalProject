<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $allowedFields    = ['post_id', 'user_id', 'body'];

    protected $validationRules = [
        'body' => 'required|min_length[1]|max_length[2000]',
    ];

    public function getForPost(int $postId): array
    {
        return $this->select('comments.*, users.username')
            ->join('users', 'users.id = comments.user_id')
            ->where('post_id', $postId)
            ->orderBy('comments.created_at', 'ASC')
            ->findAll();
    }
}
