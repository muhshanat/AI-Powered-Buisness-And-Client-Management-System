
<?php

use App\Http\Controllers\AccountSwitcherController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\LoginSessionController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\MessengerWebhookController;
use App\Http\Controllers\Organization\ConversationController;
use App\Http\Controllers\Organization\DashboardController;
use App\Http\Controllers\Organization\MessengerConnectionController;
use App\Http\Controllers\Organization\OrderController;
use App\Http\Controllers\Organization\ProductController;
use App\Http\Controllers\Organization\WebsiteConnectionController;
use App\Http\Controllers\Organization\WhatsAppConnectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\Public\CustomerConversationController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Models\Admin;
use App\Models\Organization;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Organization\AIAssistantController;
use App\Http\Controllers\Organization\OrganizationSettingsController;
use App\Http\Controllers\Organization\OrganizationTwoFactorController;
use App\Http\Controllers\Auth\OrganizationRegistrationController;

// Home
Route::get('/', function () {
    return view('welcome');
});

// Default Dashboard (Web Guard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ======================================================
// ORGANIZATION ROUTES
// ======================================================

Route::middleware(['auth:organization', 'organization'])
    ->prefix('organization')
    ->name('organization.')
    ->group(function () {




Route::get('/two-factor/setup', [OrganizationTwoFactorController::class, 'setup'])
    ->name('two-factor.setup');

Route::post('/two-factor/enable', [OrganizationTwoFactorController::class, 'enable'])
    ->name('two-factor.enable');

Route::delete('/two-factor/disable', [OrganizationTwoFactorController::class, 'disable'])
    ->name('two-factor.disable');

Route::get('/two-factor/verify', [OrganizationTwoFactorController::class, 'showVerify'])
    ->name('two-factor.verify');

Route::post('/two-factor/verify', [OrganizationTwoFactorController::class, 'verify'])
    ->name('two-factor.verify.submit');

        // Organization Dashboard
        Route::get('/dashboard', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

        // Product Management
        Route::resource(
            'products',
            ProductController::class
        )->except(['show']);

      

        // Order Management
        Route::resource(
            'orders',
            OrderController::class
        )->only(['index', 'show', 'update']);

       

        // Conversation Management
        Route::resource(
            'conversations',
            ConversationController::class
        )->only(['index', 'show', 'update']);

        // Organization Reply
        Route::post('/conversations/{conversation}/reply', [
            ConversationController::class,
            'store',
        ])->name('conversations.store');

        // Website API Connection
        Route::get('/website-connection', [
            WebsiteConnectionController::class,
            'index',
        ])->name('website-connection.index');

        // Save Website API Credentials
        Route::post('/website-connection', [
            WebsiteConnectionController::class,
            'store',
        ])->name('website-connection.store');

        // Start Product Synchronization
        Route::post('/website-connection/sync', [
            WebsiteConnectionController::class,
            'sync',
        ])->name('website-connection.sync');

        // Synchronize Products in Batches
        Route::post('/website-connection/sync-batch', [
            WebsiteConnectionController::class,
            'syncBatch',
        ])->name('website-connection.sync-batch');

        // Get Synchronized Products
        Route::get('/website-connection/synced-products', [
            WebsiteConnectionController::class,
            'syncedProducts',
        ])->name('website-connection.synced-products');

        // WhatsApp Connection
        Route::get('/whatsapp-connection', [
            WhatsAppConnectionController::class,
            'show',
        ])->name('whatsapp-connection.show');

        Route::post('/whatsapp-connection/disconnect', [
            WhatsAppConnectionController::class,
            'disconnect',
        ])->name('whatsapp-connection.disconnect');

        // Social Media Connections
        Route::get('/social-media', [
            MessengerConnectionController::class,
            'index',
        ])->name('social-media.index');

        Route::get('/social-media/facebook/redirect', [
            MessengerConnectionController::class,
            'redirectToFacebook',
        ])->name('social-media.facebook.redirect');

        Route::get('/social-media/facebook/callback', [
            MessengerConnectionController::class,
            'handleFacebookCallback',
        ])->name('social-media.facebook.callback');

        Route::post('/social-media/facebook/select-page', [
            MessengerConnectionController::class,
            'selectFacebookPage',
        ])->name('social-media.facebook.select-page');

        Route::post('/social-media/connect-instagram', [
            MessengerConnectionController::class,
            'connectInstagram',
        ])->name('social-media.connect-instagram');

        Route::post('/social-media/connect-whatsapp', [
            MessengerConnectionController::class,
            'connectWhatsApp',
        ])->name('social-media.connect-whatsapp');

        Route::post('/social-media/disconnect', [
            MessengerConnectionController::class,
            'disconnect',
        ])->name('social-media.disconnect');

       // AI Assistant
Route::get('/ai-assistant', [
    AIAssistantController::class,
    'index',
])->name('ai-assistant.index');

// Save AI Provider Settings
Route::post('/ai-assistant/provider', [
    AIAssistantController::class,
    'saveProvider',
])->name('ai-assistant.provider.save');

 Route::post('/ai-assistant/instructions', [
                    AIAssistantController::class,
                   'saveInstructions',
                    ])->name('ai-assistant.instructions.save');

                    // AI Assistant
Route::get('/ai-assistant', [
    AIAssistantController::class,
    'index',
])->name('ai-assistant.index');

Route::post('/ai-assistant/provider', [
    AIAssistantController::class,
    'saveProvider',
])->name('ai-assistant.provider.save');

Route::post('/ai-assistant/instructions', [
    AIAssistantController::class,
    'saveInstructions',
])->name('ai-assistant.instructions.save');

Route::post('/ai-assistant/training-examples', [
    AIAssistantController::class,
    'storeTrainingExample',
])->name('ai-assistant.training-examples.store');

Route::delete('/ai-assistant/training-examples/{exampleId}', [
    AIAssistantController::class,
    'destroyTrainingExample',
])->name('ai-assistant.training-examples.destroy');

Route::post('/ai-assistant/knowledge-entries', [
    AIAssistantController::class,
    'storeKnowledgeEntry',
])->name('ai-assistant.knowledge-entries.store');

Route::post('/ai-assistant/test', [
    AIAssistantController::class,
    'testAssistant',
])->name('ai-assistant.test');

Route::delete('/ai-assistant/knowledge-entries/{entryId}', [
    AIAssistantController::class,
    'destroyKnowledgeEntry',
])->name('ai-assistant.knowledge-entries.destroy');


Route::get('/settings', [
    OrganizationSettingsController::class,
    'index',
])->name('settings.index');

Route::put('/settings/profile', [
    OrganizationSettingsController::class,
    'updateProfile',
])->name('settings.profile.update');

Route::put('/settings/owner', [
    OrganizationSettingsController::class,
    'updateOwner',
])->name('settings.owner.update');

Route::post('/settings/owner/photo', [
    OrganizationSettingsController::class,
    'updateOwnerPhoto',
])->name('settings.owner.photo.update');

Route::delete('/settings/owner/photo', [
    OrganizationSettingsController::class,
    'deleteOwnerPhoto',
])->name('settings.owner.photo.delete');

    });

// ======================================================
// PUBLIC CUSTOMER CHAT ROUTES
// ======================================================

// Customer Contact Form
Route::get('/contact/{organizationId}', [
    CustomerConversationController::class,
    'create',
])->name('public.contact.create');

// Submit Customer Message
Route::post('/contact/{organizationId}', [
    CustomerConversationController::class,
    'store',
])->name('public.contact.store');

// Customer Chat Page
Route::get('/chat/{token}', [
    CustomerConversationController::class,
    'show',
])->name('public.chat.show');

// Customer Reply
Route::post('/chat/{token}/reply', [
    CustomerConversationController::class,
    'reply',
])->name('public.chat.reply');

// ======================================================
// PROFILE ROUTES
// ======================================================

Route::middleware(['auth:superadmin', '2fa', 'superadmin'])->group(function () {

    Route::get('/admin/profile', [
        ProfileController::class,
        'edit',
    ])->name('admin.profile.edit');

    Route::patch('/admin/profile', [
        ProfileController::class,
        'update',
    ])->name('admin.profile.update');

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');

    // Profile Picture
    Route::post('/profile/photo', [
        ProfilePhotoController::class,
        'update',
    ])->name('profile.photo.update');

    Route::delete('/profile/photo', [
        ProfilePhotoController::class,
        'destroy',
    ])->name('profile.photo.destroy');

});

// ======================================================
// ADMIN ROUTES
// ======================================================

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Login and Logout
        Route::get('/login', [
            AdminLoginController::class,
            'showLoginForm',
        ])->name('login');

        Route::post('/login', [
            AdminLoginController::class,
            'login',
        ])->name('login.submit');

        Route::post('/logout', [
            AdminLoginController::class,
            'logout',
        ])->name('logout');

        // Appearance Settings - Super Admin Only
        Route::post('/appearance/reset', [
            AppearanceController::class,
            'reset',
        ])->middleware(['auth:superadmin', '2fa', 'superadmin'])
            ->name('appearance.reset');

        Route::get('/appearance', [
            AppearanceController::class,
            'index',
        ])->middleware(['auth:superadmin', '2fa', 'superadmin'])
            ->name('appearance.index');

        Route::post('/appearance', [
            AppearanceController::class,
            'update',
        ])->middleware(['auth:superadmin', '2fa', 'superadmin'])
            ->name('appearance.update');

        // Activity Logs - Super Admin Only
        Route::get('/activity-logs', [
            ActivityLogController::class,
            'index',
        ])->middleware(['auth:superadmin', '2fa', 'superadmin'])
            ->name('activity-logs.index');

        // Notification Management
        Route::prefix('notifications')
            ->name('notifications.')
            ->middleware(['auth:superadmin', '2fa'])
            ->group(function () {

                Route::get('/', [
                    NotificationController::class,
                    'index',
                ])->name('index');

                Route::post('/{id}/read', [
                    NotificationController::class,
                    'markAsRead',
                ])->name('read');

                Route::post('/read-all', [
                    NotificationController::class,
                    'markAllAsRead',
                ])->name('readAll');

                Route::delete('/{id}', [
                    NotificationController::class,
                    'destroy',
                ])->name('destroy');

            });

        // Login Sessions - Super Admin Only
        Route::get('/sessions', [
            LoginSessionController::class,
            'index',
        ])->middleware(['auth:superadmin', '2fa'])
            ->name('sessions.index');

        // Logout All Other Sessions
        Route::delete('/sessions/destroy-others', [
            LoginSessionController::class,
            'destroyOthers',
        ])->middleware(['auth:superadmin', '2fa'])
            ->name('sessions.destroyOthers');

        // Terminate Individual Session
        Route::delete('/sessions/{id}', [
            LoginSessionController::class,
            'destroy',
        ])->middleware(['auth:superadmin', '2fa'])
            ->name('sessions.destroy');

        // ==================================================
        // TWO-FACTOR AUTHENTICATION
        // ==================================================

        Route::middleware('auth:superadmin')->group(function () {

            Route::get('/2fa/setup', [
                TwoFactorController::class,
                'setup',
            ])->name('2fa.setup');

            Route::post('/2fa/enable', [
                TwoFactorController::class,
                'enable',
            ])->name('2fa.enable');

            Route::get('/2fa/verify', [
                TwoFactorController::class,
                'showVerify',
            ])->name('2fa.verify');

            Route::post('/2fa/verify', [
                TwoFactorController::class,
                'verify',
            ])->name('2fa.verify.submit');

            Route::get('/2fa/settings', [
                TwoFactorController::class,
                'settings',
            ])->middleware('superadmin')
                ->name('2fa.settings');

            Route::post('/2fa/disable', [
                TwoFactorController::class,
                'disable',
            ])->middleware(['2fa', 'superadmin'])
                ->name('2fa.disable');

        });

        // ==================================================
        // SWITCH TO ORGANIZATION ACCOUNT
        // ==================================================

        Route::post('/switch-to-organization', function () {

            auth('superadmin')->logout();

            session()->forget([
                'admin_2fa_verified',
                'admin_2fa_pending',
            ]);

            return redirect()->route('login')
                ->with(
                    'status',
                    'Please log in with your organization account.'
                );

        })->middleware(['auth:superadmin', 'superadmin'])
            ->name('switch-to-organization');

        // ==================================================
        // ADMIN DASHBOARD
        // ==================================================

        Route::get('/dashboard', function () {
            return view('admin.dashboard');

        })->middleware(['auth:superadmin', '2fa'])
            ->name('dashboard');

        // ==================================================
        // TRASH MANAGEMENT
        // ==================================================

        Route::get('/trash', function (Request $request) {

            $user = auth('superadmin')->user();

            $isSuperAdmin = $user->role === 'super_admin';

            $role = Role::where(
                'name',
                $user->role
            )->first();

            $permissions = $role->permissions ?? [];

            $canViewOrganizationTrash =
                $isSuperAdmin ||
                in_array('organizations.delete', $permissions);

            $canViewRoleTrash =
                $isSuperAdmin ||
                in_array('roles.delete', $permissions);

            $canViewAdminTrash =
                $isSuperAdmin ||
                in_array('admins.delete', $permissions);

            abort_unless(
                $canViewOrganizationTrash ||
                $canViewRoleTrash ||
                $canViewAdminTrash,
                403
            );

            $organizations = $canViewOrganizationTrash
                ? Organization::onlyTrashed()
                    ->latest('deleted_at')
                    ->get()
                : collect();

            $roles = $canViewRoleTrash
                ? Role::onlyTrashed()
                    ->latest('deleted_at')
                    ->get()
                : collect();

            $admins = $canViewAdminTrash
                ? Admin::onlyTrashed()
                    ->latest('deleted_at')
                    ->get()
                : collect();

            return view('admin.trash.index', compact(
                'organizations',
                'roles',
                'admins',
                'canViewOrganizationTrash',
                'canViewRoleTrash',
                'canViewAdminTrash'
            ));

        })->middleware(['auth:superadmin', '2fa'])
            ->name('trash.index');

        // ==================================================
        // ORGANIZATION MANAGEMENT
        // ==================================================

        Route::prefix('organizations')
            ->name('organizations.')
            ->middleware(['auth:superadmin', '2fa'])
            ->group(function () {

                Route::get('/', [
                    OrganizationController::class,
                    'index',
                ])->middleware('permission:organizations.view')
                    ->name('index');

                Route::get('/create', [
                    OrganizationController::class,
                    'create',
                ])->middleware('permission:organizations.create')
                    ->name('create');

                Route::post('/', [
                    OrganizationController::class,
                    'store',
                ])->middleware('permission:organizations.create')
                    ->name('store');

                Route::get('/trash', [
                    OrganizationController::class,
                    'trash',
                ])->middleware('permission:organizations.delete')
                    ->name('trash');

                Route::post('/{id}/restore', [
                    OrganizationController::class,
                    'restore',
                ])->middleware('permission:organizations.delete')
                    ->name('restore');

                Route::get('/{organization}/edit', [
                    OrganizationController::class,
                    'edit',
                ])->middleware('permission:organizations.edit')
                    ->name('edit');

                Route::put('/{organization}', [
                    OrganizationController::class,
                    'update',
                ])->middleware('permission:organizations.edit')
                    ->name('update');

                Route::delete('/{organization}', [
                    OrganizationController::class,
                    'destroy',
                ])->middleware('permission:organizations.delete')
                    ->name('destroy');

                Route::get('/{organization}', [
                    OrganizationController::class,
                    'show',
                ])->middleware('permission:organizations.view')
                    ->name('show');


            });

        // ==================================================
        // ROLE MANAGEMENT
        // ==================================================

        Route::prefix('roles')
            ->name('roles.')
            ->middleware(['auth:superadmin', '2fa'])
            ->group(function () {

                Route::get('/', [
                    RoleController::class,
                    'index',
                ])->middleware('permission:roles.view')
                    ->name('index');

                Route::get('/create', [
                    RoleController::class,
                    'create',
                ])->middleware('permission:roles.create')
                    ->name('create');

                Route::post('/', [
                    RoleController::class,
                    'store',
                ])->middleware('permission:roles.create')
                    ->name('store');

                Route::get('/trash', [
                    RoleController::class,
                    'trash',
                ])->middleware('permission:roles.delete')
                    ->name('trash');

                Route::post('/{id}/restore', [
                    RoleController::class,
                    'restore',
                ])->middleware('permission:roles.delete')
                    ->name('restore');

                Route::get('/{role}/edit', [
                    RoleController::class,
                    'edit',
                ])->middleware('permission:roles.edit')
                    ->name('edit');

                Route::put('/{role}', [
                    RoleController::class,
                    'update',
                ])->middleware('permission:roles.edit')
                    ->name('update');

                Route::delete('/{role}', [
                    RoleController::class,
                    'destroy',
                ])->middleware('permission:roles.delete')
                    ->name('destroy');

            });

        // ==================================================
        // ADMIN MANAGEMENT
        // ==================================================

        Route::prefix('admins')
            ->name('admins.')
            ->middleware(['auth:superadmin', '2fa'])
            ->group(function () {

                Route::get('/', [
                    AdminController::class,
                    'index',
                ])->middleware('permission:admins.view')
                    ->name('index');

                Route::get('/create', [
                    AdminController::class,
                    'create',
                ])->middleware('permission:admins.create')
                    ->name('create');

                Route::post('/', [
                    AdminController::class,
                    'store',
                ])->middleware('permission:admins.create')
                    ->name('store');

                Route::get('/trash', [
                    AdminController::class,
                    'trash',
                ])->middleware('permission:admins.delete')
                    ->name('trash');

                Route::post('/{id}/restore', [
                    AdminController::class,
                    'restore',
                ])->middleware('permission:admins.delete')
                    ->name('restore');

                Route::get('/{admin}/edit', [
                    AdminController::class,
                    'edit',
                ])->middleware('permission:admins.edit')
                    ->name('edit');

                Route::put('/{admin}', [
                    AdminController::class,
                    'update',
                ])->middleware('permission:admins.edit')
                    ->name('update');

                Route::delete('/{admin}', [
                    AdminController::class,
                    'destroy',
                ])->middleware('permission:admins.delete')
                    ->name('destroy');

            });

    });

// ======================================================
// MULTIPLE ACCOUNT SWITCHER
// ======================================================

Route::middleware('auth')->group(function () {

    Route::post('/accounts/add', [
        AccountSwitcherController::class,
        'addAccount',
    ])->name('accounts.add');

    Route::post('/accounts/switch/{id}', [
        AccountSwitcherController::class,
        'switchAccount',
    ])->name('accounts.switch');

    Route::delete('/accounts/remove/{id}', [
        AccountSwitcherController::class,
        'removeAccount',
    ])->name('accounts.remove');

});

Route::get('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'verify']);
Route::post('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'receive']);

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/webhooks/messenger', [MessengerWebhookController::class, 'verify']);
Route::post('/webhooks/messenger', [MessengerWebhookController::class, 'receive']);

Route::view('/register-organization', 'auth.organization-register')
    ->name('organization.register');

    Route::get('/register-organization', [
    OrganizationRegistrationController::class,
    'create',
])->name('organization.register');

Route::post('/register-organization', [
    OrganizationRegistrationController::class,
    'store',
])->name('organization.register.store');

// Authentication Routes
require __DIR__.'/auth.php';
