    <?php

    use App\Http\Controllers\Campaigns\BookmarkController;
    use Illuminate\Support\Facades\Route;

    use App\Http\Controllers\Auth\LoginController;
    use App\Http\Controllers\Auth\RegisterController;
    use App\Http\Controllers\Auth\LogoutController;
    use App\Http\Controllers\Auth\ProfileController;
    use App\Http\Controllers\Campaigns\FollowController;
    use App\Http\Controllers\Campaigns\CampaignController;
    use App\Http\Controllers\Contributions\ContributionController;
    use App\Http\Controllers\Notifications\NotificationController;
    use App\Http\Controllers\Reports\ReportController;
    use App\Http\Controllers\StaticPageController;
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\MailController;
    use App\Http\Controllers\Auth\PasswordResetLinkController;
    use App\Http\Controllers\Auth\NewPasswordController;

    Route::get('/', [CampaignController::class, 'index'])->name('home');
    Route::get('/about', [StaticPageController::class, 'about'])->name('about');
    Route::get('/faq', [StaticPageController::class, 'faq'])->name('faq');
    Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');
    Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
    Route::get('/contact', [StaticPageController::class, 'contact'])->name('contact');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

        Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
    });

    Route::post('/logout', [LogoutController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');

    Route::middleware('auth')->group(function () {
        Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    });

    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');

    Route::middleware('auth')->group(function () {
        Route::get('/campaigns/{campaign}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/campaigns/{campaign}', [CampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');

        Route::post('/campaigns/{campaign}/updates', [CampaignController::class, 'createUpdate'])
            ->name('campaigns.updates.store');

        Route::post('/campaigns/{campaign}/team', [CampaignController::class, 'manageTeam'])->name('campaigns.manage.team');

        Route::get('/search-users', [CampaignController::class, 'userSearch'])->name('campaigns.users.search');
        
        Route::post('/campaigns/{campaign}/follow', [FollowController::class, 'follow'])
            ->name('campaigns.follow');
        Route::delete('/campaigns/{campaign}/follow', [FollowController::class, 'unfollow'])
            ->name('campaigns.unfollow');

        Route::post('/campaigns/{campaign}/bookmark', [BookmarkController::class, 'bookmark'])
            ->name('campaigns.bookmark');
        Route::delete('/campaigns/{campaign}/bookmark', [BookmarkController::class, 'removeBookmark'])
            ->name('campaigns.removeBookmark');

        Route::post('/campaigns/{campaign}/request-manager', [CampaignController::class, 'requestManager'])
            ->name('campaigns.request-manager');

        Route::post('/campaigns/{campaign}/manager-requests/{user}/accept', [CampaignController::class, 'acceptManagerRequest'])
            ->name('campaigns.manager-requests.accept');
        Route::post('/campaigns/{campaign}/manager-requests/{user}/reject', [CampaignController::class, 'rejectManagerRequest'])
            ->name('campaigns.manager-requests.reject');

        Route::post('/campaigns/{campaign}/comments', [CampaignController::class, 'storeComment'])
            ->name('campaigns.comments.store');
        Route::put('/comments/{comment}', [CampaignController::class, 'updateComment'])
            ->name('comments.update');
        Route::delete('/comments/{comment}', [CampaignController::class, 'destroyComment'])
            ->name('comments.destroy');
    });

    Route::middleware('auth')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'showManagement'])->name('admin.show');
        Route::get('/users', [AdminController::class, 'showUsersManagement'])->name('admin.users');
        Route::post('/users/{user}/toggle-ban', [AdminController::class, 'toggleBanUser'])->name('admin.users.toggleBan');
        Route::get('/campaigns', [AdminController::class, 'showCampaignsManagement'])->name('admin.campaigns');
        Route::post('/campaigns/{campaign}/suspend', [AdminController::class, 'suspendCampaign'])->name('admin.campaigns.suspend');
        Route::post('/campaigns/{campaign}/activate', [AdminController::class, 'activateCampaign'])->name('admin.campaigns.activate');
        Route::post('/campaigns/{campaign}/cancel-refund', [AdminController::class, 'cancelAndRefundCampaign'])->name('admin.campaigns.cancelRefund');
        Route::delete('/campaigns/{campaign}', [AdminController::class, 'deleteCampaign'])->name('admin.campaigns.delete');
        Route::delete('/comments/{comment}', [AdminController::class, 'deleteComment'])->name('admin.comments.delete');
        Route::get('/reports', [AdminController::class, 'showReportsManagement'])->name('admin.reports');
    
        Route::post('/reports/{report}/delete-comment', [AdminController::class, 'deleteCommentFromReport'])
            ->name('admin.reports.deleteComment');
        Route::post('/reports/{report}/ban-campaign', [AdminController::class, 'banCampaignFromReport'])
            ->name('admin.reports.banCampaign');
        Route::post('/reports/{report}/dismiss', [AdminController::class, 'dismissReport'])
            ->name('admin.reports.dismiss');
    });
    

    Route::middleware('auth')->group(function () {
        Route::get('/campaigns/{campaign}/contributions/create', [ContributionController::class, 'create'])
            ->name('contributions.create');
        Route::post('/campaigns/{campaign}/contributions', [ContributionController::class, 'store'])
            ->name('contributions.store');
    });

    Route::middleware('auth')->prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/contributions',[ProfileController::class,'contributions'])->name('profile.contributions.show');
        Route::get('/bookmarked',[ProfileController::class,'bookmarkedCampaigns'])->name('profile.bookmarked.show');
        Route::get('/campaigns',[ProfileController::class,'campaigns'])->name('profile.campaigns.show');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::prefix('api')->group(function () {
        Route::get('/campaigns', [CampaignController::class, 'api'])->name('api.campaigns.index');

        Route::middleware('auth')->prefix('notifications')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('api.notifications.index');
            Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');
            Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.readAll');
            Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('api.notifications.destroy');
        });

        Route::middleware('auth')->prefix('contributions')->group(function () {
            Route::get('/', [ContributionController::class, 'index'])->name('api.contributions.index');
        });
    });

    Route::middleware(['auth'])->group(function () {
        Route::post('/reports/campaign/{campaign}', [ReportController::class, 'storeCampaign'])
            ->name('reports.campaign.store');

        Route::post('/reports/comment/{comment}', [ReportController::class, 'storeComment'])
            ->name('reports.comment.store');
    });

    Route::post('/send', [MailController::class, 'send'])->name('mail.send');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->middleware('guest')
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('guest')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->middleware('guest')
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('guest')
        ->name('password.update');
