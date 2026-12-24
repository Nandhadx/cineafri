<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\ContentController;
use App\Http\Controllers\admin\PostManger;
use App\Http\Controllers\front\ContactController;
use App\Http\Controllers\front\PostController;
use App\Http\Controllers\front\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('intro');

Route::prefix('operator')->group(function () {
    Route::match(['post', 'get'], '/', [AdminController::class, 'login'])->name('admin.login');
    Route::middleware('operator')->group(function () {
        Route::match(['post', 'get'], 'dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::prefix('users')->group(function () {
            Route::match(['post', 'get'], 'list', [AdminController::class, 'userList'])->name('admin.users.list');
            Route::match(['post', 'get'], 'add', [AdminController::class, 'addUser'])->name('admin.users.add');
            Route::match(['post', 'get'], 'edit/{user}', [AdminController::class, 'editUser'])->name('admin.users.edit');
            Route::match(['post', 'get'], 'delete/{user?}', [AdminController::class, 'delUser'])->name('admin.users.delete');
            Route::post('toggle-status', [AdminController::class, 'blockUser'])->name('admin.users.status');
        });
        Route::prefix('cm')->group(function () {
            Route::match(['post', 'get'], 'about-page', [ContentController::class, 'aboutPage'])->name('admin.cm.about');
            Route::match(['post', 'get'], 'terms-page', [ContentController::class, 'termsPage'])->name('admin.cm.terms');
            Route::match(['post', 'get'], 'eligibility-page/{target?}', [ContentController::class, 'eligibilityPage'])->name('admin.cm.eligible');
            Route::post('add-eligibility/{target?}', [ContentController::class, 'addEligibility'])->name('admin.cm.add.eligible');
            Route::post('edit-eligibility/{target?}', [ContentController::class, 'editElegibility'])->name('admin.cm.edit.eligible');
            Route::post('not-eligible/{target?}', [ContentController::class, 'deleteElegibility'])->name('admin.cm.del.eligible');
            Route::match(['post', 'get'], 'footer-content', [ContentController::class, 'footerContent'])->name('admin.cm.footer');
        });

        Route::prefix('post')->group(function () {
            Route::prefix('film-and-tv')->group(function () {
                Route::match(['get', 'post'], '/', [PostManger::class, 'filmTvJobList'])->name('admin.post.jobs');
                Route::post('delete', [PostManger::class, 'delFilmTvJob'])->name('admin.post.job.del');
                Route::post('toggle-status', [PostManger::class, 'toggleJobStatus'])->name('admin.post.job.status');
            });
            Route::prefix('casting-audition')->group(function () {
                Route::match(['get', 'post'], '/', [PostManger::class, 'auditionList'])->name('admin.post.audition');
                Route::post('delete', [PostManger::class, 'delAudition'])->name('admin.post.audition.del');
                Route::post('toggle-status', [PostManger::class, 'toggleAuditionStatus'])->name('admin.post.audition.status');
            });
            Route::prefix('notices')->group(function () {
                Route::match(['get', 'post'], '/', [PostManger::class, 'noticeList'])->name('admin.post.notices');
                Route::post('delete', [PostManger::class, 'delNotice'])->name('admin.post.notice.del');
                Route::post('toggle-status', [PostManger::class, 'toggleNoticeStatus'])->name('admin.post.notice.status');
            });
            Route::prefix('videos')->group(function () {
                Route::match(['get', 'post'], '/', [PostManger::class, 'videoList'])->name('admin.post.videos');
                Route::post('delete', [PostManger::class, 'delVideo'])->name('admin.post.video.del');
                Route::post('toggle-status', [PostManger::class, 'toggleVideoStatus'])->name('admin.post.video.status');
            });
            Route::prefix('community')->group(function () {
                Route::match(['get', 'post'], '/', [PostManger::class, 'comPost'])->name('admin.post.com');
                Route::post('delete', [PostManger::class, 'delComPost'])->name('admin.post.com.del');
                Route::post('toggle-status', [PostManger::class, 'togglePostComStatus'])->name('admin.post.com.status');
            });
        });
        Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});

Route::get('about', [HomeController::class, 'about'])->name('about');
Route::prefix('join-cineafri')->group(function () {
    Route::get('/', [HomeController::class, 'join'])->name('join');
    Route::match(['post', 'get'], 'individual', [HomeController::class, 'individualMembership'])->name('join.individual');
    Route::match(['post', 'get'], 'company', [HomeController::class, 'corporateMembership'])->name('join.corporate');
});

Route::prefix('eligibility-list')->get('{target}', [HomeController::class, 'eligibilityList'])->name('eligibility');
Route::get('members', [UserController::class, 'memberList'])->name('member.list');
Route::get('companies', [UserController::class, 'serviceList'])->name('service.list');
Route::get('post-on-cineafri', [PostController::class, 'postTypes'])->name('post.on.cine');
Route::get('terms', [HomeController::class, 'terms'])->name('terms');
Route::match(['post', 'get'], 'contact', [ContactController::class, 'contactCine'])->name('contact');
Route::get('my-posts', [PostController::class, 'userPostList'])->name('user.post.list')->middleware('user');

Route::prefix('user')->group(function () {
    Route::match(['post', 'get'], 'password', [HomeController::class, 'recoverPassword'])->name('recover.password');
    Route::match(['post', 'get'], 'reset/{token?}/{id?}', [HomeController::class, 'resetPassword'])->name('reset.password');
    Route::middleware('user')->group(function () {
        Route::get('logout', [HomeController::class, 'logout'])->name('logout');
        Route::prefix('edit')->group(function () {
            Route::match(['post', 'get'], '/', [UserController::class, 'editUser'])->name('user.edit');
            Route::match(['post', 'get'], '{user?}', [UserController::class, 'editUser'])->name('admin.user.edit');
        });
        Route::get('delete/{type}', [UserController::class, 'removeMedia'])->name('user.delete');
        Route::get('cancel', [UserController::class, 'cancelAccount'])->name('user.cancel');
        Route::match(['get', 'post'], '{id}/contact', [ContactController::class, 'userContact'])->name('user.contact');
    });
    Route::match(['post', 'get'], '/{id?}', [HomeController::class, 'login'])->middleware(ProtectAgainstSpam::class)->name('login');
    Route::get('follow/{id}', [HomeController::class, 'toggleUserFollow'])->name('toggle.follow');
});

Route::prefix('post')->middleware('user')->group(function () {
    Route::prefix('add')->group(function () {
        Route::match(['get', 'post'], 'film-tv-jobs', [PostController::class, 'filmAndTv'])->name('post.film.tv');
        Route::match(['get', 'post'], 'casting-auditions', [PostController::class, 'audition'])->name('post.casting.audition');
        Route::match(['get', 'post'], 'notices', [PostController::class, 'postNotice'])->name('post.notice');
        Route::match(['get', 'post'], 'video', [PostController::class, 'videoForm'])->name('post.video');
        Route::match(['get', 'post'], 'community', [PostController::class, 'communityForm'])->name('post.community');
    });
});

Route::prefix('jobs')->group(function () {
    Route::get('/', [PostController::class, 'filmAndTvList'])->name('jobs.list');
    Route::match(['get', 'post'], '{slug}', [PostController::class, 'filmAndTvJob'])->name('jobs.job');
    Route::match(['get', 'post'], '{slug}/edit', [PostController::class, 'editFilmAndTv'])->middleware(['user', 'modifypost'])->name('edit.job');
});

Route::prefix('casting-auditions')->group(function () {
    Route::get('/', [PostController::class, 'auditionList'])->name('auditions.list');
    Route::match(['get', 'post'], '{slug}', [PostController::class, 'viewAudition'])->name('auditions.audition');
    Route::match(['get', 'post'], '{slug}/edit', [PostController::class, 'editAudition'])->middleware(['user', 'modifypost'])->name('edit.audition');
});

Route::prefix('notices')->group(function () {
    Route::get('/', [PostController::class, 'noticeList'])->name('notices.list');
    Route::match(['get', 'post'], '{slug}', [PostController::class, 'viewNotice'])->name('notice.notice');
    Route::match(['get', 'post'], '{slug}/edit', [PostController::class, 'editNotice'])->middleware(['user', 'modifypost'])->name('edit.notice');
});

Route::prefix('videos')->group(function () {
    Route::get('/', [PostController::class, 'videoList'])->name('video.list');
    Route::get('{slug}', [PostController::class, 'veiwVideo'])->name('video.video');
    Route::match(['get', 'post'], '{slug}/edit', [PostController::class, 'videoEditForm'])->middleware(['user', 'modifypost'])->name('edit.video');
});

Route::prefix('community')->group(function () {
    Route::match(['get', 'post'], 'post/{slug}/edit', [PostController::class, 'communityEditForm'])->middleware(['user', 'modifypost'])->name('edit.post');
    Route::prefix('advice-lounge')->group(function () {
        Route::get('/', [PostController::class, 'comOneList'])->name('com.lounge');
        Route::get('{slug}', [PostController::class, 'comOne'])->name('com.lounge.post');
    });
    Route::prefix('discourse')->group(function () {
        Route::get('/', [PostController::class, 'comtwoList'])->name('com.discourse');
        Route::get('{slug}', [PostController::class, 'comtwo'])->name('com.discourse.post');
    });
    Route::middleware('user')->group(function () {
        Route::post('store-comment', [PostController::class, 'storeComment'])->name('add.comment');
        Route::post('store-reply', [PostController::class, 'storeReplies'])->name('add.reply');
    });
});

Route::get('ad-rates', [HomeController::class, 'adRates'])->name('ad.rates');
