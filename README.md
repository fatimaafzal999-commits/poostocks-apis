 poostocks-core-laravel
 
> **Laravel 10 REST API backend** for a stock-social platform — powering feeds, profiles, instrument pages, notifications, and an admin panel via Laravel Nova.
 
---
 
## Table of Contents
 
- [Project Overview](#project-overview)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
- [Getting Started](#getting-started)
- [Environment Variables](#environment-variables)
- [Database](#database)
- [API Reference](#api-reference)
- [Authentication](#authentication)
- [Key Features](#key-features)
- [Broadcasting & Real-time](#broadcasting--real-time)
- [Admin Panel (Laravel Nova)](#admin-panel-laravel-nova)
- [Artisan Commands](#artisan-commands)
- [Testing](#testing)
- [Known Issues & Code Health](#known-issues--code-health)
- [Contributing](#contributing)
 
---
 
## Project Overview
 
`poostocks-core-laravel` is the backend service for a social-stock application where users create posts about financial instruments, follow each other, tag `$TICKER` symbols, comment, like, and receive notifications. It exposes a JSON REST API consumed by a separate client application (SPA or mobile app, not in this repository).
 
**Key responsibilities:**
 
- Social post feed with instrument tagging (`$TICKER` parsing), image uploads, GIF support, and nested comments
- User profiles, follow graph, and instrument watchlists
- Notification system with read/unread state and user preferences
- Post moderation (hide, report)
- Admin CRUD and analytics via Laravel Nova
- OAuth login (Twitter/Socialite)
- Real-time broadcasting via Pusher-compatible WebSocket server
 
---
 
## Tech Stack
 
### PHP / Laravel
 
| Package | Version |
|---|---|
| PHP | ^8.1 (Docker image: 8.2) |
| laravel/framework | v10.43.0 |
| laravel/sanctum | v3.3.3 |
| laravel/nova | 4.32.11 |
| laravel/socialite | v5.11.0 |
| santigarcor/laratrust | 8.2.2 |
| rebing/graphql-laravel | 9.1.0 |
| atymic/twitter | 3.2.0 |
| hashids/hashids | ^5.0 |
| guzzlehttp/guzzle | ^7.8 |
| pusher/pusher-php-server | ^7.2 |
| symfony/dom-crawler | ^6.3 |
 
### Node / Frontend Assets
 
| Package | Version |
|---|---|
| vite | ^4.0.0 |
| laravel-vite-plugin | ^0.8.0 |
| tailwindcss | ^3.1.0 |
| alpinejs | ^3.4.2 |
| axios | ^1.1.2 |
 
> **Note:** `resources/js/app.js` is an empty stub. There is no SPA in this repository. Vite is used only for Tailwind compilation and the Nova Twitter Tweet Search tool assets.
 
### Infrastructure (Docker / Sail)
 
| Service | Image / Version |
|---|---|
| PHP | 8.2 (custom Sail image) |
| Database | PostgreSQL 15 |
| Cache / Queues | Redis |
| Mail (dev) | Mailpit |
| WebSockets | Soketi (Pusher-compatible) |
| Search | Meilisearch |
 
---
 
## Architecture
 
```
poostocks-core-laravel/
├── app/
│   ├── Console/Commands/          # update:instruments, update:sp-companies
│   ├── Events/                    # Broadcasting events (PostsCreated, PostUpdated, NotificationUpdated)
│   ├── Http/
│   │   ├── Controllers/API/       # REST controllers
│   │   └── Resources/             # JSON API resources (PostResource, UserProfileResource, …)
│   ├── Models/                    # Eloquent models
│   ├── Nova/                      # Nova resources, dashboards, metrics
│   └── Providers/
│       ├── RouteServiceProvider   # Mounts all routes under /api prefix
│       └── NovaServiceProvider    # Nova gate (admin role check)
├── database/
│   ├── migrations/                # Full schema history
│   └── seeders/                   # RoleSeeder, InstrumentSeeder, etc.
├── nova-components/
│   └── TwitterTweetSearch/        # Custom Nova tool (Vue + webpack)
├── routes/
│   ├── api.php                    # Main JSON API (public + Sanctum-protected)
│   ├── auth.php                   # Breeze-style session auth (/api/auth/*)
│   └── web.php                    # OAuth callbacks, image render job
├── resources/
│   ├── css/app.css                # Tailwind entry
│   ├── js/app.js                  # Empty stub
│   └── views/                     # Mail templates + gainers/losers image blade
├── docker-compose.yml             # Sail stack
└── .env.example
```
 
The API client (SPA/mobile) communicates exclusively over HTTP with the `/api` prefix. No server-rendered frontend exists in this repo.
 
---
 
## Getting Started
 
### Prerequisites
 
- PHP >= 8.1 and Composer
- Node.js >= 16 and npm
- PostgreSQL 15 **or** MySQL (see [Database](#database))
- A valid **Laravel Nova** license key
 
### 1. Clone and configure environment
 
```bash
git clone <repo-url>
cd poostocks-core-laravel
cp .env.example .env
php artisan key:generate
```
 
### 2. Install PHP dependencies
 
Nova requires Composer authentication against `nova.laravel.com`. Add your credentials once:
 
```bash
composer config http-basic.nova.laravel.com <your-nova-email> <your-nova-license-key>
composer install
```
 
### 3. Configure the database
 
`.env.example` defaults to MySQL. The Docker Compose stack uses **PostgreSQL 15**. Pick one and update `.env` accordingly:
 
```dotenv
# For PostgreSQL (Sail / Docker):
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=poostocks
DB_USERNAME=sail
DB_PASSWORD=password
 
# For MySQL:
DB_CONNECTION=mysql
DB_PORT=3306
```
 
### 4. Run migrations and seeders
 
```bash
php artisan migrate
php artisan db:seed   # optional — seeds roles, instruments, etc.
```
 
### 5. Link storage
 
```bash
php artisan storage:link
```
 
### 6. Start the server
 
**Without Docker:**
```bash
php artisan serve
npm run dev   # optional — only needed for Tailwind / Nova tool assets
```
 
**With Docker (Sail):**
```bash
# Install the sail alias if needed
./vendor/bin/sail up
```
 
> After startup the API is available at `http://localhost/api`.
 
### 7. Build Nova Twitter tool assets (optional)
 
```bash
npm run build-twitter-tweet-search
```
 
---
 
## Environment Variables
 
All variables are documented in `.env.example`. Key groups:
 
| Group | Key Examples | Notes |
|---|---|---|
| App | `APP_NAME`, `APP_URL`, `APP_ENV`, `APP_KEY` | Required |
| Database | `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Align with your DB engine |
| Sanctum / CORS | `FRONTEND_URL`, `SANCTUM_STATEFUL_DOMAINS` | Must match your client origin |
| Broadcasting | `BROADCAST_DRIVER`, `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_HOST`, `PUSHER_PORT` | Use Soketi values for local dev |
| Mail | `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT` | Mailpit on port 1025 in Sail |
| Twitter OAuth | `TWITTER_CLIENT_ID`, `TWITTER_CLIENT_SECRET`, `TWITTER_CALLBACK_URL` | Required for OAuth login |
| Nova | `NOVA_LICENSE_KEY` | Required for admin panel |
| External | `OPENAI_API_KEY`, `TWITTER_SCRAPE_API` | Optional integrations |
 
---
 
## Database
 
### Schema overview
 
| Table | Purpose |
|---|---|
| `users` | Accounts (with OAuth source, import flag) |
| `posts` | Social posts (rich JSON description, GIF, parent thread) |
| `post_images` | Multi-image uploads per post |
| `instruments` | Stock/crypto tickers with financial metadata |
| `sewers` | Hashtag-style topic channels |
| `badges` | Sentiment/mood badges attached to posts |
| `comments` | Polymorphic — on posts and on other comments (replies) |
| `likes` | Polymorphic — on posts and comments |
| `follows` | User → user follow graph |
| `instrument_post` | Pivot: post ↔ instrument (with optional badge) |
| `instrument_user` | Pivot: user ↔ instrument watchlist |
| `post_sewer` | Pivot: post ↔ sewer |
| `post_user` | Pivot: post ↔ tagged users |
| `notifications` | In-app notifications (JSON data, morph to notifiable) |
| `notification_preferences` | Per-user notification toggle settings |
| `post_reports` | User reports on posts |
| `user_hidden_posts` | Per-user hidden post list |
| `metatags` | Polymorphic SEO/OG tags (on instruments, etc.) |
| `roles`, `permissions`, `role_user`, … | Laratrust RBAC tables |
| `personal_access_tokens` | Sanctum API tokens |
 
### Key model relationships
 
```
User
  ├── hasMany: Post, Comment, Like, PostReport
  ├── morphMany: Notification
  ├── hasOne: NotificationPreference
  ├── belongsToMany: User (follows), Instrument (watchlist), Post (hiddenPosts)
 
Post
  ├── belongsTo: User
  ├── belongsToMany: User (tagged), Instrument (pivot: badge_id), Sewer
  ├── morphMany: Comment, Like
  ├── hasMany: PostImage, PostReport
  └── self-referential: parentPost / childPosts
 
Comment
  ├── morphTo: commentable (Post or Comment)
  └── morphMany: Like
 
Instrument
  ├── belongsToMany: Post, User
  └── morphMany: Metatag
```
 
---
 
## API Reference
 
All routes are prefixed with `/api` (set in `RouteServiceProvider`).
 
### Public endpoints (no authentication required)
 
| Method | Path | Controller | Description |
|---|---|---|---|
| `GET` | `/posts/list` | `PostController::index` | Paginated post feed |
| `GET` | `/posts/find/{post}` | `PostController::show` | Single post by uid |
| `GET` | `/posts/comments/{postID}` | `CommentController::getCommentsByPost` | Comments for a post |
| `GET` | `/get-posts` | `PostController::index` | Alternate feed endpoint |
| `GET` | `/get-badge-list` | `GeneralController::badgeList` | All available badges |
| `GET` | `/get-instruments-list` | `GeneralController::instrumentList` | Search/list instruments |
| `GET` | `/get-trending-mood-list` | `GeneralController::trendingMoodList` | 7-day badge/mood stats |
| `GET` | `/get-sewers-list` | `GeneralController::sewerByName` | Search sewers by name |
| `GET` | `/get-users-list` | `AuthController::getUsersListByUsername` | Search users by username |
| `GET` | `/profile/{username}` | `GeneralController::userDetail` | Public profile + posts |
| `GET` | `/instrument/{symbol}` | `GeneralController::getInstrumentDetails` | Instrument page + posts |
| `GET` | `/get-filtered-instruments` | `GeneralController::filterInstrumentsByType` | Filter instruments by type |
| `GET` | `/popular-instruments` | `GeneralController::getPopularInstruments` | Top instruments by post count |
| `GET` | `/sewer/{sewer}` | `GeneralController::sewerDetail` | Sewer page + posts |
| `GET` | `/link-preview` | `LinkPreviewController::preview` | OG/meta preview from URL |
| `GET` | `/get-meta` | `GeneralController::getMeta` | Title/description from domain |
 
### Authenticated endpoints (`auth:sanctum`)
 
#### Posts
 
| Method | Path | Description |
|---|---|---|
| `GET` | `/posts-auth/list` | Feed (excludes hidden posts) |
| `GET` | `/posts-auth/find/{post}` | Post detail (auth-aware) |
| `GET` | `/posts-auth/comments/{postID}` | Comments (auth-aware) |
| `GET` | `/posts` | Resource index |
| `POST` | `/posts` | Create post (images, instruments, sewers, tagged users) |
| `PUT` | `/posts/{post}` | Update post |
| `DELETE` | `/posts/{post}` | Delete post |
| `POST` | `/posts/{postID}/hide` | Toggle hide post |
| `POST` | `/posts/{postId}/report` | Report + hide post |
| `POST` | `/posts/{post}/like` | Like / unlike post |
 
#### Comments
 
| Method | Path | Description |
|---|---|---|
| `POST` | `/posts/{post}/comments` | Add top-level comment |
| `POST` | `/comments/replies/{post}/{comment}` | Reply to a comment |
| `POST` | `/comment/update/{comment}` | Update comment |
| `DELETE` | `/comment/delete/{comment}` | Delete comment |
| `POST` | `/comments/{comment}/like` | Like / unlike comment |
 
#### User & Profile
 
| Method | Path | Description |
|---|---|---|
| `GET` | `/user` | Current user profile resource |
| `POST` | `/user/update` | Update profile / upload avatar |
| `DELETE` | `/user/delete` | Delete account |
| `POST` | `/change-password` | Change password |
| `GET` | `/auth/profile/{username}` | Profile (auth-aware) |
| `GET/POST` | `/user/notification-preferences` | Get / update notification preferences |
 
#### Social Graph
 
| Method | Path | Description |
|---|---|---|
| `POST` | `/follow/{username}` | Follow a user |
| `DELETE` | `/unfollow/{username}` | Unfollow a user |
| `POST` | `/join-instrument/{instrumentSymbol}` | Follow / unfollow instrument |
 
#### Notifications
 
| Method | Path | Description |
|---|---|---|
| `GET` | `/notifications/latest` | Unread notification count |
| `GET` | `/notifications` | Paginated notification list |
| `GET` | `/notifications/{notification}` | View notification (marks read) |
| `PUT` | `/notifications/{notification}/mark-as-read` | Mark one as read |
| `PUT` | `/notifications/mark-all-as-read` | Mark all as read |
| `DELETE` | `/notifications/{notification}` | Delete notification |
| `DELETE` | `/notifications/delete/all` | Delete all notifications |
 
### Web routes (no `/api` prefix)
 
| Method | Path | Description |
|---|---|---|
| `GET` | `/login/{provider}` | Socialite OAuth redirect (Twitter) |
| `GET` | `/auth/callback/{provider}` | OAuth callback → redirects to `FRONTEND_URL` |
| `GET` | `/job/render-image/gainers-losers/{symbol}/{change}/{price}` | Blade-rendered image for job output |
 
---
 
## Authentication
 
### API clients (SPA / mobile)
 
Two modes are supported by Sanctum:
 
**Cookie-based (SPA, same-site):**
- Call `/api/auth/login` (session route from `routes/auth.php`) once
- Subsequent requests attach the session cookie automatically
- Requires the client origin to be listed in `SANCTUM_STATEFUL_DOMAINS`
 
**Bearer token:**
- Generate a personal access token (via `/api/generate-token` in dev, or Nova)
- Send as `Authorization: Bearer <token>` header
 
### OAuth (Twitter)
 
1. Redirect user to `GET /login/twitter`
2. Socialite handles the callback at `GET /auth/callback/twitter`
3. On success, the user is logged in and redirected to `{FRONTEND_URL}`
 
### Admin (Nova)
 
Access is controlled by `Gate::viewNova` in `NovaServiceProvider`. Users must have the `admin` Laratrust role. The gate checks the authenticated user's roles against this requirement.
 
---
 
## Key Features
 
### $TICKER parsing
 
`PostController::findAndAddTextAndInstrumentToJson` processes Lexical-style JSON post descriptions. It identifies `$SYMBOL` segments in text nodes, looks up matching instruments, and replaces them with typed instrument nodes — so the client can render inline ticker chips.
 
### Post creation
 
`PostController::store` handles:
- Multi-image file uploads (stored on the `public` disk)
- GIF URL attachment
- Instrument and badge associations (`instrument_post` pivot)
- Sewer (channel) tagging
- `@user` mention tagging (`post_user` pivot)
- Hashids-based uid generation for public-safe post URLs
- Dispatching `PostsCreatedNotification` broadcast event
 
### Notification system
 
Notifications are stored as rows in the `notifications` table with a JSON `data` column. The `NotificationController` provides full CRUD — list, view, mark read, delete — plus bulk operations. `NotificationPreference` allows per-user toggle of notification types.
 
### Link / OG preview
 
`LinkPreviewController::preview` fetches the target URL via Guzzle, parses `<meta>` tags with Symfony DomCrawler, and returns structured title/description/image data for the client to render.
 
### Instrument data refresh
 
Two Artisan commands pull fresh instrument data:
- `update:instruments` — queries the Stocklytics GraphQL API
- `update:sp-companies` — scrapes the wikitable2json S&P 500 list
 
---
 
## Broadcasting & Real-time
 
Configure your `.env` for a Pusher-compatible server. For local development, the Sail stack includes **Soketi**:
 
```dotenv
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=app-id
PUSHER_APP_KEY=app-key
PUSHER_APP_SECRET=app-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```
 
| Event class | Channel | Purpose |
|---|---|---|
| `PostsCreatedNotification` | `Posts` | New post created |
| `PostUpdated` | `posts` | Post updated (e.g., new comment) |
| `NotificationUpdated` | user-specific | Notification state change |
 
Client-side: use Laravel Echo with the Pusher driver pointed at your Soketi host.
 
---
 
## Admin Panel (Laravel Nova)
 
Access Nova at `/nova`. Requires an authenticated user with the `admin` Laratrust role.
 
**Nova resources:** User, Post, Badge, Sewer, Instrument, Metatag
 
**Dashboards / metrics:**
- Posts Per Day
- Total Users
- Imported Users
 
**Tools:**
- Log Viewer (`laravel/nova-log-viewer`)
- Twitter Tweet Search (custom Nova tool — `nova-components/TwitterTweetSearch`)
 
---
 
## Artisan Commands
 
```bash
# Refresh instrument data from Stocklytics GraphQL
php artisan update:instruments
 
# Refresh S&P 500 company list from wikitable2json
php artisan update:sp-companies
```
 
Queue workers (if `QUEUE_CONNECTION` is not `sync`):
 
```bash
php artisan queue:work
```
 
---
 
## Testing
 
The project uses **Pest** (v2) with the Laravel plugin.
 
```bash
# Run all tests
php artisan test
# or
./vendor/bin/pest
```
 
Test files live in `tests/Feature/` and `tests/Unit/`. `tests/Pest.php` bootstraps the Laravel plugin.
 
Code style is enforced with **Laravel Pint**:
 
```bash
./vendor/bin/pint
```