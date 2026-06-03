<?php

namespace App\Controllers;

use App\Models\CommentModel;
use App\Models\PostModel;
use CodeIgniter\HTTP\RedirectResponse;

class Comments extends BaseController
{
    public function store(int $postId): RedirectResponse
    {
        if (! is_logged_in()) {
            return redirect()->to('/login')->with('error', 'Please log in to comment.');
        }

        $postModel = new PostModel();
        $post      = $postModel->getWithAuthor($postId);

        if ($post === null) {
            return redirect()->to('/posts')->with('error', 'Post not found.');
        }

        $commentModel = new CommentModel();
        if (! $this->validate($commentModel->getValidationRules())) {
            return redirect()->to('/posts/' . $postId)->with('error', 'Please enter a reply.');
        }

        $commenterId = current_user_id();

        $commentModel->insert([
            'post_id' => $postId,
            'user_id' => $commenterId,
            'body'    => $this->request->getPost('body'),
        ]);

        if ((int) $post['user_id'] !== $commenterId) {
            $this->notifyPostAuthor($post, $this->request->getPost('body'));
        }

        return redirect()->to('/posts/' . $postId)->with('success', 'Reply posted.');
    }

    protected function notifyPostAuthor(array $post, string $commentPreview): void
    {
        $author = (new \App\Models\UserModel())->find($post['user_id']);

        if ($author === null || empty($author['email'])) {
            return;
        }

        $emailService = service('email');
        $emailService->setFrom(
            env('email.fromEmail', 'noreply@campus.local'),
            env('email.fromName', 'Campus Bulletin Board'),
        );
        $emailService->setTo($author['email']);
        $emailService->setSubject('New reply on: ' . $post['title']);

        $preview = mb_strlen($commentPreview) > 200
            ? mb_substr($commentPreview, 0, 200) . '…'
            : $commentPreview;

        $html = view('emails/comment_reply', [
            'postTitle' => $post['title'],
            'postUrl'   => base_url('posts/' . $post['id']),
            'preview'   => $preview,
        ], ['saveData' => true]);

        $emailService->setMessage($html);
        $emailService->setAltMessage(
            "Someone replied to your notice \"{$post['title']}\".\n\n"
            . "Reply preview: {$preview}\n\n"
            . 'View the conversation: ' . base_url('posts/' . $post['id']),
        );

        $sent = $emailService->send();
        log_message('info', 'Comment notification to {email}: ' . ($sent ? 'sent' : 'failed'));
    }
}
