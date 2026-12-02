# Personal Portfolio

PHP/MySQL portfolio website with a shared public navigation and footer.

## Public pages

The shared navigation links to the portfolio sections, search, legal pages, sitemap, forum, and the sitewide AI chat widget. The content library supplies published entries for services, skills, education, experience, certificates, testimonials, and legal pages. Search results and the HTML sitemap are generated from published content. Other routes may still be scaffold pages.

## Admin content library

Use **Admin → Content** to create, edit, publish, unpublish, or delete portfolio entries. Choose **About post** to publish an article in the About page's “My Story” section. Choose other matching content types for the portfolio sections. For the two editable legal pages, choose **Legal page** and use the exact slug `privacy-policy` or `terms-and-conditions`. Draft content is not shown publicly.

Add a featured image with an HTTP(S) image URL or upload a JPEG, PNG, GIF, or WebP file (maximum 5 MB). Uploaded images are validated and saved under `uploads/content/`.
The admin-only `POST /api/upload.php` endpoint uses the same validation and accepts one image in the `file` or `featured_image_file` multipart field, with an admin CSRF token.

Apply the content-type migration to existing databases before creating About posts:

```text
mysql -u <database-user> -p <database-name> < database/migrations/011_content_about_posts.sql
```

## Public content API

`GET /api/content.php` returns published content only, excluding scheduled or expired entries. Filter by type, paginate lists, or request a single item by slug:

```text
/api/content.php?type=blog&page=1&per_page=20
/api/content.php?type=project&slug=portfolio-site
```

`per_page` is limited to 50. List responses include pagination metadata; detail responses include the full content body.

## Admin activity log

The admin activity log records successful sign-ins, content changes, forum moderation, contact-message actions, and social-link updates. Apply its schema migration to an existing database:

```text
mysql -u <database-user> -p <database-name> < database/migrations/009_admin_activity_logs.sql
```

## Site analytics

The public footer records page views as daily aggregates. It stores public page paths and external referrer hostnames only; it does not store IP addresses, cookies, or visitor fingerprints, and it respects browser Do Not Track and Global Privacy Control settings. Admins can view the last 30 days in **Analytics → Page Views**. Apply the migration to an existing database:

```text
mysql -u <database-user> -p <database-name> < database/migrations/005_analytics.sql
```

## Blog comments

Visitors can comment on published blog posts. New comments stay pending until approved under **Blog Comments** in the admin panel. Apply the migration to an existing database:

```text
mysql -u <database-user> -p <database-name> < database/migrations/012_blog_comments.sql
```

## Admin notifications API

`GET /api/notifications.php` requires an active administrator session. It returns counts and up to 20 recent alerts for unread contact messages, pending blog comments, and pending forum topics or replies. Alerts are derived from those records and clear when the corresponding message is read or submission is moderated; no separate notification table is used.

## Newsletter subscriptions

The newsletter API accepts a valid email address and requires explicit consent. Fetch a session CSRF token with `GET /api/newsletter.php`, then send `POST /api/newsletter.php` with `email`, `consent: true`, and the returned `csrf_token` (or send it in the `X-CSRF-TOKEN` header). Subscriptions are stored once per email; this endpoint does not send newsletter email. For existing databases, apply:

```text
mysql -u <database-user> -p <database-name> < database/migrations/014_newsletter_subscribers.sql
```

## Administrator password recovery

Apply the reset-token table migration to an existing database:

```text
mysql -u <database-user> -p <database-name> < database/migrations/010_admin_password_resets.sql
```

Configure these environment variables for the web server and restart it:

- `APP_BASE_URL`: the absolute public site URL, including any installation subdirectory (for example, `https://example.com`).
- `MAIL_FROM_ADDRESS`: a valid sender address.
- `MAIL_FROM_NAME`: optional sender name; defaults to `Personal Portfolio`.

For Apache, add values like these to the active virtual host or `httpd.conf`:

```apache
SetEnv APP_BASE_URL "https://example.com"
SetEnv MAIL_FROM_ADDRESS "noreply@example.com"
SetEnv MAIL_FROM_NAME "Personal Portfolio"
```

Password reset messages use PHP's `mail()` function, so configure a working mail transport in PHP/the hosting environment. Reset tokens are single-use, expire after 30 minutes, and are stored only as hashes.

## Forum

Guest discussions and replies are saved as pending and are not shown publicly until approved. Administrators can review them in **Admin → Forum Moderation**.

Apply the forum schema to the configured database:

```text
mysql -u <database-user> -p <database-name> < database/migrations/008_public_forum.sql
```

## AI assistant

The AI chat widget is included by the shared public footer. It uses `api/ai-token.php` for a session CSRF token and sends questions to `api/ai.php`. Configure the AI provider in the existing application configuration and apply the AI assistant database migration before enabling it.