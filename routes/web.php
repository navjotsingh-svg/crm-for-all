<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FacebookDataDeletionController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicLeadCaptureFormController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectShareController;
use App\Http\Controllers\PublicProjectController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\PlanCheckoutController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TenantRegistrationController;
use App\Http\Controllers\SuperAdmin\BillingController as SuperAdminBillingController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\PlanController as SuperAdminPlanController;
use App\Http\Controllers\Admin\DataDistributionController;
use App\Http\Controllers\Admin\LeadCaptureFormController;
use App\Http\Controllers\Admin\LeadDistributionController;
use App\Http\Controllers\Admin\LeadIntegrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\BellaChatController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\LeadActivityController;
use App\Http\Controllers\Staff\ActivityController as StaffActivityController;
use App\Http\Controllers\Organization\CompanyController as OrganizationCompanyController;
use App\Http\Controllers\Organization\DashboardController as OrganizationDashboardController;
use App\Http\Controllers\Organization\MetaIntegrationController as OrganizationMetaIntegrationController;
use App\Http\Controllers\Organization\StaffController as OrganizationStaffController;
use App\Http\Controllers\SuperAdmin\TenantController as SuperAdminTenantController;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

/* Public marketing & auth */
Route::get('/home', [LandingController::class, 'index'])->name('home');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
Route::view('/privacy', 'landing.privacy')->name('privacy');
Route::get('/data-deletion', [FacebookDataDeletionController::class, 'instructions'])->name('data-deletion');
Route::get('/data-deletion/status/{code}', [FacebookDataDeletionController::class, 'status'])->name('data-deletion.status');
Route::post('/facebook/data-deletion', [FacebookDataDeletionController::class, 'callback'])->name('facebook.data-deletion');
Route::get('/signup', [TenantRegistrationController::class, 'create'])->name('tenant.register');
Route::post('/signup', [TenantRegistrationController::class, 'store'])->name('tenant.register.store');
Route::get('/property/{shareToken}', [PublicProjectController::class, 'show'])->name('projects.public.show');
Route::get('/f/{token}', [PublicLeadCaptureFormController::class, 'show'])->name('capture-forms.public.show');
Route::post('/f/{token}', [PublicLeadCaptureFormController::class, 'submit'])->name('capture-forms.public.submit');

Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('loginUser');
Route::get('/webhooks/meta/{company:slug}', [LeadController::class, 'verify']);
Route::post('/webhooks/meta/{company:slug}', [LeadController::class, 'receive']);
Route::get('/webhooks/meta', [LeadController::class, 'verify']);
Route::post('/webhooks/meta', [LeadController::class, 'receive']);
Route::get('/meta-namia/webhook', [LeadController::class, 'verify']);
Route::post('/meta-namia/webhook', [LeadController::class, 'receive']);
Route::get('/webhooks/whatsapp/{company:slug}', [WhatsAppWebhookController::class, 'verify']);
Route::post('/webhooks/whatsapp/{company:slug}', [WhatsAppWebhookController::class, 'receive']);
Route::get('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'verify']);
Route::post('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'receive']);

Route::middleware('auth')->group(function () {
    Route::get('/subscription/expired', [SubscriptionController::class, 'expired'])
        ->name('subscription.expired');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/billing', [PlanCheckoutController::class, 'adminBilling'])->name('billing');
        Route::post('/billing/order', [PlanCheckoutController::class, 'createOrder'])->name('billing.order');
        Route::post('/billing/verify', [PlanCheckoutController::class, 'verify'])->name('billing.verify');
    });
});

/* Organization — channel partner */
Route::middleware(['auth', 'organization'])->prefix('organization')->name('organization.')->group(function () {
    Route::get('/dashboard', [OrganizationDashboardController::class, 'index'])->name('dashboard');
    Route::get('/companies', [OrganizationCompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [OrganizationCompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [OrganizationCompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}', [OrganizationCompanyController::class, 'show'])->name('companies.show');
    Route::get('/companies/{company}/staff', [OrganizationStaffController::class, 'index'])->name('companies.staff.index');
    Route::get('/companies/{company}/staff/create', [OrganizationStaffController::class, 'create'])->name('companies.staff.create');
    Route::post('/companies/{company}/staff', [OrganizationStaffController::class, 'store'])->name('companies.staff.store');
    Route::get('/companies/{company}/staff/{staff}/edit', [OrganizationStaffController::class, 'edit'])->name('companies.staff.edit');
    Route::put('/companies/{company}/staff/{staff}', [OrganizationStaffController::class, 'update'])->name('companies.staff.update');
    Route::get('/billing', [SubscriptionController::class, 'organizationBillingIndex'])->name('billing.index');
    Route::get('/companies/{company}/billing', [PlanCheckoutController::class, 'organizationBilling'])->name('companies.billing');
    Route::post('/companies/{company}/billing/order', [PlanCheckoutController::class, 'createOrder'])->name('companies.billing.order');
    Route::post('/companies/{company}/billing/verify', [PlanCheckoutController::class, 'verify'])->name('companies.billing.verify');
    Route::get('/integrations/meta', [OrganizationMetaIntegrationController::class, 'index'])->name('integrations.meta.index');
    Route::get('/companies/{company}/integrations/meta', [OrganizationMetaIntegrationController::class, 'edit'])->name('integrations.meta.edit');
    Route::put('/companies/{company}/integrations/meta', [OrganizationMetaIntegrationController::class, 'update'])->name('integrations.meta.update');
    Route::post('/companies/{company}/integrations/meta/sync', [OrganizationMetaIntegrationController::class, 'sync'])->name('integrations.meta.sync');
});

/* Super Admin — platform owner */
Route::middleware(['auth', 'super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tenants', [SuperAdminTenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/{tenant}', [SuperAdminTenantController::class, 'show'])->name('tenants.show');
    Route::get('/tenants/{tenant}/edit', [SuperAdminTenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/tenants/{tenant}', [SuperAdminTenantController::class, 'update'])->name('tenants.update');
    Route::get('/billing', [SuperAdminBillingController::class, 'index'])->name('billing.index');
    Route::get('/plans', [SuperAdminPlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [SuperAdminPlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [SuperAdminPlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [SuperAdminPlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [SuperAdminPlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [SuperAdminPlanController::class, 'destroy'])->name('plans.destroy');
});

/* Tenant CRM — agency admin */
Route::middleware(['auth', 'admin', 'tenant', 'industry.context'])->group(function () {
    Route::get('/admin/dashboard', [ProfileController::class, 'companyDashboard'])->name('dashboard');
    Route::get('/admin/data', [\App\Http\Controllers\Admin\DataController::class, 'index'])->name('data.index')->middleware('industry.module:data');
    Route::get('/admin/data/create', [\App\Http\Controllers\Admin\DataController::class, 'create'])->name('data.create')->middleware('industry.module:data');
    Route::post('/admin/data/create', [\App\Http\Controllers\Admin\DataController::class, 'store'])->name('data.store')->middleware('industry.module:data');
    Route::get('/admin/data-distribution', [DataDistributionController::class, 'index'])->name('data-distribution.index')->middleware('industry.module:data');
    Route::put('/admin/data-distribution', [DataDistributionController::class, 'update'])->name('data-distribution.update')->middleware('industry.module:data');
    Route::post('/admin/data-distribution/run', [DataDistributionController::class, 'runNow'])->name('data-distribution.run')->middleware('industry.module:data');
    Route::get('/admin/lead-distribution', [LeadDistributionController::class, 'index'])->name('lead-distribution.index')->middleware('industry.module:lead_distribution');
    Route::put('/admin/lead-distribution', [LeadDistributionController::class, 'update'])->name('lead-distribution.update')->middleware('industry.module:lead_distribution');
    Route::post('/admin/lead-distribution/run', [LeadDistributionController::class, 'runNow'])->name('lead-distribution.run')->middleware('industry.module:lead_distribution');
    Route::get('/admin/integrations', [LeadIntegrationController::class, 'index'])->name('integrations.index')->middleware('industry.module:integrations');
    Route::get('/admin/integrations/meta/connect', [\App\Http\Controllers\Admin\MetaOAuthController::class, 'redirect'])->name('integrations.meta.connect');
    Route::get('/admin/integrations/meta/connect/callback', [\App\Http\Controllers\Admin\MetaOAuthController::class, 'callback'])->name('integrations.meta.connect.callback');
    Route::get('/admin/integrations/meta', [LeadIntegrationController::class, 'meta'])->name('integrations.meta');
    Route::put('/admin/integrations/meta', [LeadIntegrationController::class, 'metaUpdate'])->name('integrations.meta.update');
    Route::post('/admin/integrations/meta/sync', [LeadIntegrationController::class, 'metaSync'])->name('integrations.meta.sync');
    Route::get('/admin/integrations/whatsapp/connect', [\App\Http\Controllers\Admin\WhatsAppOAuthController::class, 'redirect'])->name('integrations.whatsapp.connect');
    Route::get('/admin/integrations/whatsapp/connect/callback', [\App\Http\Controllers\Admin\WhatsAppOAuthController::class, 'callback'])->name('integrations.whatsapp.connect.callback');
    Route::get('/admin/integrations/whatsapp', [LeadIntegrationController::class, 'whatsapp'])->name('integrations.whatsapp');
    Route::put('/admin/integrations/whatsapp', [LeadIntegrationController::class, 'whatsappUpdate'])->name('integrations.whatsapp.update');
    Route::get('/admin/integrations/google-ads/connect', [\App\Http\Controllers\Admin\GoogleAdsOAuthController::class, 'redirect'])->name('integrations.google.connect');
    Route::get('/admin/integrations/google-ads/connect/callback', [\App\Http\Controllers\Admin\GoogleAdsOAuthController::class, 'callback'])->name('integrations.google.connect.callback');
    Route::get('/admin/integrations/google-ads', [LeadIntegrationController::class, 'google'])->name('integrations.google');
    Route::put('/admin/integrations/google-ads', [LeadIntegrationController::class, 'googleUpdate'])->name('integrations.google.update');
    Route::post('/admin/integrations/google-ads/sync', [LeadIntegrationController::class, 'googleSync'])->name('integrations.google.sync');
    Route::get('/admin/integrations/linkedin/connect', [\App\Http\Controllers\Admin\LinkedInOAuthController::class, 'redirect'])->name('integrations.linkedin.connect');
    Route::get('/admin/integrations/linkedin/connect/callback', [\App\Http\Controllers\Admin\LinkedInOAuthController::class, 'callback'])->name('integrations.linkedin.connect.callback');
    Route::get('/admin/integrations/linkedin', [LeadIntegrationController::class, 'linkedin'])->name('integrations.linkedin');
    Route::put('/admin/integrations/linkedin', [LeadIntegrationController::class, 'linkedinUpdate'])->name('integrations.linkedin.update');
    Route::post('/admin/integrations/linkedin/sync', [LeadIntegrationController::class, 'linkedinSync'])->name('integrations.linkedin.sync');
    Route::get('/admin/integrations/{integration}', [LeadIntegrationController::class, 'show'])->name('integrations.show');
    Route::put('/admin/integrations/{integration}', [LeadIntegrationController::class, 'update'])->name('integrations.update');
    Route::resource('capture-forms', LeadCaptureFormController::class)->except(['show'])->middleware('industry.module:capture_forms');
    Route::get('all-follow-up', [LeadController::class, 'followUp'])->name('all-follow-up');
    Route::get('all-leads/{lead}/edit-form', [LeadController::class, 'editForm'])->name('all-leads.edit-form');
    Route::resource('all-leads', LeadController::class);
    Route::middleware('industry.module:products')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::get('/property-links', [ProjectShareController::class, 'index'])->name('property-links.index');
    });
    Route::resource('status', StatusController::class);
    Route::post('admin/all-leads/{id}/status', [LeadController::class, 'updateStatus'])->name('all-leads.update-status');
    Route::post('admin/all-leads/{id}/follow-up', [LeadController::class, 'storeFollowUp'])->name('all-leads.followup');
    Route::post('/all-leads-import', [LeadController::class, 'import'])->name('all-leads.import');
    Route::post('/leads-paste-import', [LeadController::class, 'pasteImport'])->name('leads.pasteImport');
    Route::post('/leads-bulk-assign', [LeadController::class, 'bulkAssign'])->name('leads.bulkAssign');
    Route::post('/admin/leads/list-columns', [\App\Http\Controllers\LeadListColumnController::class, 'update'])->name('all-leads.list-columns.update');
    Route::post('/admin/leads/list-columns/reset', [\App\Http\Controllers\LeadListColumnController::class, 'reset'])->name('all-leads.list-columns.reset');
    Route::get('project-leads/{id}', [LeadController::class, 'projectLeads'])->name('project-leads');
    Route::get('status-leads/{id}', [LeadController::class, 'statusLeads'])->name('status-leads');
    Route::get('all-new-leads', [LeadController::class, 'allNewLeads'])->name('all-new-leads');
    Route::get('/admin-complete-follow-up/{id}', [LeadController::class, 'completeFollowUp'])->name('admin-complete-follow-up');
    Route::get('/staff', [AdminStaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [AdminStaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [AdminStaffController::class, 'store'])->name('staff.store');
    Route::delete('/staff/{staff}', [AdminStaffController::class, 'destroy'])->name('staff.destroy');
    Route::post('/staff/extra-seat/order', [PlanCheckoutController::class, 'createExtraSeatOrder'])->name('staff.extra-seat.order');
    Route::post('/staff/extra-seat/verify', [PlanCheckoutController::class, 'verifyExtraSeat'])->name('staff.extra-seat.verify');
    Route::get('/staff/{staff}/edit', [AdminStaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [AdminStaffController::class, 'update'])->name('staff.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('industry.module:reports');
    Route::get('/reports/leads', [ReportController::class, 'leads'])->name('reports.leads')->middleware('industry.module:reports');
    Route::get('/reports/platform-quality', [ReportController::class, 'platforms'])->name('reports.platforms')->middleware('industry.module:reports');
    Route::get('/reports/staff', [ReportController::class, 'staff'])->name('reports.staff')->middleware('industry.module:reports');
    Route::get('/reports/staff/{staff}', [ReportController::class, 'staffShow'])->name('reports.staff.show')->middleware('industry.module:reports');
    Route::get('/reports/activity-today', [ReportController::class, 'activityToday'])->name('reports.activity-today')->middleware('industry.module:reports');
    Route::get('/admin/bella', [BellaChatController::class, 'index'])->name('bella.index');
    Route::post('/admin/bella/ask', [BellaChatController::class, 'ask'])->name('bella.ask');
    Route::post('/admin/bella/clear', [BellaChatController::class, 'clear'])->name('bella.clear');
    Route::post('admin/all-leads/{id}/calls', [LeadActivityController::class, 'storeCall'])->name('all-leads.calls.store');
    Route::post('admin/all-leads/{id}/whatsapp', [LeadActivityController::class, 'logWhatsapp'])->name('all-leads.whatsapp.log');
    Route::post('admin/all-leads/{id}/email', [LeadActivityController::class, 'logEmail'])->name('all-leads.email.log');
    Route::post('admin/all-leads/{id}/visits', [LeadActivityController::class, 'storeVisit'])->name('all-leads.visits.store');
    Route::post('admin/visits/{visit}/update', [LeadActivityController::class, 'updateVisit'])->name('all-leads.visits.update');
    Route::post('admin/visits/{visit}/complete', [LeadActivityController::class, 'completeVisit'])->name('all-leads.visits.complete');
    Route::post('admin/all-leads/{lead}/notes', [\App\Http\Controllers\LeadDocumentController::class, 'storeNotes'])->name('all-leads.notes.store');
    Route::delete('admin/all-leads/{lead}/notes/{note}', [\App\Http\Controllers\LeadDocumentController::class, 'destroyNote'])->name('all-leads.notes.destroy');
    Route::post('admin/all-leads/{lead}/attachments', [\App\Http\Controllers\LeadDocumentController::class, 'storeAttachments'])->name('all-leads.attachments.store');
    Route::get('admin/all-leads/{lead}/attachments/{attachment}/download', [\App\Http\Controllers\LeadDocumentController::class, 'downloadAttachment'])->name('all-leads.attachments.download');
    Route::delete('admin/all-leads/{lead}/attachments/{attachment}', [\App\Http\Controllers\LeadDocumentController::class, 'destroyAttachment'])->name('all-leads.attachments.destroy');
});

/* Tenant CRM — data pool (assign, review, convert) + tasks */
Route::middleware(['auth', 'tenant', 'industry.context'])->group(function () {
    Route::get('/view-data', [\App\Http\Controllers\Admin\DataController::class, 'viewIndex'])->name('view-data.index')->middleware('industry.module:data');
    Route::post('/data/bulk-assign', [\App\Http\Controllers\Admin\DataController::class, 'bulkAssign'])->name('data.bulk-assign')->middleware('industry.module:data');
    Route::post('/data/bulk-status', [\App\Http\Controllers\Admin\DataController::class, 'bulkUpdateStatus'])->name('data.bulk-status')->middleware('industry.module:data');
    Route::post('/data/convert-interested', [\App\Http\Controllers\Admin\DataController::class, 'bulkConvertInterested'])->name('data.bulk-convert-interested')->middleware('industry.module:data');

    Route::get('/tasks', [\App\Http\Controllers\LeadTaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [\App\Http\Controllers\LeadTaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [\App\Http\Controllers\LeadTaskController::class, 'update'])->name('tasks.update');
    Route::post('/tasks/{task}/complete', [\App\Http\Controllers\LeadTaskController::class, 'complete'])->name('tasks.complete');
    Route::get('/tasks/reminders/pending', [\App\Http\Controllers\LeadTaskController::class, 'pendingReminders'])->name('tasks.reminders.pending');
    Route::post('/tasks/{task}/reminders/ack', [\App\Http\Controllers\LeadTaskController::class, 'acknowledgeReminder'])->name('tasks.reminders.ack');

    Route::middleware(['can:reception_access', 'industry.module:reception'])->group(function () {
        Route::get('/reception', [\App\Http\Controllers\ReceptionController::class, 'index'])->name('reception.index');
        Route::post('/reception', [\App\Http\Controllers\ReceptionController::class, 'store'])->name('reception.store');
        Route::patch('/reception/{visit}/status', [\App\Http\Controllers\ReceptionController::class, 'updateStatus'])->name('reception.update-status');
        Route::post('/reception/{visit}/convert', [\App\Http\Controllers\ReceptionController::class, 'convert'])->name('reception.convert');
        Route::get('/reception/{visit}/edit-form', [\App\Http\Controllers\ReceptionController::class, 'editForm'])->name('reception.edit-form');
        Route::post('/reception/{visit}', [\App\Http\Controllers\ReceptionController::class, 'update'])->name('reception.update');
        Route::get('/reception/lookup-phone', [\App\Http\Controllers\ReceptionController::class, 'lookupPhone'])->name('reception.lookup-phone');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* Tenant CRM — agents */
Route::middleware(['auth', 'staff', 'tenant', 'industry.context'])->group(function () {
    Route::get('/staff/dashboard', [ProfileController::class, 'companyDashboard'])->name('company-dashboard');
    Route::get('/my-data', [\App\Http\Controllers\Admin\DataController::class, 'staffIndex'])->name('my-data.index')->middleware('industry.module:data');
    Route::get('leads/{lead}/edit-form', [LeadController::class, 'editForm'])->name('leads.edit-form');
    Route::resource('leads', LeadController::class);
    Route::post('staff/leads/{id}/status', [LeadController::class, 'updateStatus'])->name('leads.update-status');
    Route::post('staff/leads/{id}/follow-up', [LeadController::class, 'storeFollowUp'])->name('leads.followup');
    Route::get('follow-up', [LeadController::class, 'followUp'])->name('follow-up');
    Route::post('/leads-import', [LeadController::class, 'import'])->name('leads.import');
    Route::post('/staff-leads-paste-import', [LeadController::class, 'pasteImport'])->name('staff.paste-import');
    Route::post('/staff-leads-bulk-assign', [LeadController::class, 'bulkAssign'])->name('staff.bulk-assign');
    Route::post('/staff/leads/list-columns', [\App\Http\Controllers\LeadListColumnController::class, 'update'])->name('leads.list-columns.update');
    Route::post('/staff/leads/list-columns/reset', [\App\Http\Controllers\LeadListColumnController::class, 'reset'])->name('leads.list-columns.reset');
    Route::get('new-leads', [LeadController::class, 'allNewLeads'])->name('new-leads');
    Route::get('staff-project-leads/{id}', [LeadController::class, 'projectLeads'])->name('staff-project-leads');
    Route::get('staff-status-leads/{id}', [LeadController::class, 'statusLeads'])->name('staff-status-leads');
    Route::get('/complete-follow-up/{id}', [LeadController::class, 'completeFollowUp'])->name('complete-follow-up');
    Route::get('/my-activity', [StaffActivityController::class, 'index'])->name('my-activity');
    Route::get('/staff/property-links', [ProjectShareController::class, 'index'])->name('staff.property-links.index')->middleware('industry.module:catalog_links');
    Route::post('staff/leads/{id}/calls', [LeadActivityController::class, 'storeCall'])->name('leads.calls.store');
    Route::post('staff/leads/{id}/whatsapp', [LeadActivityController::class, 'logWhatsapp'])->name('leads.whatsapp.log');
    Route::post('staff/leads/{id}/email', [LeadActivityController::class, 'logEmail'])->name('leads.email.log');
    Route::post('staff/leads/{id}/visits', [LeadActivityController::class, 'storeVisit'])->name('leads.visits.store');
    Route::post('staff/visits/{visit}/update', [LeadActivityController::class, 'updateVisit'])->name('leads.visits.update');
    Route::post('staff/visits/{visit}/complete', [LeadActivityController::class, 'completeVisit'])->name('leads.visits.complete');
    Route::post('staff/leads/{lead}/notes', [\App\Http\Controllers\LeadDocumentController::class, 'storeNotes'])->name('leads.notes.store');
    Route::delete('staff/leads/{lead}/notes/{note}', [\App\Http\Controllers\LeadDocumentController::class, 'destroyNote'])->name('leads.notes.destroy');
    Route::post('staff/leads/{lead}/attachments', [\App\Http\Controllers\LeadDocumentController::class, 'storeAttachments'])->name('leads.attachments.store');
    Route::get('staff/leads/{lead}/attachments/{attachment}/download', [\App\Http\Controllers\LeadDocumentController::class, 'downloadAttachment'])->name('leads.attachments.download');
    Route::delete('staff/leads/{lead}/attachments/{attachment}', [\App\Http\Controllers\LeadDocumentController::class, 'destroyAttachment'])->name('leads.attachments.destroy');
});

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return 'Cache cleared!';
});

Route::get('/cron/scheduler', function () {
    Artisan::call('schedule:run');
    return 'OK';
});

require __DIR__.'/auth.php';
