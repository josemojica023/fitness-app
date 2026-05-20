# FitFlow — Laravel Fitness Application

A complete Laravel web application for corporate and school fitness programs that encourages desk workers to move every hour.

---

## Features

- ✅ User registration & authentication
- ✅ Detailed health profile (height, weight, BMI, fitness level, work schedule)
- ✅ Hourly movement reminders (browser notification banner)
- ✅ Exercise library with categories, difficulty, thumbnails, YouTube video embedding
- ✅ Start/Pause/Stop workout timer with real-time progress ring
- ✅ Session recording: duration, calories, hour slot, status, rating
- ✅ Dashboard with hour-by-hour movement timeline
- ✅ Weekly activity chart & streak tracking
- ✅ Workout history with full stats
- ✅ Admin panel: manage trainings, view users, sessions, reports
- ✅ Fully mobile-responsive design

---

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Database**: MySQL / SQLite
- **Frontend**: Vanilla CSS + JS (no npm build step required)
- **Fonts**: Syne + DM Sans (Google Fonts)

---

## Quick Setup

### 1. Create a new Laravel project

```bash
composer create-project laravel/laravel fitflow
cd fitflow
```

### 2. Copy all application files

Copy all files from this repository into your Laravel project, maintaining directory structure.

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME=FitFlow
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_DATABASE=fitflow
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Register middleware

In `bootstrap/app.php`, add:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

### 5. Run migrations and seed

```bash
php artisan migrate
php artisan db:seed
```

### 6. Start development server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Default Accounts

| Role  | Email                | Password   |
|-------|----------------------|------------|
| Admin | admin@fitflow.com    | password   |
| User  | juan@example.com     | password   |

---

## Application Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php         # Login, register, logout
│   │   ├── DashboardController.php    # Main dashboard
│   │   ├── TrainingController.php     # Exercise library browse
│   │   ├── WorkoutSessionController.php # Timer, record, history
│   │   ├── ProfileController.php      # Health profile
│   │   └── AdminController.php        # Admin panel
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php                       # User + health fields + computed stats
│   ├── Training.php                   # Exercise model
│   └── WorkoutSession.php             # Session logs
│
database/
├── migrations/                        # 3 core migrations
└── seeders/DatabaseSeeder.php         # Admin + 12 sample exercises
│
resources/views/
├── layouts/app.blade.php              # Main layout + navbar + notif system
├── welcome.blade.php                  # Landing page
├── auth/{login,register}.blade.php
├── dashboard/index.blade.php          # Hour timeline + stats
├── trainings/{index,show}.blade.php   # Exercise library
├── workout/{timer,history}.blade.php  # Timer + session log
├── profile/show.blade.php             # Health profile form
└── admin/                             # Full admin panel
    ├── dashboard.blade.php
    ├── trainings.blade.php
    ├── trainings-form.blade.php
    ├── users.blade.php
    ├── sessions.blade.php
    └── reports.blade.php
│
routes/web.php                         # All routes
```

---

## Key Concepts

### Hourly Notification System
- Client-side JavaScript checks localStorage for last notification time
- Shows a banner notification every 60 minutes during work hours
- User can dismiss for the current hour
- Configurable per user (on/off, work hours)

### Workout Timer
- SVG circular progress ring with smooth animation
- Start / Pause / Stop controls
- Records: training_id, duration_seconds, hour_slot, session_date, calories
- Completion modal with optional 1-5 star rating
- AJAX save via `POST /workout/record`

### Dashboard Hour Timeline
- Shows work hours from user's `work_start_time` to `work_end_time`
- Color-coded: done ✅ / active ⚡ / missed / upcoming
- Links to exercise library for uncompleted hours

### Admin Training Management
- Create/Edit/Delete exercises
- Set name, description, step-by-step instructions
- Thumbnail URL + YouTube video embedding
- Category, difficulty, duration, calories per minute
- Active/Hidden toggle

---

## Mobile Responsive
- Hamburger nav on mobile
- Responsive grids (4-col → 2-col → 1-col)
- Touch-friendly timer buttons
- Notification banner repositions on narrow screens

---

## Customization

**Add new exercise categories**: Update `category` enum in migration + Training model `categoryColor` and `categoryIcon` methods + CSS badge classes.

**Change work hour defaults**: Modify `work_start_time` and `work_end_time` defaults in users migration.

**Adjust notification timing**: Change `diff >= 60` in the navbar JS to your desired minute interval.
