<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    MainPageController,
    AuthController,
    NotificationController,
    ProfileController,
    ClubController,
    ClubProposalController,
    ClubActivityController,
    AdvisorController,
    NewsController,
    FaqController,
    StaffController,
    MembershipController,
    CommentController,
    ActivityProposalController,
    MeritController
};

/*
|-------------------------------------------------------------------------- 
| Main Page
|-------------------------------------------------------------------------- 
*/
Route::get('/', [MainPageController::class, 'index'])->name('mainpage.index');

/*
|-------------------------------------------------------------------------- 
| Authentication
|-------------------------------------------------------------------------- 
*/
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

/*
|-------------------------------------------------------------------------- 
| Profile
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/update', [ProfileController::class, 'update'])->name('update');
});

/*
|-------------------------------------------------------------------------- 
| Notifications
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::delete('/clear-all', [NotificationController::class, 'clearAll'])->name('clear-all');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
});

/*
|-------------------------------------------------------------------------- 
| Clubs
|-------------------------------------------------------------------------- 
*/
Route::prefix('clubs')->name('club.')->group(function () {
    Route::get('/', [ClubController::class, 'index'])->name('index');
    Route::get('/other', [ClubController::class, 'other'])->name('other');

    Route::middleware('auth')->group(function () {
        Route::get('/create', [ClubProposalController::class, 'create'])->name('create');
        Route::post('/create', [ClubProposalController::class, 'store'])->name('store');

        Route::get('/proposals', [ClubProposalController::class, 'index'])->name('proposals');
        Route::get('/proposals/manage', [ClubProposalController::class, 'manage'])->name('proposals.manage');
        Route::post('/proposals/action', [ClubProposalController::class, 'handleAction'])->name('proposals.action');

        Route::post('/join', [ClubController::class, 'joinClub'])->name('join');
        Route::get('/{club}/edit', [ClubController::class, 'edit'])->name('edit');
        Route::put('/{club}', [ClubController::class, 'update'])->name('update');
        Route::delete('/{club}', [ClubController::class, 'destroy'])->name('delete');
    });

    Route::get('/{club}', [ClubController::class, 'show'])->name('show');
});

Route::get('/other', [ClubController::class, 'other'])->name('other');

/*
|-------------------------------------------------------------------------- 
| Club Activities
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('clubs/{club}/activities')->name('club.activity.')->group(function () {
    Route::get('/create', [ClubActivityController::class, 'create'])->name('create');
    Route::post('/', [ClubActivityController::class, 'store'])->name('store');
    Route::get('/manage', [ClubActivityController::class, 'manage'])->name('manage');

    // ✅ New routes for edit & update
    Route::get('/{activity}/edit', [ClubActivityController::class, 'edit'])->name('edit');
    Route::put('/{activity}', [ClubActivityController::class, 'update'])->name('update');

    Route::delete('/{activity}', [ClubActivityController::class, 'destroy'])->name('destroy');
});

/*
|-------------------------------------------------------------------------- 
| Comments
|-------------------------------------------------------------------------- 
*/
Route::prefix('activities/{activity}/comments')->name('activities.comments.')->group(function () {
    Route::get('/', [CommentController::class, 'index'])->name('index');
    Route::post('/', [CommentController::class, 'store'])->middleware('auth')->name('store');
});

Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
    ->middleware('auth')
    ->name('activities.comments.destroy');

/*
|-------------------------------------------------------------------------- 
| Membership
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('membership')->name('membership.')->group(function () {
    Route::get('/manage/{club}', [MembershipController::class, 'manage'])->name('manage');
    Route::post('/handle-action', [MembershipController::class, 'handleAction'])->name('handleAction');
    Route::post('/approve-all/{club}', [MembershipController::class, 'approveAll'])->name('approveAll');
    Route::post('/delete-all/{club}', [MembershipController::class, 'deleteAll'])->name('deleteAll');

    // ✅ FIXED: missing route
    Route::post('/set-role', [MembershipController::class, 'setRole'])->name('setRole');
});

/*
|-------------------------------------------------------------------------- 
| Advisors
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('advisors')->name('advisors.')->group(function () {
    Route::get('/', [AdvisorController::class, 'index'])->name('index');
    Route::post('/', [AdvisorController::class, 'store'])->name('store');
    Route::delete('/{club}', [AdvisorController::class, 'destroy'])->name('destroy');
});

/*
|-------------------------------------------------------------------------- 
| News
|-------------------------------------------------------------------------- 
*/
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/view/{news}', [NewsController::class, 'show'])->name('view');

    Route::middleware('auth')->group(function () {
        Route::get('/create', [NewsController::class, 'create'])->name('create');
        Route::post('/', [NewsController::class, 'store'])->name('store');
        Route::get('/edit/{news}', [NewsController::class, 'edit'])->name('edit');
        Route::put('/{news}', [NewsController::class, 'update'])->name('update');
        Route::delete('/{news}', [NewsController::class, 'destroy'])->name('destroy');
    });
});

/*
|-------------------------------------------------------------------------- 
| FAQ
|-------------------------------------------------------------------------- 
*/
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

/*
|-------------------------------------------------------------------------- 
| Staff
|-------------------------------------------------------------------------- 
*/
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/register', [StaffController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [StaffController::class, 'register'])->name('register.submit');
});

/*
|-------------------------------------------------------------------------- 
| Activity Proposals
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('clubs/{club}/proposals')->name('proposals.')->group(function () {
    Route::get('/', [ActivityProposalController::class, 'index'])->name('index');
    Route::get('/create', [ActivityProposalController::class, 'create'])->name('create');
    Route::post('/', [ActivityProposalController::class, 'store'])->name('store');
    Route::get('/{proposal}', [ActivityProposalController::class, 'show'])->name('show');
    Route::patch('/{proposal}/approve', [ActivityProposalController::class, 'approve'])->name('approve');
    Route::patch('/{proposal}/reject', [ActivityProposalController::class, 'reject'])->name('reject');
});

/*
|-------------------------------------------------------------------------- 
| Merit
|-------------------------------------------------------------------------- 
*/
Route::middleware('auth')->prefix('merits')->name('merits.')->group(function () {
    Route::get('/', [MeritController::class, 'index'])->name('index');
    Route::get('/edit/{type}/{id}', [MeritController::class, 'edit'])->name('edit');
    Route::post('/update-mark', [MeritController::class, 'updateMark'])->name('updateMark');
});
