<?php

namespace App\Controllers;

use App\Models\CommentModel;
use App\Models\PostModel;
use CodeIgniter\HTTP\RedirectResponse;

class Posts extends BaseController
{
    protected PostModel $postModel;
    protected CommentModel $commentModel;

    public function __construct()
    {
        $this->postModel    = new PostModel();
        $this->commentModel = new CommentModel();
    }

    public function index(): string
    {
        $q        = $this->request->getGet('q');
        $category = $this->request->getGet('category');
        $authorId = null;

        if ($this->request->getGet('author') === 'me' && is_logged_in()) {
            $authorId = current_user_id();
        }

        $result = $this->postModel->getPaginatedList($q, $category, $authorId, 5);

        $pagerQueries = array_values(array_filter([
            ($q !== null && $q !== '') ? 'q' : null,
            ($category !== null && $category !== '') ? 'category' : null,
            $authorId !== null ? 'author' : null,
        ]));

        if ($pagerQueries !== []) {
            $result['pager']->only($pagerQueries);
        }

        return view('posts/index', [
            'title'       => $authorId ? 'My Posts' : 'Campus Board',
            'posts'       => $result['posts'],
            'pager'       => $result['pager'],
            'search'      => $q,
            'category'    => $category,
            'myPosts'     => $authorId !== null,
            'currentPage' => $result['pager']->getCurrentPage(),
            'total'       => $result['pager']->getTotal(),
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        $post = $this->postModel->getWithAuthor($id);

        if ($post === null) {
            return redirect()->to('/posts')->with('error', 'Post not found.');
        }

        return view('posts/show', [
            'title'    => esc($post['title']),
            'post'     => $post,
            'comments' => $this->commentModel->getForPost($id),
        ]);
    }

    public function createForm(): string|RedirectResponse
    {
        if (! is_logged_in()) {
            return redirect()->to('/login')->with('error', 'Please log in to create a post.');
        }

        return view('posts/create', [
            'title'      => 'New Notice',
            'categories' => post_categories(),
        ]);
    }

    public function create(): RedirectResponse|string
    {
        if (! is_logged_in()) {
            return redirect()->to('/login');
        }

        $rules = $this->postModel->getValidationRules();

        if (! $this->validate($rules)) {
            return view('posts/create', [
                'title'      => 'New Notice',
                'categories' => post_categories(),
                'errors'     => $this->validator->getErrors(),
            ]);
        }

        $userId = current_user_id();

        if ($userId === null) {
            return redirect()->to('/login')->with('error', 'Your session expired. Please sign in again.');
        }

        $attachmentName = $this->handlePostAttachment();

        if (! $this->postModel->insert([
            'user_id'    => $userId,
            'title'      => $this->request->getPost('title'),
            'body'       => $this->request->getPost('body'),
            'category'   => $this->request->getPost('category'),
            'attachment' => $attachmentName,
        ])) {
            return redirect()->back()->withInput()->with('error', 'Could not publish your notice. Please try again.');
        }

        return redirect()->to('/posts')->with('success', 'Your notice has been published.');
    }

    protected function handlePostAttachment(): ?string
    {
        $file = $this->request->getFile('attachment');

        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (! $file->isValid()) {
            return null;
        }

        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'], true)) {
            return null;
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return null;
        }

        $uploadDir = WRITEPATH . 'uploads/posts';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        return $newName;
    }
}
