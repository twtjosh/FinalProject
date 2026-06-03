# Campus Bulletin Board

Campus notice board built with CodeIgniter 4. Browse and post announcements by category, reply on threads, upload images, and receive email when someone comments on your post.

## Setup

1. `composer install`
2. Copy `.env.example` to `.env` and set `app.baseURL` plus database settings.
3. Create a MySQL database, then:

```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

4. Serve the `public/` directory (Apache/Nginx) or use `php spark serve`.

Seeded account: `demo@campus.local` / `password123`

## Tests

```bash
vendor/bin/phpunit tests/app
```
