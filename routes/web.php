<?php

use App\Http\Controllers\ReminderController;
use App\Http\Controllers\TestingController;
use App\Livewire\External\Dashboard as ExternalDashboard;
use App\Livewire\External\ViewIndicator;
use App\Livewire\Internal\Cip\Assignments;
use App\Livewire\Internal\Cip\Dashboard;
use App\Livewire\Internal\Cip\Forms;
use App\Livewire\Internal\Cip\Indicators;
use App\Livewire\Internal\Cip\Reports;
use App\Livewire\Internal\Cip\Submissions;
use App\Livewire\Internal\Cip\SubPeriod;
use App\Livewire\Internal\Cip\ViewIndicators;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

//Route::get('/testing', [QueueTestController::class, 'handle']);
//Route::get('/reset-table', [QueueTestController::class, 'initZeroReport']);
Route::get('correct-diss', function () {
    \App\Models\SubmissionTarget::with('indicator')->where('target_name', 'Total (% Percentage)')->update(['target_name' => 'Total']);
    return response()->json(['success' => true]);
});
Route::get('/duo', function () {
    $aa = new App\Helpers\rtc_market\indicators\indicator_A1(financial_year: 4);

    dd($aa->getDisaggregations());
})->name('duo');
Route::get('/logout', function () {

    return abort(404);
});

Route::get('re-send-reminders', [ReminderController::class, 'send'])->name('reminders');
Route::get('/test', [TestingController::class, 'index'])->name('test');

////Route::get('/download-templates', [App\Http\Controllers\FormsExportController::class, 'export'])->name('download-templates');

if (! function_exists('registerFormRoutes')) {

    function registerFormRoutes($prefix, $role)
    {
        // Reports
        Route::get($prefix . '/aggregate/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\Reports\Add::class)
            ->name($role . '-rtc-form-add');

        Route::get($prefix . '/report-form/view', App\Livewire\Forms\RtcMarket\Reports\View::class)
            ->name($role . '-report-form-view');


        // RTC Production and Marketing - Farmers
        Route::get($prefix . '/rtc-production-and-marketing-form-farmers/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\RtcProductionFarmers\Add::class)
            ->name($role . '-rtc-production-and-marketing-form-farmers-add');

        Route::get($prefix . '/rtc-production-and-marketing-form-farmers/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcProductionFarmers\Edit::class)
            ->name($role . '-rtc-production-and-marketing-form-farmers-edit');

        Route::get($prefix . '/rtc-production-and-marketing-form-farmers/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcProductionFarmers\Upload::class)
            ->name($role . '-rtc-production-and-marketing-form-farmers-upload');

        Route::get($prefix . '/rtc-production-and-marketing-form-farmers/view/{batch?}', App\Livewire\Forms\RtcMarket\RtcProductionFarmers\View::class)
            ->name($role . '-rtc-production-and-marketing-form-farmers-view');


        // RTC Production and Marketing - Processors and Traders
        Route::get($prefix . '/rtc-production-and-marketing-form-processors-and-traders/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\RtcProductionProcessors\Add::class)
            ->name($role . '-rtc-production-and-marketing-form-processors-and-traders-add');

        Route::get($prefix . '/rtc-production-and-marketing-form-processors-and-traders/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcProductionProcessors\Upload::class)
            ->name($role . '-rtc-production-and-marketing-form-processors-and-traders-upload');

        Route::get($prefix . '/rtc-production-and-marketing-form-processors-and-traders/view/{batch?}', App\Livewire\Forms\RtcMarket\RtcProductionProcessors\View::class)
            ->name($role . '-rtc-production-and-marketing-form-processors-and-traders-view');

        Route::get($prefix . '/rtc-production-and-marketing-form-processors-and-traders/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcProductionProcessors\Edit::class)
            ->name($role . '-rtc-production-and-marketing-form-processors-and-traders-edit');


        // RTC Consumption
        Route::get($prefix . '/rtc-consumption-form/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\RtcConsumption\Add::class)
            ->name($role . '-rtc-consumption-form-add');

        Route::get($prefix . '/rtc-consumption-form/view/{batch?}', App\Livewire\Forms\RtcMarket\RtcConsumption\View::class)
            ->name($role . '-rtc-consumption-form-view');

        Route::get($prefix . '/rtc-consumption-form/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcConsumption\Upload::class)
            ->name($role . '-rtc-consumption-form-upload');

        Route::get($prefix . '/rtc-consumption-form/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcConsumption\Edit::class)
            ->name($role . '-rtc-consumption-form-edit');


        // Attendance Register
        Route::get($prefix . '/attendance-register/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\AttendanceRegister\Add::class)
            ->name($role . '-attendance-register-add');

        Route::get($prefix . '/attendance-register/view/{batch?}', App\Livewire\Forms\RtcMarket\AttendanceRegister\View::class)
            ->name($role . '-attendance-register-view');

        Route::get($prefix . '/attendance-register/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\AttendanceRegister\Edit::class)
            ->name($role . '-attendance-register-edit');

        Route::get($prefix . '/attendance-register/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\AttendanceRegister\Upload::class)
            ->name($role . '-attendance-register-upload');


        // RTC Actor Recruitment
        Route::get($prefix . '/rtc-actor-recruitment-form/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\RtcRecruitment\Add::class)
            ->name($role . '-rtc-actor-recruitment-form-add');

        Route::get($prefix . '/rtc-actor-recruitment-form/view/{batch?}', App\Livewire\Forms\RtcMarket\RtcRecruitment\View::class)
            ->name($role . '-rtc-actor-recruitment-form-view');

        Route::get($prefix . '/rtc-actor-recruitment-form/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcRecruitment\Upload::class)
            ->name($role . '-rtc-actor-recruitment-form-upload');

        Route::get($prefix . '/rtc-actor-recruitment-form/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\RtcRecruitment\Edit::class)
            ->name($role . '-rtc-actor-recruitment-form-edit');


        // Seed Distribution Register
        Route::get($prefix . '/seed-distribution-register/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\OtherForms\SeedBeneficiaries\Add::class)
            ->name($role . '-seed-distribution-register-add');

        Route::get($prefix . '/seed-distribution-register/view/{batch?}/{crop?}', App\Livewire\OtherForms\SeedBeneficiaries\View::class)
            ->name($role . '-seed-distribution-register-view');

        Route::get($prefix . '/seed-distribution-register/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\OtherForms\SeedBeneficiaries\Upload::class)
            ->name($role . '-seed-distribution-register-upload');

        Route::get($prefix . '/seed-distribution-register/edit/{id}/{uuid}', App\Livewire\OtherForms\SeedBeneficiaries\Edit::class)
            ->name($role . '-seed-distribution-register-edit');


        // Production and Marketing Log
        Route::get($prefix . '/production-and-marketing-log-form/add/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}', App\Livewire\Forms\RtcMarket\ProductionMarketingLog\Add::class)
            ->name($role . '-production-and-marketing-log-form-add');

        Route::get($prefix . '/production-and-marketing-log-form/view/{batch?}/{crop?}', App\Livewire\Forms\RtcMarket\ProductionMarketingLog\View::class)
            ->name($role . '-production-and-marketing-log-form-view');

        Route::get($prefix . '/production-and-marketing-log-form/upload/{form_id}/{indicator_id}/{financial_year_id}/{month_period_id}/{submission_period_new_id}/{uuid}', App\Livewire\Forms\RtcMarket\ProductionMarketingLog\Upload::class)
            ->name($role . '-production-and-marketing-log-form-upload');

        Route::get($prefix . '/production-and-marketing-log-form/edit/{id}/{uuid}', App\Livewire\Forms\RtcMarket\ProductionMarketingLog\Edit::class)
            ->name($role . '-production-and-marketing-log-form-edit');
    }
}
// Profile route
//Independent Routes
Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('admin-trade-activity-dashboard');

// Admin routes
Route::middleware([
    'auth',
    'role:admin',
    'verified',

])->prefix('admin')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin-dashboard');
    Route::get('/dashboard-2', \App\Livewire\Admin\Dashboard2::class)->name('admin-dashboard-2');
    Route::get('/dashboard-3', \App\Livewire\Admin\Dashboard3::class)->name('admin-dashboard-3');
    Route::get('/users', \App\Livewire\Admin\Users\ListUsers::class)->name('admin-users');
    Route::get('/system-setup', \App\Livewire\Admin\System\Setup::class)->name('admin-setup');
    Route::get('/cgiar-projects', \App\Livewire\Admin\Data\CgiarProjects::class)->name('admin-cgiar-projects');
    Route::get('/projects', \App\Livewire\Admin\Data\Projects::class)->name('admin-projects');
    Route::get('/project-operations', \App\Livewire\Admin\Data\ReportingPeriod::class)->name('admin-period');
    Route::get('/indicators', \App\Livewire\Admin\Data\Indicators::class)->name('admin-indicators');
    Route::get('/indicators/view/{id}', \App\Livewire\Admin\Data\ViewIndicators::class)->where('id', '[0-9]+')->name('admin-indicator-view');
    Route::get('/indicators/lead-partners', \App\Livewire\Admin\Data\LeadPartners::class)->name('admin-leads');
    Route::get('/sources/{indicator_no?}', \App\Livewire\Admin\Data\IndicatorSources::class)->name('admin-sources');
    Route::get('/indicators-targets', \App\Livewire\Admin\Data\IndicatorTargets::class)->name('admin-indicators-targets');
    Route::get('/assigned-targets', \App\Livewire\Admin\Data\AssignedTargets::class)->name('admin-assigned-targets');
    Route::get('/forms', \App\Livewire\Admin\Operations\Forms::class)->name('admin-forms');
    Route::get('/submissions/{batch?}', \App\Livewire\Admin\Operations\Submissions::class)->name('admin-submissions');
    Route::get('/reports', \App\Livewire\Admin\Operations\Reports::class)->name('admin-reports');
    Route::get('/baseline/{baselineDataId?}', App\Livewire\Baseline\UpdateBaselineData::class)->name('admin-baseline');
    Route::get('/submission-period', \App\Livewire\Admin\Operations\SubmissionPeriod::class)->name('admin-submission-period');
    Route::get('/queues-monitor', \App\Livewire\Admin\Operations\Jobs::class)->name('admin-jobs');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('admin-targets');
    Route::get('/indicator-targets', App\Livewire\Targets\IndicatorTargets::class)->name('admin-std-targets');
    Route::get('/user-roles', \App\Livewire\Admin\Users\UserRoles::class)->name('admin-user-roles');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('admin-markets-manage-data');
    Route::get('/marketing/submit-data/{id?}', \App\Livewire\Internal\Cip\Markets\SubmitData::class)->name('admin-markets-submit-data');
    Route::get('/gross-margin/manage-data', \App\Livewire\Internal\Cip\GrossMargin\ManageData::class)->name('admin-gross-margin-manage-data');
    Route::get('/gross-margin/add-data', \App\Livewire\Internal\Cip\GrossMargin\AddData::class)->name('admin-gross-margin-add-data');
    Route::get('/gross-margin/upload-data', \App\Livewire\Internal\Cip\GrossMargin\UploadData::class)->name('admin-gross-margin-upload-data');
    Route::get('/gross-margin/gross-margin-category-items', \App\Livewire\Internal\Cip\GrossMargin\AddGrossCategory::class)->name('admin-gross-margin-items');
    Route::get('/products/add-data', \App\Livewire\External\Products\AddData::class)->name('admin-products-add-data');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('admin-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('admin-products-upload-data');
    Route::get('enterprise-management', \App\Livewire\Admin\Operations\EnterpriseManagement::class)->name('admin-enterprise-management');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('admin-profile');

    Route::get('/aggregated-reports', \App\Livewire\Admin\Operations\AggregatedReportsPage::class)->name('admin-aggregated-reports');
Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('admin-trade-activity-dashboard');
Route::get('/trade-activity/upload', \App\Livewire\Internal\Cip\TradeActivity\Upload::class)->name('admin-trade-activity-upload');

    // Form routes
    registerFormRoutes('/forms/{project}', 'admin');
});

Route::middleware([
    'auth',
    'role:monitor',
    'verified',

])->prefix('monitor')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('monitor-dashboard');
    Route::get('/dashboard-2', \App\Livewire\Admin\Dashboard2::class)->name('monitor-dashboard-2');
    Route::get('/dashboard-3', \App\Livewire\Admin\Dashboard3::class)->name('monitor-dashboard-3');
    Route::get('/users', \App\Livewire\Admin\Users\ListUsers::class)->name('monitor-users');
    Route::get('/system-setup', \App\Livewire\Admin\System\Setup::class)->name('monitor-setup');
    Route::get('/cgiar-projects', \App\Livewire\Admin\Data\CgiarProjects::class)->name('monitor-cgiar-projects');
    Route::get('/projects', \App\Livewire\Admin\Data\Projects::class)->name('monitor-projects');
    Route::get('/project-operations', \App\Livewire\Admin\Data\ReportingPeriod::class)->name('monitor-period');
    Route::get('/indicators', \App\Livewire\Admin\Data\Indicators::class)->name('monitor-indicators');
    Route::get('/indicators/view/{id}', \App\Livewire\Admin\Data\ViewIndicators::class)->where('id', '[0-9]+')->name('monitor-indicator-view');
    Route::get('/indicators/lead-partners', \App\Livewire\Admin\Data\LeadPartners::class)->name('monitor-leads');
    Route::get('/sources', \App\Livewire\Admin\Data\IndicatorSources::class)->name('monitor-sources');
    Route::get('/indicators-targets', \App\Livewire\Admin\Data\IndicatorTargets::class)->name('monitor-indicators-targets');
    Route::get('/assigned-targets', \App\Livewire\Admin\Data\AssignedTargets::class)->name('monitor-assigned-targets');
    Route::get('/forms', \App\Livewire\Admin\Operations\Forms::class)->name('monitor-forms');
    Route::get('/submissions/{batch?}', \App\Livewire\Admin\Operations\Submissions::class)->name('monitor-submissions');
    Route::get('/reports', \App\Livewire\Admin\Operations\Reports::class)->name('monitor-reports');
    Route::get('/baseline/{baselineDataId?}', App\Livewire\Baseline\UpdateBaselineData::class)->name('monitor-baseline');
    Route::get('/submission-period', \App\Livewire\Admin\Operations\SubmissionPeriod::class)->name('monitor-submission-period');
    Route::get('/queues-monitor', \App\Livewire\Admin\Operations\Jobs::class)->name('monitor-jobs');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('monitor-targets');
    Route::get('/indicator-targets', App\Livewire\Targets\IndicatorTargets::class)->name('monitor-std-targets');
    Route::get('/user-roles', \App\Livewire\Admin\Users\UserRoles::class)->name('monitor-user-roles');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('monitor-markets-manage-data');
    Route::get('/marketing/submit-data/{id?}', \App\Livewire\Internal\Cip\Markets\SubmitData::class)->name('monitor-markets-submit-data');
    Route::get('/gross-margin/manage-data', \App\Livewire\Internal\Cip\GrossMargin\ManageData::class)->name('monitor-gross-margin-manage-data');
    Route::get('/gross-margin/add-data', \App\Livewire\Internal\Cip\GrossMargin\AddData::class)->name('monitor-gross-margin-add-data');
    Route::get('/gross-margin/upload-data', \App\Livewire\Internal\Cip\GrossMargin\UploadData::class)->name('monitor-gross-margin-upload-data');
    Route::get('/gross-margin/gross-margin-category-items', \App\Livewire\Internal\Cip\GrossMargin\AddGrossCategory::class)->name('monitor-gross-margin-items');
    Route::get('/products/add-data', \App\Livewire\External\Products\AddData::class)->name('monitor-products-add-data');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('monitor-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('monitor-products-upload-data');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('monitor-profile');
    Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('monitor-trade-activity-dashboard');
    Route::get('/trade-activity/upload', \App\Livewire\Internal\Cip\TradeActivity\Upload::class)->name('monitor-trade-activity-upload');
    // Form routes
    registerFormRoutes('/forms/{project}', 'monitor');
});
// CIP Internal routes
Route::middleware([
    'auth',
    'role:manager',
    'check_baseline',
])->prefix('cip')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('cip-dashboard');
    Route::get('/dashboard-2', \App\Livewire\Internal\Manager\Dashboard2::class)->name('cip-dashboard-2');
    Route::get('/dashboard-3', \App\Livewire\Internal\Manager\Dashboard3::class)->name('cip-dashboard-3');
    Route::get('/indicators', Indicators::class)->name('cip-indicators');
    Route::get('/indicators/view/{id}', ViewIndicators::class)->where('id', '[0-9]+')->name('cip-indicator-view');
    Route::get('/forms', Forms::class)->name('cip-forms');
    Route::get('/submissions/{batch?}', Submissions::class)->name('cip-submissions');
    Route::get('/reports', Reports::class)->name('cip-reports');
    Route::get('/submission-period', SubPeriod::class)->name('cip-submission-period');

    Route::get('/indicator-targets', App\Livewire\Targets\IndicatorTargets::class)->name('cip-std-targets');
    Route::get('/indicators-and-leads', Assignments::class)->name('cip-leads');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('cip-targets');
    Route::get('/baseline/{baselineDataId?}', App\Livewire\Baseline\UpdateBaselineData::class)->where('id', '[0-9]+')->name('cip-baseline');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('cip-markets-manage-data');
    Route::get('/marketing/submit-data/{id?}', \App\Livewire\Internal\Cip\Markets\SubmitData::class)->name('cip-markets-submit-data');
    Route::get('/gross-margin/manage-data', \App\Livewire\Internal\Cip\GrossMargin\ManageData::class)->name('cip-gross-margin-manage-data');
    Route::get('/gross-margin/add-data', \App\Livewire\Internal\Cip\GrossMargin\AddData::class)->name('cip-gross-margin-add-data');
    Route::get('/gross-margin/upload-data', \App\Livewire\Internal\Cip\GrossMargin\UploadData::class)->name('cip-gross-margin-upload-data');
    Route::get('/products/add-data', \App\Livewire\External\Products\AddData::class)->name('cip-products-add-data');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('cip-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('cip-products-upload-data');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('manager-profile');
    Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('manager-trade-activity-dashboard');
    Route::get('/trade-activity/upload', \App\Livewire\Internal\Cip\TradeActivity\Upload::class)->name('manager-trade-activity-upload');
    registerFormRoutes('/forms/{project}', 'manager');
});

// CIP Internal routes
Route::middleware([
    'auth',
    'role:staff',

])->prefix('staff')->group(function () {
    Route::get('/dashboard', \App\Livewire\Internal\Staff\Dashboard::class)->name('cip-staff-dashboard');
    Route::get('/dashboard-2', \App\Livewire\Internal\Staff\Dashboard2::class)->name('cip-staff-dashboard-2');
    Route::get('/dashboard-3', \App\Livewire\Internal\Staff\Dashboard3::class)->name('cip-staff-dashboard-3');
    Route::get('/indicators', \App\Livewire\Internal\Staff\Indicators::class)->name('cip-staff-indicators');
    Route::get('/indicators/view/{id}', \App\Livewire\Internal\Staff\ViewIndicators::class)->where('id', '[0-9]+')->name('cip-staff-indicator-view');
    Route::get('/forms', \App\Livewire\Internal\Staff\Forms::class)->name('cip-staff-forms');
    Route::get('/submissions/{batch?}', \App\Livewire\Internal\Staff\Submissions::class)->name('cip-staff-submissions');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('cip-staff-targets');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('staff-markets-manage-data');
    Route::get('marketing/submit-data', \App\Livewire\Internal\Cip\Markets\SubmitData::class)->name('staff-markets-submit-data');
    Route::get('/gross-margin/manage-data', \App\Livewire\Internal\Cip\GrossMargin\ManageData::class)->name('staff-gross-margin-manage-data');
    Route::get('/gross-margin/add-data', \App\Livewire\Internal\Cip\GrossMargin\AddData::class)->name('staff-gross-margin-add-data');
    Route::get('/gross-margin/upload-data', \App\Livewire\Internal\Cip\GrossMargin\UploadData::class)->name('staff-gross-margin-upload-data');
    Route::get('/gross-margin/gross-margin-category-items', \App\Livewire\Internal\Cip\GrossMargin\AddGrossCategory::class)->name('staff-gross-margin-items');
    Route::get('/products/add-data', \App\Livewire\External\Products\AddData::class)->name('staff-products-add-data');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('staff-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('staff-products-upload-data');

    Route::get('/reports', \App\Livewire\Internal\Staff\Reports::class)->name('cip-staff-reports');
    Route::get('/submission-period', \App\Livewire\Internal\Staff\SubPeriod::class)->name('cip-staff-submission-period');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('staff-profile');
    Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('staff-trade-activity-dashboard');
    Route::get('/trade-activity/upload', \App\Livewire\Internal\Cip\TradeActivity\Upload::class)->name('staff-trade-activity-upload');
    registerFormRoutes('/forms/{project}', 'staff');
});

Route::middleware([
    'auth',
    'role:project-manager',

])->prefix('cip/project-manager')->group(function () {
    Route::get('/dashboard', \App\Livewire\Internal\Manager\Dashboard::class)->name('project-manager-dashboard');
    Route::get('/dashboard-2', \App\Livewire\Internal\Manager\Dashboard2::class)->name('project-manager-dashboard-2');
    Route::get('/dashboard-3', \App\Livewire\Internal\Manager\Dashboard3::class)->name('project-manager-dashboard-3');
    Route::get('/indicators', \App\Livewire\Internal\Manager\Indicators::class)->name('project-manager-indicators');
    Route::get('/indicators/view/{id}', \App\Livewire\Internal\Manager\ViewIndicator::class)->where('id', '[0-9]+')->name('project-manager-indicator-view');
    Route::get('/forms', \App\Livewire\Internal\Manager\Forms::class)->name('project-manager-forms');
    Route::get('/reports', \App\Livewire\Internal\Manager\Reports::class)->name('project-manager-reports');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('project-manager-targets');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('project-manager-markets-manage-data');
    Route::get('/gross-margin/manage-data', \App\Livewire\Internal\Cip\GrossMargin\ManageData::class)->name('project-manager-gross-margin-manage-data');
    Route::get('/gross-margin/gross-margin-category-items', \App\Livewire\Internal\Cip\GrossMargin\AddGrossCategory::class)->name('project-manager-gross-margin-items');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('project-manager-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('project-manager-products-upload-data');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('project-manager-profile');
    Route::get('/trade-activity/dashboard', \App\Livewire\Internal\Cip\TradeActivity\Dashboard::class)->name('project-manager-trade-activity-dashboard');
    registerFormRoutes('/forms/{project}', 'project-manager');
});
// External routes
Route::middleware([
    'auth',
    'role:external',

])->prefix('external')->group(function () {
    Route::get('/dashboard', ExternalDashboard::class)->name('external-dashboard');
    Route::get('/indicators', \App\Livewire\External\Indicators::class)->name('external-indicators');
    Route::get('/indicators/view/{id}', ViewIndicator::class)->where('id', '[0-9]+')->name('external-indicator-view');
    Route::get('/forms', \App\Livewire\External\Forms::class)->name('external-forms');
    Route::get('/submissions/{batch?}', \App\Livewire\External\Submissions::class)->name('external-submissions');
    Route::get('/submission-period', \App\Livewire\External\SubmissionPeriods::class)->name('external-submission-period');
    Route::get('/reports', \App\Livewire\External\Reports::class)->name('external-reports');
    Route::get('/view-targets', App\Livewire\Targets\View::class)->name('external-targets');
    Route::get('/products/add-data', \App\Livewire\External\Products\AddData::class)->name('external-products-add-data');
    Route::get('products/view-data', \App\Livewire\External\Products\ViewData::class)->name('external-products-view-data');
    Route::get('products/upload-data', \App\Livewire\External\Products\UploadData::class)->name('external-products-upload-data');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('external-profile');
    registerFormRoutes('/forms/{project}', 'external');
});

Route::middleware([
    'auth',
    'role:enumerator',

])->prefix('enumerator')->group(function () {
    Route::get('/dashboard', \App\Livewire\Internal\Enumerator\Dashboard::class)->name('enumerator-dashboard');
    Route::get('/submissions/{batch?}', \App\Livewire\Internal\Enumerator\Submissions::class)->name('enumerator-submissions');
    Route::get('/marketing/manage-data/{batch?}', \App\Livewire\Internal\Cip\Markets\ManageData::class)->name('enumerator-markets-manage-data');
    Route::get('/marketing/submit-data/{id?}', \App\Livewire\Internal\Cip\Markets\SubmitData::class)->name('enumerator-markets-submit-data');
    Route::get('/profile', \App\Livewire\Profile\Details::class)
        ->middleware(['auth'])
        ->name('enumerator-profile');
});
// Authentication routes
require __DIR__ . '/auth.php';
