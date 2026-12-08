<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EditorImageController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\GalleryPhotoController as AdminGalleryPhotoController;
use App\Http\Controllers\Admin\HijriMonthController as AdminHijriMonthController;
use App\Http\Controllers\Admin\NoticeController as AdminNoticeController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PrayerPosterTemplateController as AdminPrayerPosterTemplateController;
use App\Http\Controllers\Admin\PrayerTimingController as AdminPrayerTimingController;
use App\Http\Controllers\Admin\PushNotificationController as AdminPushNotificationController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Blog\BlogController;
use App\Http\Controllers\Blog\UserBlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RamadanController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ── Public routes ─────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/donate', [HomeController::class, 'donate'])->name('donate');
Route::get('/live-prayer-times', [HomeController::class, 'livePrayer'])->name('prayer.live');
Route::get('/live-board', [HomeController::class, 'livePrayerBoard'])->name('prayer.board');

Route::post('/language', function (Request $request) {
    $supported = SetLocale::supportedLocales();
    $validated = $request->validate([
        'locale' => ['required', 'in:'.implode(',', $supported)],
        'redirect_to' => ['nullable', 'string'],
    ]);

    $request->session()->put(SetLocale::SESSION_KEY, $validated['locale']);

    $redirectTo = $validated['redirect_to'] ?? url()->previous();
    $isInternalRedirect = str_starts_with($redirectTo, '/')
        || str_starts_with($redirectTo, url('/'));

    return redirect()->to($isInternalRedirect ? $redirectTo : route('home'));
})->name('language.switch');

Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/ramadan', RamadanController::class)->name('ramadan');
Route::get('/ramadan/poster.svg', [RamadanController::class, 'poster'])->name('ramadan.poster');
Route::get('/pages/{page:slug}', [HomeController::class, 'showPage'])->name('pages.show');

// ── Blog (public) ─────────────────────────────────────────────────────────────
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{post:slug}/comments', [BlogController::class, 'storeComment'])->name('blog.comments.store');

// ── Feedback (public) ─────────────────────────────────────────────────────────
Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/feedback/thanks', [FeedbackController::class, 'thanks'])->name('feedback.thanks');

// ── Push notifications API ────────────────────────────────────────────────────
Route::get('/api/notifications/config', [NotificationController::class, 'config'])->name('notifications.config');
Route::post('/api/notifications/subscribe', [NotificationController::class, 'subscribe'])->name('notifications.subscribe');
Route::post('/api/notifications/unsubscribe', [NotificationController::class, 'unsubscribe'])->name('notifications.unsubscribe');
Route::post('/api/notifications/filters', [NotificationController::class, 'updateFilters'])->name('notifications.filters');
// A real push through the push service, so the whole path can be proved rather
// than a local notification proving only that the tab is open.
Route::post('/api/notifications/test', [NotificationController::class, 'test'])
    ->middleware('throttle:6,1')
    ->name('notifications.test');

// ── Public user auth ──────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

// ── User profile ──────────────────────────────────────────────────────────────
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    Route::post('/notifications', [ProfileController::class, 'updateNotifications'])->name('notifications');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
});

// ── User blog management ──────────────────────────────────────────────────────
Route::middleware('auth')->prefix('my-blog')->name('my-blog.')->group(function () {
    Route::get('/', [UserBlogController::class, 'index'])->name('index');
    Route::get('/create', [UserBlogController::class, 'create'])->name('create');
    Route::post('/', [UserBlogController::class, 'store'])->name('store');
    Route::get('/{post}/edit', [UserBlogController::class, 'edit'])->name('edit');
    Route::put('/{post}', [UserBlogController::class, 'update'])->name('update');
    Route::delete('/{post}', [UserBlogController::class, 'destroy'])->name('destroy');
});

// ── Admin ─────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('pages', AdminPageController::class);
        Route::resource('notices', AdminNoticeController::class);
        Route::resource('announcements', AdminAnnouncementController::class);
        Route::resource('events', AdminEventController::class);
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('users/password', [AdminUserController::class, 'updatePassword'])->name('users.password');
        Route::post('gallery-photos/{gallery_photo}/move', [AdminGalleryPhotoController::class, 'move'])->name('gallery-photos.move');
        Route::patch('gallery-photos/{gallery_photo}/inline-update', [AdminGalleryPhotoController::class, 'inlineUpdate'])->name('gallery-photos.inline-update');
        Route::post('gallery-photos-resequence', [AdminGalleryPhotoController::class, 'resequence'])->name('gallery-photos.resequence');
        Route::resource('gallery-photos', AdminGalleryPhotoController::class);
        Route::post('prayer-timings-generate-year', [AdminPrayerTimingController::class, 'generateYear'])->name('prayer-timings.generate-year');
        Route::post('prayer-timings-bulk-update', [AdminPrayerTimingController::class, 'bulkUpdate'])->name('prayer-timings.bulk-update');
        Route::post('prayer-timings-bulk-hijri-update', [AdminPrayerTimingController::class, 'bulkHijriUpdate'])->name('prayer-timings.bulk-hijri-update');
        Route::put('prayer-timings-month-update', [AdminPrayerTimingController::class, 'updateMonth'])->name('prayer-timings.month-update');
        Route::resource('prayer-timings', AdminPrayerTimingController::class);
        // Before the resource routes, or 'duplicate' is swallowed as a poster id.
        Route::post('prayer-posters/{prayer_poster}/duplicate', [AdminPrayerPosterTemplateController::class, 'duplicate'])->name('prayer-posters.duplicate');
        Route::resource('prayer-posters', AdminPrayerPosterTemplateController::class)->parameters(['prayer-posters' => 'prayer_poster'])->except('show');
        Route::put('prayer-posters/{prayer_poster}/preview-update', [AdminPrayerPosterTemplateController::class, 'updatePreview'])->name('prayer-posters.preview-update');
        Route::patch('prayer-posters/{prayer_poster}/inline-publish', [AdminPrayerPosterTemplateController::class, 'inlinePublish'])->name('prayer-posters.inline-publish');
        Route::post('editor-images', [EditorImageController::class, 'store'])->name('editor-images.store');
        Route::get('prayer-timings-template', [AdminPrayerTimingController::class, 'downloadTemplate'])->name('prayer-timings.template');
        Route::get('prayer-timings-export', [AdminPrayerTimingController::class, 'export'])->name('prayer-timings.export');
        Route::post('prayer-timings-import', [AdminPrayerTimingController::class, 'import'])->name('prayer-timings.import');
        Route::get('prayer-posters/{prayer_poster}/preview', [AdminPrayerPosterTemplateController::class, 'preview'])->name('prayer-posters.preview');
        Route::get('prayer-posters/{prayer_poster}/svg', [AdminPrayerPosterTemplateController::class, 'svg'])->name('prayer-posters.svg');
        Route::get('prayer-posters/{prayer_poster}/download-svg', [AdminPrayerPosterTemplateController::class, 'downloadSvg'])->name('prayer-posters.download-svg');
        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('notifications', [AdminPushNotificationController::class, 'index'])->name('notifications.index');
        Route::get('hijri-months', [AdminHijriMonthController::class, 'index'])->name('hijri-months.index');
        Route::put('hijri-months', [AdminHijriMonthController::class, 'update'])->name('hijri-months.update');

        // Feedback management
        Route::get('feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');
        Route::get('feedback/{feedback}', [AdminFeedbackController::class, 'show'])->name('feedback.show');
        Route::put('feedback/{feedback}', [AdminFeedbackController::class, 'update'])->name('feedback.update');
        Route::delete('feedback/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');

        // Blog management
        Route::get('blog/posts', [AdminBlogPostController::class, 'index'])->name('blog.posts.index');
        // Static routes BEFORE {post} wildcard to avoid matching "create" / "comments" as a post id
        Route::get('blog/posts/create', [AdminBlogPostController::class, 'create'])->name('blog.posts.create');
        Route::post('blog/posts', [AdminBlogPostController::class, 'store'])->name('blog.posts.store');
        Route::get('blog/posts/comments', [AdminBlogPostController::class, 'pendingComments'])->name('blog.posts.comments');
        // Dynamic post routes
        Route::get('blog/posts/{post}', [AdminBlogPostController::class, 'show'])->name('blog.posts.show');
        Route::put('blog/posts/{post}', [AdminBlogPostController::class, 'update'])->name('blog.posts.update');
        Route::get('blog/posts/{post}/edit', [AdminBlogPostController::class, 'edit'])->name('blog.posts.edit');
        Route::patch('blog/posts/{post}/content', [AdminBlogPostController::class, 'updateContent'])->name('blog.posts.update-content');
        Route::delete('blog/posts/{post}', [AdminBlogPostController::class, 'destroy'])->name('blog.posts.destroy');
        Route::post('blog/comments/{comment}/approve', [AdminBlogPostController::class, 'approveComment'])->name('blog.comments.approve');
        Route::delete('blog/comments/{comment}', [AdminBlogPostController::class, 'destroyComment'])->name('blog.comments.destroy');

        Route::get('blog/categories', [AdminBlogCategoryController::class, 'index'])->name('blog.categories.index');
        Route::post('blog/categories', [AdminBlogCategoryController::class, 'store'])->name('blog.categories.store');
        Route::put('blog/categories/{category}', [AdminBlogCategoryController::class, 'update'])->name('blog.categories.update');
        Route::delete('blog/categories/{category}', [AdminBlogCategoryController::class, 'destroy'])->name('blog.categories.destroy');
    });
});
