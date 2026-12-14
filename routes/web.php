<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\PublicCertificateController;
use App\Http\Controllers\PublicContactController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicLearningController;
use App\Http\Controllers\PublicProjectController;
use App\Http\Controllers\PublicSearchController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/about', [PublicHomeController::class, 'about'])->name('about');
Route::post('/locale', LocaleController::class)->name('locale.update');

Route::get('/projects', [PublicProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [PublicProjectController::class, 'show'])->name('projects.show');

Route::get('/certificates', [PublicCertificateController::class, 'index'])->name('certificates.index');
Route::get('/certificates/{certificate}', [PublicCertificateController::class, 'show'])->name('certificates.show');

Route::get('/blog', [PublicBlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [PublicBlogController::class, 'show'])->name('blog.show');

Route::get('/learn', [PublicLearningController::class, 'index'])->name('learn.index');
Route::get('/learn/{learningPath}', [PublicLearningController::class, 'show'])->name('learn.show');
Route::get('/learn/{learningPath}/{lesson}', [PublicLearningController::class, 'lesson'])->name('learn.lesson');

Route::get('/contact', [PublicContactController::class, 'show'])->name('contact');
Route::post('/contact', [PublicContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/search', [PublicSearchController::class, 'index'])->name('search');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/dashboard', function () {
    if (auth()->user()?->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('permissions', [RoleController::class, 'permissions'])->name('permissions.index');
    Route::resource('roles', RoleController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('technologies', TechnologyController::class)->except('show');
    Route::patch('projects/{project}/publish', [ProjectController::class, 'publish'])->name('projects.publish');
    Route::patch('projects/{project}/unpublish', [ProjectController::class, 'unpublish'])->name('projects.unpublish');
    Route::resource('projects', ProjectController::class)->except('show');
    Route::patch('certificates/{certificate}/publish', [CertificateController::class, 'publish'])->name('certificates.publish');
    Route::patch('certificates/{certificate}/unpublish', [CertificateController::class, 'unpublish'])->name('certificates.unpublish');
    Route::resource('certificates', CertificateController::class)->except('show');
    Route::resource('tags', TagController::class)->except('show');
    Route::patch('posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::patch('posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');
    Route::resource('posts', PostController::class)->except('show');
    Route::patch('learning-paths/{learning_path}/publish', [LearningPathController::class, 'publish'])->name('learning-paths.publish');
    Route::patch('learning-paths/{learning_path}/unpublish', [LearningPathController::class, 'unpublish'])->name('learning-paths.unpublish');
    Route::resource('learning-paths', LearningPathController::class)->except('show');
    Route::patch('learning-paths/{learning_path}/modules/{module}/publish', [ModuleController::class, 'publish'])->name('learning-paths.modules.publish')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/modules/{module}/unpublish', [ModuleController::class, 'unpublish'])->name('learning-paths.modules.unpublish')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/modules/{module}/move-up', [ModuleController::class, 'moveUp'])->name('learning-paths.modules.move-up')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/modules/{module}/move-down', [ModuleController::class, 'moveDown'])->name('learning-paths.modules.move-down')->scopeBindings();
    Route::resource('learning-paths.modules', ModuleController::class)->scoped()->except(['show']);
    Route::patch('learning-paths/{learning_path}/lessons/{lesson}/publish', [LessonController::class, 'publish'])->name('learning-paths.lessons.publish')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/lessons/{lesson}/unpublish', [LessonController::class, 'unpublish'])->name('learning-paths.lessons.unpublish')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/lessons/{lesson}/move-up', [LessonController::class, 'moveUp'])->name('learning-paths.lessons.move-up')->scopeBindings();
    Route::patch('learning-paths/{learning_path}/lessons/{lesson}/move-down', [LessonController::class, 'moveDown'])->name('learning-paths.lessons.move-down')->scopeBindings();
    Route::resource('learning-paths.lessons', LessonController::class)->scoped()->except(['show']);
    Route::resource('contact-messages', ContactMessageController::class)->only(['index', 'show']);
});

require __DIR__.'/auth.php';
