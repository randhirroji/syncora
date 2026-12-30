<?php

    use Illuminate\Support\Facades\Route;

    use App\Http\Middleware\AdminAuth;


    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\User_profileController;
    use App\Http\Controllers\Company_profileController;
    use App\Http\Controllers\Company_roleController;
    use App\Http\Controllers\User_asset_typeController;
    use App\Http\Controllers\User_assetController;
    use App\Http\Controllers\CountryController;
    use App\Http\Controllers\StateController;
    use App\Http\Controllers\CityController;
    use App\Http\Controllers\MasterHolidayController;
    use App\Http\Controllers\BugController;
    use App\Http\Controllers\SuggestionController;
    use App\Http\Controllers\Terms_and_conditionController;

    use App\Http\Controllers\CommonController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\ForgotPasswordController;
    use App\Http\Controllers\ResetPasswordController;
    use App\Http\Controllers\SetPasswordController;
    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\CompaniesController;
    use App\Http\Controllers\Business_typeController;
    use App\Http\Controllers\BranchController;
    use App\Http\Controllers\Branch_rolesController;
    use App\Http\Controllers\ClientController;
    use App\Http\Controllers\Client_time_sheetController;
    use App\Http\Controllers\EmployeeController;
    use App\Http\Controllers\RolesController;
    use App\Http\Controllers\Work_sectorController;
    use App\Http\Controllers\LeaveController;
    use App\Http\Controllers\TaskController;
    use App\Http\Controllers\IssueController;
    use App\Http\Controllers\LeadController;
    use App\Http\Controllers\Lead_typeController;
    use App\Http\Controllers\BirthdayController;
    use App\Http\Controllers\CalendarController;
    use App\Http\Controllers\VendorsController;
    use App\Http\Controllers\Vendor_typeController;
    use App\Http\Controllers\Hr_policyController;
    use App\Http\Controllers\HolidayController;
    use App\Http\Controllers\Deployment_targetController;
    use App\Http\Controllers\NotesController;
    use App\Http\Controllers\ModulesController;
    use App\Http\Controllers\ReportsController;
    use App\Http\Controllers\User_accessController;
    use App\Http\Controllers\User_expenseController;
    use App\Http\Controllers\IdeaboxController;

    use App\Http\Controllers\Role_categoryController;
    use App\Http\Controllers\Role_responsibilityController;
    use App\Http\Controllers\User_roleController;
    use App\Http\Controllers\User_role_assignmentController;
    use App\Http\Controllers\Time_sheet_typeController;
    use App\Http\Controllers\User_time_sheetController;
    use App\Http\Controllers\Company_time_sheetController;
    use App\Http\Controllers\VisitorController;
    use App\Http\Controllers\CommunicationController;
    use App\Http\Controllers\Communication_typeController;
    
    use App\Http\Controllers\Delivery_departmentController;

    use App\Http\Controllers\Check_listController;
    use App\Http\Controllers\ProjectController;
    use App\Http\Controllers\ProductController;
    use App\Http\Controllers\ProjectNdaController;
    use App\Http\Controllers\Project_user_typeController;
    use App\Http\Controllers\ProjectVersionController;
    use App\Http\Controllers\ProjectScopeController;
    use App\Http\Controllers\ProjectTestCaseController;
    use App\Http\Controllers\ProjectTestEventController;
    use App\Http\Controllers\ProjectChangeRequestController;
    use App\Http\Controllers\ProjectModuleController;
    use App\Http\Controllers\ProjectRoleController;
    use App\Http\Controllers\ProjectAssetController;
    use App\Http\Controllers\ProjectUpdateController;
    use App\Http\Controllers\ProjectFaqController;
    use App\Http\Controllers\ProjectNoteController;
    use App\Http\Controllers\ProjectTaskController;
    use App\Http\Controllers\ProjectMaintenanceController;
    use App\Http\Controllers\ProjectIssueController;
    use App\Http\Controllers\ProjectDeploymentController;
    use App\Http\Controllers\ProjectMessageController;
    use App\Http\Controllers\Project_meetingController;
    use App\Http\Controllers\Project_dependenciesController;
    use App\Http\Controllers\ProjectCompletedController;
    use App\Http\Controllers\ProjectTimeController;
    use App\Http\Controllers\ProjectRndController;
    use App\Http\Controllers\Project_third_partyController;

    use App\Http\Controllers\EstimationController;
    use App\Http\Controllers\Estimation_typeController;

    use App\Http\Controllers\User_reach_usController;

    use App\Http\Controllers\Financial_yearController;
    use App\Http\Controllers\Company_settingController;
    use App\Http\Controllers\GoalController;
    use App\Http\Controllers\Sub_goalController;
    use App\Http\Controllers\Goal_dashbaordController;
    use App\Http\Controllers\User_taskController;
    use App\Http\Controllers\ServiceController;
    use App\Http\Controllers\HostingController;
    use App\Http\Controllers\User_notificationController;
    use App\Http\Controllers\ApiController;
    use App\Http\Controllers\Email_contentController;
    use App\Http\Controllers\Email_footerController;
    use App\Http\Controllers\TechnologyController;
    use App\Http\Controllers\BankController;
    use App\Http\Controllers\Holding_typeController;
    use App\Http\Controllers\Account_typeController;
    use App\Http\Controllers\Business_documentController;

    use App\Http\Controllers\NotificationController;

    use App\Http\Controllers\Social_media_platformController;
    use App\Http\Controllers\Page_placeholderController;
    use App\Http\Controllers\Posting_calendar_typeController;
    use App\Http\Controllers\Posting_calendarController;


    use App\Http\Controllers\CronController;
    use App\Http\Controllers\Cron_hostingController;

    use App\Http\Controllers\RndController;
    use App\Http\Controllers\Rnd_keywordController;
    use App\Http\Controllers\ActivityController;
    use App\Http\Controllers\TrainingController;

    use App\Http\Controllers\User_training_rndController;

    use App\Http\Controllers\DatabasebackupController;


    Route::get('/cron/hosting', [Cron_hostingController::class, 'index']);
    Route::get('/cron', [CronController::class, 'index']);


    Route::get('/login', function () {
        return redirect()->route('user.login');
    })->name('login');

    Route::get('/', [HomeController::class, 'index'])->name('index');
    Route::get('/client/detail/{id}', [HomeController::class, 'client_details'])->name('client_details');
    Route::get('/client/detail/password/{id}', [HomeController::class, 'client_project_password'])->name('client_project_password');
    Route::post('/client/detail/password', [HomeController::class, 'client_project_password_save'])->name('client_project_password.save');
    Route::get('/client/project/detail', [HomeController::class, 'client_project_details'])->name('client_project_details');

    Route::post('/reach_us', [HomeController::class, 'reach_us'])->name('user.reach_us');

    Route::get('/user', [AuthController::class, 'index'])->name('user.login');
    Route::post('dologin', [AuthController::class, 'dologin'])->name('user.dologin');

    Route::get('/user-test', [AuthController::class, 'indexTest'])->name('user.login_test');
    Route::post('dologin-test', [AuthController::class, 'dologinTest'])->name('user.dologin_test');

    Route::get('/user/forgot-password', [ForgotPasswordController::class, 'user'])->name('user.forgot_password');
    Route::post('/user/doforgot-password', [ForgotPasswordController::class, 'updateUser'])->name('user.doforgot_password');
    Route::get('/user/reset-password', [ResetPasswordController::class, 'user'])->name('user.reset_password');
    Route::post('/user/doreset-password', [ResetPasswordController::class, 'updateUser'])->name('user.doreset_password');
    Route::get('/user/set-password', [SetPasswordController::class, 'user'])->name('user.set_password');
    Route::post('/user/doset-password', [SetPasswordController::class, 'updateUser'])->name('user.doset_password');

    Route::get('/company', [AuthController::class, 'company'])->name('company.login');
    Route::post('company/dologin', [AuthController::class, 'company_dologin'])->name('company.dologin');
    Route::get('/company/forgot-password', [ForgotPasswordController::class, 'company'])->name('company.forgot_password');
    Route::post('/company/doforgot-password', [ForgotPasswordController::class, 'updateCompany'])->name('company.doforgot_password');
    Route::get('/company/reset-password', [ResetPasswordController::class, 'company'])->name('company.reset_password');
    Route::post('/company/doreset-password', [ResetPasswordController::class, 'updateCompany'])->name('company.doreset_password');
    Route::get('/company/set-password', [SetPasswordController::class, 'company'])->name('company.set_password');
    Route::post('/company/doset-password', [SetPasswordController::class, 'updateCompany'])->name('company.doset_password');

    Route::get('/super_admin', [AuthController::class, 'super_admin'])->name('super_admin.login');
    Route::post('super_admin/dologin', [AuthController::class, 'super_admin_dologin'])->name('super_admin.dologin');
    Route::get('/super_admin/forgot-password', [ForgotPasswordController::class, 'superAdmin'])->name('super_admin.forgot_password');
    Route::post('/super_admin/doforgot-password', [ForgotPasswordController::class, 'updateSuperAdmin'])->name('super_admin.doforgot_password');
    Route::get('/super_admin/reset-password', [ResetPasswordController::class, 'superAdmin'])->name('super_admin.reset_password');
    Route::post('/super_admin/doreset-password', [ResetPasswordController::class, 'updateSuperAdmin'])->name('super_admin.doreset_password');
        
    Route::get('/profile/logout', [AuthController::class, 'logout'])->name('logout');
        
    Route::get('/common/state', [CommonController::class, 'state'])->name('common.state');
    Route::get('/common/user', [CommonController::class, 'user'])->name('common.user');
    Route::get('/common/city', [CommonController::class, 'city'])->name('common.city');
    Route::get('/common/user_type', [CommonController::class, 'user_type'])->name('common.user_type');
    Route::get('/common/goal_list', [CommonController::class, 'goal_list'])->name('common.goal_list');
    Route::get('/common/sub_goal_list', [CommonController::class, 'sub_goal_list'])->name('common.sub_goal_list');
    Route::get('/common/version-list', [CommonController::class, 'version_list'])->name('common.version_list');
    Route::get('/common/modules-list', [CommonController::class, 'modules_list'])->name('common.modules_list');
    Route::get('/common/project/rnd-list', [CommonController::class, 'rnd_list'])->name('common.project.rnd_list');
    Route::get('/common/project/developent-list', [CommonController::class, 'developent_list'])->name('common.project.developent_list');
    Route::get('/common/project/issue-list', [CommonController::class, 'issue_list'])->name('common.project.issue_list');
    Route::get('/common/issue-version-list', [CommonController::class, 'issue_version_list'])->name('common.issue_version_list');
    Route::get('/common/project/change-request-list', [CommonController::class, 'change_request_list'])->name('common.project.change_request_list');
    Route::get('/common/test-case-list', [CommonController::class, 'test_case_list'])->name('common.test_case_list');
    Route::get('/common/test-case-version-list', [CommonController::class, 'test_case_version_list'])->name('common.test_case_version_list');
    Route::get('/common/user-role-type-list', [CommonController::class, 'user_role_type_list'])->name('common.user_role_type_list');
    Route::get('/common/user-role-detail-list', [CommonController::class, 'user_role_detail_list'])->name('common.user_role_detail_list');
    Route::get('/common/user_role_responsibilities_list', [CommonController::class, 'user_role_responsibilities_list'])->name('common.user_role_responsibilities_list');

    

    Route::group(['middleware' => 'verifyMembership'], function(){
        Route::get('/dashboard/user', [DashboardController::class, 'index'])->name('dashboard.user');
        Route::get('/dashboard/project', [DashboardController::class, 'project'])->name('dashboard.project');
        Route::get('/dashboard/project/accept', [DashboardController::class, 'project_accept'])->name('dashboard.project.accept');
        Route::get('/dashboard/add_faq', [DashboardController::class, 'add_faq'])->name('dashboard.add_faq');
        Route::get('/dashboard/super', [DashboardController::class, 'super'])->name('dashboard.super');
        Route::get('/dashboard/company', [DashboardController::class, 'company'])->name('dashboard.company');


        /* Start User Profile */
        Route::post('/user/add_location', [User_profileController::class, 'add_location'])->name('user.add_location');
        Route::post('/user/save_location', [User_profileController::class, 'save_location'])->name('user.save_location');

        Route::get('/user/official', [User_profileController::class, 'official'])->name('user.official');
        Route::post('/update-profile-official', [User_profileController::class, 'updateProfileOfficial'])->name('profile.update_official');

        Route::get('/user/terms_and_condition', [User_profileController::class, 'terms_and_condition'])->name('user.terms_and_condition');
        Route::get('/user/terms_and_condition/accept', [User_profileController::class, 'terms_and_condition_accept'])->name('user.terms_and_condition.accept');
        Route::get('/user/responsibilities', [User_profileController::class, 'responsibilities'])->name('user.responsibilities');
        Route::get('/user/role', [User_profileController::class, 'role'])->name('user.role');
        Route::get('/user/role/accept', [User_profileController::class, 'role_accept'])->name('user.role.accept');

        Route::get('/user/personal', [User_profileController::class, 'personal'])->name('user.personal');
        Route::post('/update-profile-personal', [User_profileController::class, 'updateProfilePersonal'])->name('profile.update_personal');

        Route::get('/user/verification', [User_profileController::class, 'verification'])->name('user.verification');
        Route::post('/update-profile-verification', [User_profileController::class, 'updateProfileVerification'])->name('profile.update_verification');

        Route::get('/user/bank', [User_profileController::class, 'bank'])->name('user.bank');
        Route::post('/update-profile-bank', [User_profileController::class, 'updateProfileBank'])->name('profile.update_bank');
        Route::get('/profile/change-status-bank', [User_profileController::class, 'changeStatusBank'])->name('profile.change_status_bank');

        Route::get('/user/asset', [User_profileController::class, 'asset'])->name('user.asset');
        Route::post('/update-profile-asset', [User_profileController::class, 'updateProfileAsset'])->name('profile.update_asset');
        Route::get('/profile/change-status-asset', [User_profileController::class, 'changeStatusAsset'])->name('profile.change_status_asset');

        Route::get('/user/technology', [User_profileController::class, 'technology'])->name('user.technology');
        Route::get('/profile/change-status-technology', [User_profileController::class, 'changeStatusTechnology'])->name('profile.change_status_technology');
        Route::post('/update-profile-technology', [User_profileController::class, 'updateProfileTechnology'])->name('profile.update_technology');

        Route::get('/user/location', [User_profileController::class, 'location'])->name('user.location');
        Route::post('/update-profile-location', [User_profileController::class, 'updateProfileLocation'])->name('profile.update_location');
        Route::get('/profile/change-status-location', [User_profileController::class, 'changeStatusLocation'])->name('profile.change_status_location');

        Route::get('/user/communication', [User_profileController::class, 'communication'])->name('user.communication');
        Route::get('/user/add-communication', [User_profileController::class, 'addCommunication'])->name('user.add_communication');

        /* End User Profile */

        /* Start Company Profile */
        Route::get('/company/official', [Company_profileController::class, 'official'])->name('company.official');
        Route::post('/update-company-icon', [Company_profileController::class, 'updateCompanyIcon'])->name('profile_company.update_company_icon');

        Route::post('/update-company-profile-oficial', [Company_profileController::class, 'updateCompanyProfileOfficial'])->name('profile_company.update_oficial');

        Route::get('/company/identification', [Company_profileController::class, 'identification'])->name('company.identification');
        Route::post('/update-company-profile-identification', [Company_profileController::class, 'updateCompanyProfileIdentification'])->name('profile_company.update_identification');

        Route::get('/company/verification', [Company_profileController::class, 'verification'])->name('company.verification');
        Route::post('/update-company-profile-verification', [Company_profileController::class, 'updateCompanyProfileVerification'])->name('profile_company.update_verification');

        Route::get('/company/branch', [Company_profileController::class, 'branch'])->name('company.branch');
        Route::get('/company/branch/add', [Company_profileController::class, 'branch_add'])->name('company.branch.add');
        Route::post('/company/branch/save', [Company_profileController::class, 'branch_save'])->name('company.branch.save');
        Route::get('/company/branch/edit', [Company_profileController::class, 'branch_edit'])->name('company.branch.edit');
        Route::post('/company/branch/update', [Company_profileController::class, 'branch_update'])->name('company.branch.update');
        Route::get('/company/branch/change-status', [Company_profileController::class, 'branch_status'])->name('company.branch.change_status');

        Route::get('/company/communication', [Company_profileController::class, 'communication'])->name('company.communication');
        Route::get('/company/add-communication', [Company_profileController::class, 'addCommunication'])->name('company.add_communication');

        /* End Company Profile */


        Route::get('/profile', [AdminController::class, 'index'])->name('profile');

        Route::post('/update-profile', [AdminController::class, 'updateProfile'])->name('update_profile');


        Route::get('/profile/change-password', [AdminController::class, 'changePassword'])->name('change_password');
        Route::post('/profile/update-password', [AdminController::class, 'updatePassword'])->name('updatePassword');

        Route::get('/setting', [AdminController::class, 'setting'])->name('setting');
        Route::get('/edit-setting', [AdminController::class, 'editSetting'])->name('editSetting');
        Route::post('/update-setting', [AdminController::class, 'updateSetting'])->name('updateSetting');

        Route::get('/estimation-type', [Estimation_typeController::class, 'list'])->name('estimation_type');
        Route::get('/estimation-type/add', [Estimation_typeController::class, 'add'])->name('estimation_type.add');
        Route::post('/estimation-type/save', [Estimation_typeController::class, 'save'])->name('estimation_type.save');
        Route::get('/estimation-type/edit', [Estimation_typeController::class, 'edit'])->name('estimation_type.edit');
        Route::post('/estimation-type/update', [Estimation_typeController::class, 'update'])->name('estimation_type.update');
        Route::get('/estimation-type/delete', [Estimation_typeController::class, 'delete'])->name('estimation_type.delete');
        Route::get('/estimation-type/change', [Estimation_typeController::class, 'change'])->name('estimation_type.change');

        Route::get('/estimation', [EstimationController::class, 'list'])->name('estimation');
        Route::get('/estimation/add', [EstimationController::class, 'add'])->name('estimation.add');
        Route::post('/estimation/save', [EstimationController::class, 'save'])->name('estimation.save');
        Route::get('/estimation/edit', [EstimationController::class, 'edit'])->name('estimation.edit');
        Route::post('/estimation/update', [EstimationController::class, 'update'])->name('estimation.update');
        Route::get('/estimation/delete', [EstimationController::class, 'delete'])->name('estimation.delete');
        Route::get('/estimation/change', [EstimationController::class, 'change'])->name('estimation.change');
        Route::get('/estimation/view', [EstimationController::class, 'view'])->name('estimation.view');
        Route::post('/estimation/module/save', [EstimationController::class, 'module_save'])->name('estimation.module.save');
        Route::post('/estimation/feature/save', [EstimationController::class, 'feature_save'])->name('estimation.feature.save');
        Route::get('/estimation/download', [EstimationController::class, 'download'])->name('estimation.download');

        Route::get('/employee/send-verify-email', [EmployeeController::class, 'send_verify_email'])->name('employee.send_verify_email');
        Route::get('/employee/verify-email', [EmployeeController::class, 'verify_email'])->name('employee.verify_email');

        Route::get('/branch', [BranchController::class, 'list'])->name('branch');
        Route::get('/branch/add', [BranchController::class, 'add'])->name('branch.add');
        Route::post('/branch/save', [BranchController::class, 'save'])->name('branch.save');
        Route::get('/branch/edit', [BranchController::class, 'edit'])->name('branch.edit');
        Route::post('/branch/update', [BranchController::class, 'update'])->name('branch.update');
        Route::get('/branch/delete', [BranchController::class, 'delete'])->name('branch.delete');
        Route::get('/branch/change', [BranchController::class, 'change'])->name('branch.change');
        Route::get('/branch/view', [BranchController::class, 'view'])->name('branch.view');

        Route::get('/business_document', [Business_documentController::class, 'list'])->name('business_document');
        Route::get('/business_document/add', [Business_documentController::class, 'add'])->name('business_document.add');
        Route::post('/business_document/save', [Business_documentController::class, 'save'])->name('business_document.save');
        Route::get('/business_document/edit', [Business_documentController::class, 'edit'])->name('business_document.edit');
        Route::post('/business_document/update', [Business_documentController::class, 'update'])->name('business_document.update');
        Route::get('/business_document/delete', [Business_documentController::class, 'delete'])->name('business_document.delete');
        Route::get('/business_document/change', [Business_documentController::class, 'change'])->name('business_document.change');
        Route::get('/business_document/view', [Business_documentController::class, 'view'])->name('business_document.view');
        
        Route::post('/api/goal/add', [ApiController::class, 'goal_add'])->name('api.goal.add');
        Route::post('/api/sub_goal/add', [ApiController::class, 'sub_goal_add'])->name('api.sub_goal.add');
        Route::post('/api/branch_role/add', [ApiController::class, 'branch_role_add'])->name('api.branch_role.add');
        Route::post('/api/work_sector/add', [ApiController::class, 'work_sector_add'])->name('api.work_sector.add');
        Route::post('/api/user_asset/add', [ApiController::class, 'user_asset_add'])->name('api.user_asset.add');
        Route::post('/api/technology/add', [ApiController::class, 'technology_add'])->name('api.technology.add');
        Route::post('/api/vendor_type/add', [ApiController::class, 'vendor_type_add'])->name('api.vendor_type.add');
        Route::post('/api/user_type/add', [ApiController::class, 'user_type_add'])->name('api.user_type.add');
        Route::post('/api/master_holiday/add', [ApiController::class, 'master_holiday_add'])->name('api.master_holiday.add');
        Route::post('/api/business_document_category/add', [ApiController::class, 'business_document_category_add'])->name('api.business_document_category.add');
        Route::post('/api/role_responsibility/add', [ApiController::class, 'role_responsibility_add'])->name('api.role_responsibility.add');
        Route::post('/api/deployment_target/add', [ApiController::class, 'deployment_target_add'])->name('api.deployment_target.add');
    });
    Route::group(['middleware' => 'adminAuth'], function(){
        Route::get('/database-backup', [DatabasebackupController::class, 'index'])->name('databasebackup');
        Route::get('/database-backup/now', [DatabasebackupController::class, 'now'])->name('databasebackup.now');
        Route::get('/database-backup/delete', [DatabasebackupController::class, 'delete'])->name('databasebackup.delete');
        Route::get('/database-backup/change', [DatabasebackupController::class, 'change'])->name('databasebackup.change');

        Route::get('/user-training', [User_training_rndController::class, 'user_training'])->name('user_training');
        Route::get('/user-training/view', [User_training_rndController::class, 'user_training_view'])->name('user_training.view');
        Route::get('/user-training/completed', [User_training_rndController::class, 'user_training_completed'])->name('user_training.completed');
        Route::post('/user-training/log_save', [User_training_rndController::class, 'user_training_log_save'])->name('user_training.log_save');

        Route::get('/user-rnd', [User_training_rndController::class, 'user_rnd'])->name('user_rnd');
        Route::get('/user-rnd/view', [User_training_rndController::class, 'user_rnd_view'])->name('user_rnd.view');
        Route::get('/user-rnd/completed', [User_training_rndController::class, 'user_rnd_completed'])->name('user_rnd.completed');
        Route::post('/user-rnd/log_save', [User_training_rndController::class, 'user_rnd_log_save'])->name('user_rnd.log_save');

        Route::get('/user-activity', [User_training_rndController::class, 'user_activity'])->name('user_activity');
        Route::get('/user-activity/completed', [User_training_rndController::class, 'user_activity_completed'])->name('user_activity.completed');

        Route::get('/user/notification', [User_notificationController::class, 'list'])->name('user.notification');

        Route::get('/company/notification', [User_notificationController::class, 'list'])->name('company.notification');

        Route::get('/notification', [NotificationController::class, 'list'])->name('notification');
        Route::get('/notification/add', [NotificationController::class, 'add'])->name('notification.add');
        Route::post('/notification/save', [NotificationController::class, 'save'])->name('notification.save');
        Route::get('/notification/edit', [NotificationController::class, 'edit'])->name('notification.edit');
        Route::post('/notification/update', [NotificationController::class, 'update'])->name('notification.update');
        Route::get('/notification/delete', [NotificationController::class, 'delete'])->name('notification.delete');
        Route::get('/notification/change', [NotificationController::class, 'change'])->name('notification.change');

        Route::get('/delivery_department', [Delivery_departmentController::class, 'list'])->name('delivery_department');
        Route::get('/delivery_department/add', [Delivery_departmentController::class, 'add'])->name('delivery_department.add');
        Route::post('/delivery_department/save', [Delivery_departmentController::class, 'save'])->name('delivery_department.save');
        Route::get('/delivery_department/edit', [Delivery_departmentController::class, 'edit'])->name('delivery_department.edit');
        Route::post('/delivery_department/update', [Delivery_departmentController::class, 'update'])->name('delivery_department.update');
        Route::get('/delivery_department/delete', [Delivery_departmentController::class, 'delete'])->name('delivery_department.delete');
        Route::get('/delivery_department/change', [Delivery_departmentController::class, 'change'])->name('delivery_department.change');

        Route::get('/ideabox', [IdeaboxController::class, 'list'])->name('ideabox');
        Route::get('/ideabox/add', [IdeaboxController::class, 'add'])->name('ideabox.add');
        Route::post('/ideabox/save', [IdeaboxController::class, 'save'])->name('ideabox.save');
        Route::get('/ideabox/edit', [IdeaboxController::class, 'edit'])->name('ideabox.edit');
        Route::post('/ideabox/update', [IdeaboxController::class, 'update'])->name('ideabox.update');
        Route::get('/ideabox/delete', [IdeaboxController::class, 'delete'])->name('ideabox.delete');
        Route::get('/ideabox/change', [IdeaboxController::class, 'change'])->name('ideabox.change');
        Route::get('/ideabox/tag-save', [IdeaboxController::class, 'tag_save'])->name('ideabox.tag_save');

        Route::get('/terms_and_condition', [Terms_and_conditionController::class, 'list'])->name('terms_and_condition');
        Route::get('/terms_and_condition/add', [Terms_and_conditionController::class, 'add'])->name('terms_and_condition.add');
        Route::post('/terms_and_condition/save', [Terms_and_conditionController::class, 'save'])->name('terms_and_condition.save');
        Route::get('/terms_and_condition/edit', [Terms_and_conditionController::class, 'edit'])->name('terms_and_condition.edit');
        Route::post('/terms_and_condition/update', [Terms_and_conditionController::class, 'update'])->name('terms_and_condition.update');
        Route::get('/terms_and_condition/delete', [Terms_and_conditionController::class, 'delete'])->name('terms_and_condition.delete');
        Route::get('/terms_and_condition/change', [Terms_and_conditionController::class, 'change'])->name('terms_and_condition.change');
        Route::get('/terms_and_condition/view', [Terms_and_conditionController::class, 'view'])->name('terms_and_condition.view');

        Route::get('/bug', [BugController::class, 'list'])->name('bug');
        Route::get('/bug/add', [BugController::class, 'add'])->name('bug.add');
        Route::post('/bug/save', [BugController::class, 'save'])->name('bug.save');
        Route::get('/bug/edit', [BugController::class, 'edit'])->name('bug.edit');
        Route::post('/bug/update', [BugController::class, 'update'])->name('bug.update');
        Route::get('/bug/delete', [BugController::class, 'delete'])->name('bug.delete');
        Route::get('/bug/change', [BugController::class, 'change'])->name('bug.change');

        Route::get('/suggestion', [SuggestionController::class, 'list'])->name('suggestion');
        Route::get('/suggestion/add', [SuggestionController::class, 'add'])->name('suggestion.add');
        Route::post('/suggestion/save', [SuggestionController::class, 'save'])->name('suggestion.save');
        Route::get('/suggestion/edit', [SuggestionController::class, 'edit'])->name('suggestion.edit');
        Route::post('/suggestion/update', [SuggestionController::class, 'update'])->name('suggestion.update');
        Route::get('/suggestion/delete', [SuggestionController::class, 'delete'])->name('suggestion.delete');
        Route::get('/suggestion/change', [SuggestionController::class, 'change'])->name('suggestion.change');

        Route::get('/social-media-platform', [Social_media_platformController::class, 'list'])->name('social_media_platform');
        Route::get('/social-media-platform/add', [Social_media_platformController::class, 'add'])->name('social_media_platform.add');
        Route::post('/social-media-platform/save', [Social_media_platformController::class, 'save'])->name('social_media_platform.save');
        Route::get('/social-media-platform/edit', [Social_media_platformController::class, 'edit'])->name('social_media_platform.edit');
        Route::post('/social-media-platform/update', [Social_media_platformController::class, 'update'])->name('social_media_platform.update');
        Route::get('/social-media-platform/delete', [Social_media_platformController::class, 'delete'])->name('social_media_platform.delete');
        Route::get('/social-media-platform/change', [Social_media_platformController::class, 'change'])->name('social_media_platform.change');

        Route::get('/posting_calendar_types', [Posting_calendar_typeController::class, 'list'])->name('posting_calendar_types');
        Route::get('/posting_calendar_types/add', [Posting_calendar_typeController::class, 'add'])->name('posting_calendar_types.add');
        Route::post('/posting_calendar_types/save', [Posting_calendar_typeController::class, 'save'])->name('posting_calendar_types.save');
        Route::get('/posting_calendar_types/edit', [Posting_calendar_typeController::class, 'edit'])->name('posting_calendar_types.edit');
        Route::post('/posting_calendar_types/update', [Posting_calendar_typeController::class, 'update'])->name('posting_calendar_types.update');
        Route::get('/posting_calendar_types/delete', [Posting_calendar_typeController::class, 'delete'])->name('posting_calendar_types.delete');
        Route::get('/posting_calendar_types/change', [Posting_calendar_typeController::class, 'change'])->name('posting_calendar_types.change');

        Route::get('/posting_calendars', [Posting_calendarController::class, 'list'])->name('posting_calendars');
        Route::get('/posting_calendars/add', [Posting_calendarController::class, 'add'])->name('posting_calendars.add');
        Route::post('/posting_calendars/save', [Posting_calendarController::class, 'save'])->name('posting_calendars.save');
        Route::get('/posting_calendars/edit', [Posting_calendarController::class, 'edit'])->name('posting_calendars.edit');
        Route::post('/posting_calendars/update', [Posting_calendarController::class, 'update'])->name('posting_calendars.update');
        Route::get('/posting_calendars/delete', [Posting_calendarController::class, 'delete'])->name('posting_calendars.delete');
        Route::get('/posting_calendars/change', [Posting_calendarController::class, 'change'])->name('posting_calendars.change');

        Route::get('/service/dashboard', [ServiceController::class, 'dashboard'])->name('service.dashboard');
        Route::get('/service', [ServiceController::class, 'list'])->name('service');
        Route::get('/service/add', [ServiceController::class, 'add'])->name('service.add');
        Route::post('/service/save', [ServiceController::class, 'save'])->name('service.save');
        Route::get('/service/edit', [ServiceController::class, 'edit'])->name('service.edit');
        Route::post('/service/update', [ServiceController::class, 'update'])->name('service.update');
        Route::get('/service/delete', [ServiceController::class, 'delete'])->name('service.delete');
        Route::get('/service/change', [ServiceController::class, 'change'])->name('service.change');

        Route::get('/rnd', [RndController::class, 'list'])->name('rnd');
        Route::get('/rnd/add', [RndController::class, 'add'])->name('rnd.add');
        Route::post('/rnd/save', [RndController::class, 'save'])->name('rnd.save');
        Route::get('/rnd/edit', [RndController::class, 'edit'])->name('rnd.edit');
        Route::post('/rnd/update', [RndController::class, 'update'])->name('rnd.update');
        Route::get('/rnd/delete', [RndController::class, 'delete'])->name('rnd.delete');
        Route::get('/rnd/change', [RndController::class, 'change'])->name('rnd.change');
        Route::get('/rnd/view', [RndController::class, 'view'])->name('rnd.view');
        Route::get('/rnd/completed', [RndController::class, 'completed'])->name('rnd.completed');
        Route::post('/rnd/log/save', [RndController::class, 'log_save'])->name('rnd.log.save');
        Route::get('/rnd/assign_user', [RndController::class, 'assign_user'])->name('rnd.assign_user');

        Route::get('/rnd_keyword', [Rnd_keywordController::class, 'list'])->name('rnd_keyword');
        Route::get('/rnd_keyword/add', [Rnd_keywordController::class, 'add'])->name('rnd_keyword.add');
        Route::post('/rnd_keyword/save', [Rnd_keywordController::class, 'save'])->name('rnd_keyword.save');
        Route::get('/rnd_keyword/edit', [Rnd_keywordController::class, 'edit'])->name('rnd_keyword.edit');
        Route::post('/rnd_keyword/update', [Rnd_keywordController::class, 'update'])->name('rnd_keyword.update');
        Route::get('/rnd_keyword/delete', [Rnd_keywordController::class, 'delete'])->name('rnd_keyword.delete');
        Route::get('/rnd_keyword/change', [Rnd_keywordController::class, 'change'])->name('rnd_keyword.change');

        Route::get('/training', [TrainingController::class, 'list'])->name('training');
        Route::get('/training/add', [TrainingController::class, 'add'])->name('training.add');
        Route::post('/training/save', [TrainingController::class, 'save'])->name('training.save');
        Route::get('/training/edit', [TrainingController::class, 'edit'])->name('training.edit');
        Route::post('/training/update', [TrainingController::class, 'update'])->name('training.update');
        Route::get('/training/delete', [TrainingController::class, 'delete'])->name('training.delete');
        Route::get('/training/change', [TrainingController::class, 'change'])->name('training.change');
        Route::get('/training/completed', [TrainingController::class, 'completed'])->name('training.completed');
        Route::get('/training/assign_user', [TrainingController::class, 'assign_user'])->name('training.assign_user');
        Route::get('/training/view', [TrainingController::class, 'view'])->name('training.view');
        Route::post('/training/log/save', [TrainingController::class, 'log_save'])->name('training.log.save');

        Route::get('/activity', [ActivityController::class, 'list'])->name('activity');
        Route::get('/activity/add', [ActivityController::class, 'add'])->name('activity.add');
        Route::post('/activity/save', [ActivityController::class, 'save'])->name('activity.save');
        Route::get('/activity/edit', [ActivityController::class, 'edit'])->name('activity.edit');
        Route::post('/activity/update', [ActivityController::class, 'update'])->name('activity.update');
        Route::get('/activity/delete', [ActivityController::class, 'delete'])->name('activity.delete');
        Route::get('/activity/change', [ActivityController::class, 'change'])->name('activity.change');
        Route::get('/activity/view', [ActivityController::class, 'view'])->name('activity.view');
        Route::get('/activity/completed', [ActivityController::class, 'completed'])->name('activity.completed');
        Route::get('/activity/assign_user', [ActivityController::class, 'assign_user'])->name('activity.assign_user');

        Route::get('/technology', [TechnologyController::class, 'list'])->name('technology');
        Route::get('/technology/add', [TechnologyController::class, 'add'])->name('technology.add');
        Route::post('/technology/save', [TechnologyController::class, 'save'])->name('technology.save');
        Route::get('/technology/edit', [TechnologyController::class, 'edit'])->name('technology.edit');
        Route::post('/technology/update', [TechnologyController::class, 'update'])->name('technology.update');
        Route::get('/technology/delete', [TechnologyController::class, 'delete'])->name('technology.delete');
        Route::get('/technology/change', [TechnologyController::class, 'change'])->name('technology.change');
        Route::post('/technology/import', [TechnologyController::class, 'import'])->name('technology.import');

        Route::get('/country', [CountryController::class, 'list'])->name('country');
        Route::get('/country/add', [CountryController::class, 'add'])->name('country.add');
        Route::post('/country/save', [CountryController::class, 'save'])->name('country.save');
        Route::get('/country/edit', [CountryController::class, 'edit'])->name('country.edit');
        Route::post('/country/update', [CountryController::class, 'update'])->name('country.update');
        Route::get('/country/delete', [CountryController::class, 'delete'])->name('country.delete');
        Route::get('/country/change', [CountryController::class, 'change'])->name('country.change');
        Route::get('/country/download_csv', [CountryController::class, 'download_csv'])->name('country.download_csv');

        Route::get('/state', [StateController::class, 'list'])->name('state');
        Route::get('/state/add', [StateController::class, 'add'])->name('state.add');
        Route::post('/state/save', [StateController::class, 'save'])->name('state.save');
        Route::get('/state/edit', [StateController::class, 'edit'])->name('state.edit');
        Route::post('/state/update', [StateController::class, 'update'])->name('state.update');
        Route::get('/state/delete', [StateController::class, 'delete'])->name('state.delete');
        Route::get('/state/change', [StateController::class, 'change'])->name('state.change');
        Route::post('/state/import', [StateController::class, 'import'])->name('state.import');

        Route::get('/city', [CityController::class, 'list'])->name('city');
        Route::get('/city/add', [CityController::class, 'add'])->name('city.add');
        Route::post('/city/save', [CityController::class, 'save'])->name('city.save');
        Route::get('/city/edit', [CityController::class, 'edit'])->name('city.edit');
        Route::post('/city/update', [CityController::class, 'update'])->name('city.update');
        Route::get('/city/delete', [CityController::class, 'delete'])->name('city.delete');
        Route::get('/city/change', [CityController::class, 'change'])->name('city.change');
        Route::post('/city/import', [CityController::class, 'import'])->name('city.import');

        Route::get('/master-holiday', [MasterHolidayController::class, 'list'])->name('master_holiday');
        Route::get('/master-holiday/add', [MasterHolidayController::class, 'add'])->name('master_holiday.add');
        Route::post('/master-holiday/save', [MasterHolidayController::class, 'save'])->name('master_holiday.save');
        Route::get('/master-holiday/edit', [MasterHolidayController::class, 'edit'])->name('master_holiday.edit');
        Route::post('/master-holiday/update', [MasterHolidayController::class, 'update'])->name('master_holiday.update');
        Route::get('/master-holiday/delete', [MasterHolidayController::class, 'delete'])->name('master_holiday.delete');
        Route::get('/master-holiday/change', [MasterHolidayController::class, 'change'])->name('master_holiday.change');
        Route::post('/master-holiday/import', [MasterHolidayController::class, 'import'])->name('master_holiday.import');

        Route::get('/bank', [BankController::class, 'list'])->name('bank');
        Route::get('/bank/add', [BankController::class, 'add'])->name('bank.add');
        Route::post('/bank/save', [BankController::class, 'save'])->name('bank.save');
        Route::get('/bank/edit', [BankController::class, 'edit'])->name('bank.edit');
        Route::post('/bank/update', [BankController::class, 'update'])->name('bank.update');
        Route::get('/bank/delete', [BankController::class, 'delete'])->name('bank.delete');
        Route::get('/bank/change', [BankController::class, 'change'])->name('bank.change');
        Route::post('/bank/import', [BankController::class, 'import'])->name('bank.import');

        Route::get('/holding_type', [Holding_typeController::class, 'list'])->name('holding_type');
        Route::get('/holding_type/add', [Holding_typeController::class, 'add'])->name('holding_type.add');
        Route::post('/holding_type/save', [Holding_typeController::class, 'save'])->name('holding_type.save');
        Route::get('/holding_type/edit', [Holding_typeController::class, 'edit'])->name('holding_type.edit');
        Route::post('/holding_type/update', [Holding_typeController::class, 'update'])->name('holding_type.update');
        Route::get('/holding_type/delete', [Holding_typeController::class, 'delete'])->name('holding_type.delete');
        Route::get('/holding_type/change', [Holding_typeController::class, 'change'])->name('holding_type.change');
        Route::post('/holding_type/import', [Holding_typeController::class, 'import'])->name('holding_type.import');

        Route::get('/account_type', [Account_typeController::class, 'list'])->name('account_type');
        Route::get('/account_type/add', [Account_typeController::class, 'add'])->name('account_type.add');
        Route::post('/account_type/save', [Account_typeController::class, 'save'])->name('account_type.save');
        Route::get('/account_type/edit', [Account_typeController::class, 'edit'])->name('account_type.edit');
        Route::post('/account_type/update', [Account_typeController::class, 'update'])->name('account_type.update');
        Route::get('/account_type/delete', [Account_typeController::class, 'delete'])->name('account_type.delete');
        Route::get('/account_type/change', [Account_typeController::class, 'change'])->name('account_type.change');
        Route::post('/account_type/import', [Account_typeController::class, 'import'])->name('account_type.import');

        Route::get('/hosting', [HostingController::class, 'list'])->name('hosting');
        Route::get('/hosting/add', [HostingController::class, 'add'])->name('hosting.add');
        Route::post('/hosting/save', [HostingController::class, 'save'])->name('hosting.save');
        Route::get('/hosting/edit', [HostingController::class, 'edit'])->name('hosting.edit');
        Route::post('/hosting/update', [HostingController::class, 'update'])->name('hosting.update');
        Route::get('/hosting/delete', [HostingController::class, 'delete'])->name('hosting.delete');
        Route::get('/hosting/change', [HostingController::class, 'change'])->name('hosting.change');

        Route::get('/visitor', [VisitorController::class, 'list'])->name('visitor');
        Route::get('/visitor/add', [VisitorController::class, 'add'])->name('visitor.add');
        Route::post('/visitor/save', [VisitorController::class, 'save'])->name('visitor.save');
        Route::get('/visitor/edit', [VisitorController::class, 'edit'])->name('visitor.edit');
        Route::post('/visitor/update', [VisitorController::class, 'update'])->name('visitor.update');
        Route::get('/visitor/delete', [VisitorController::class, 'delete'])->name('visitor.delete');
        Route::get('/visitor/change', [VisitorController::class, 'change'])->name('visitor.change');

        Route::get('/communication', [CommunicationController::class, 'list'])->name('communication');
        Route::get('/communication/add', [CommunicationController::class, 'add'])->name('communication.add');
        Route::post('/communication/save', [CommunicationController::class, 'save'])->name('communication.save');
        Route::get('/communication/edit', [CommunicationController::class, 'edit'])->name('communication.edit');
        Route::post('/communication/update', [CommunicationController::class, 'update'])->name('communication.update');
        Route::get('/communication/delete', [CommunicationController::class, 'delete'])->name('communication.delete');
        Route::get('/communication/change', [CommunicationController::class, 'change'])->name('communication.change');

        Route::get('/communication_type', [Communication_typeController::class, 'list'])->name('communication_type');
        Route::get('/communication_type/add', [Communication_typeController::class, 'add'])->name('communication_type.add');
        Route::post('/communication_type/save', [Communication_typeController::class, 'save'])->name('communication_type.save');
        Route::get('/communication_type/edit', [Communication_typeController::class, 'edit'])->name('communication_type.edit');
        Route::post('/communication_type/update', [Communication_typeController::class, 'update'])->name('communication_type.update');
        Route::get('/communication_type/delete', [Communication_typeController::class, 'delete'])->name('communication_type.delete');
        Route::get('/communication_type/change', [Communication_typeController::class, 'change'])->name('communication_type.change');

        Route::get('/time_sheet_type', [Time_sheet_typeController::class, 'list'])->name('time_sheet_type');
        Route::get('/time_sheet_type/add', [Time_sheet_typeController::class, 'add'])->name('time_sheet_type.add');
        Route::post('/time_sheet_type/save', [Time_sheet_typeController::class, 'save'])->name('time_sheet_type.save');
        Route::get('/time_sheet_type/edit', [Time_sheet_typeController::class, 'edit'])->name('time_sheet_type.edit');
        Route::post('/time_sheet_type/update', [Time_sheet_typeController::class, 'update'])->name('time_sheet_type.update');
        Route::get('/time_sheet_type/delete', [Time_sheet_typeController::class, 'delete'])->name('time_sheet_type.delete');
        Route::get('/time_sheet_type/change', [Time_sheet_typeController::class, 'change'])->name('time_sheet_type.change');
        
        Route::get('/user_time_sheet', [User_time_sheetController::class, 'list'])->name('user_time_sheet');
        Route::get('/user_time_sheet/add', [User_time_sheetController::class, 'add'])->name('user_time_sheet.add');
        Route::post('/user_time_sheet/save', [User_time_sheetController::class, 'save'])->name('user_time_sheet.save');
        Route::get('/user_time_sheet/edit', [User_time_sheetController::class, 'edit'])->name('user_time_sheet.edit');
        Route::post('/user_time_sheet/update', [User_time_sheetController::class,'update'])->name('user_time_sheet.update');
        Route::get('/user_time_sheet/delete', [User_time_sheetController::class, 'delete'])->name('user_time_sheet.delete');
        Route::get('/user_time_sheet/change', [User_time_sheetController::class, 'change'])->name('user_time_sheet.change');
        Route::get('/user_time_sheet/view', [User_time_sheetController::class, 'view'])->name('user_time_sheet.view');
        Route::get('/user_time_sheet/module', [User_time_sheetController::class, 'module'])->name('user_time_sheet.module');

        Route::get('/company_time_sheet', [Company_time_sheetController::class, 'list'])->name('company_time_sheet');
        Route::get('/company_time_sheet/add', [Company_time_sheetController::class, 'add'])->name('company_time_sheet.add');
        Route::post('/company_time_sheet/save', [Company_time_sheetController::class, 'save'])->name('company_time_sheet.save');
        Route::get('/company_time_sheet/edit', [Company_time_sheetController::class, 'edit'])->name('company_time_sheet.edit');
        Route::post('/company_time_sheet/update', [Company_time_sheetController::class,'update'])->name('company_time_sheet.update');
        Route::get('/company_time_sheet/delete', [Company_time_sheetController::class, 'delete'])->name('company_time_sheet.delete');
        Route::get('/company_time_sheet/change', [Company_time_sheetController::class, 'change'])->name('company_time_sheet.change');
        Route::get('/company_time_sheet/view', [Company_time_sheetController::class, 'view'])->name('company_time_sheet.view');
        Route::get('/company_time_sheet/is_approved', [Company_time_sheetController::class, 'is_approved'])->name('company_time_sheet.is_approved');
        Route::get('/company_time_sheet/bulk_approved', [Company_time_sheetController::class, 'bulk_approved'])->name('company_time_sheet.bulk_approved');
        
        Route::get('/financial_year', [Financial_yearController::class, 'list'])->name('financial_year');
        Route::get('/financial_year/add', [Financial_yearController::class, 'add'])->name('financial_year.add');
        Route::post('/financial_year/save', [Financial_yearController::class, 'save'])->name('financial_year.save');
        Route::get('/financial_year/edit', [Financial_yearController::class, 'edit'])->name('financial_year.edit');
        Route::post('/financial_year/update', [Financial_yearController::class, 'update'])->name('financial_year.update');
        Route::get('/financial_year/delete', [Financial_yearController::class, 'delete'])->name('financial_year.delete');
        Route::get('/financial_year/change', [Financial_yearController::class, 'change'])->name('financial_year.change');
        Route::get('/financial_year/download_csv', [Financial_yearController::class, 'download_csv'])->name('financial_year.download_csv');

        Route::get('/leave_setting', [Company_settingController::class, 'edit'])->name('leave_setting');
        Route::post('/leave_setting/update', [Company_settingController::class, 'update'])->name('leave_setting.update');
        
        Route::get('/goal', [GoalController::class, 'list'])->name('goal');
        Route::get('/goal/add', [GoalController::class, 'add'])->name('goal.add');
        Route::post('/goal/save', [GoalController::class, 'save'])->name('goal.save');
        Route::get('/goal/edit', [GoalController::class, 'edit'])->name('goal.edit');
        Route::post('/goal/update', [GoalController::class, 'update'])->name('goal.update');
        Route::get('/goal/delete', [GoalController::class, 'delete'])->name('goal.delete');
        Route::get('/goal/change', [GoalController::class, 'change'])->name('goal.change');
        Route::get('/goal/assign_user', [GoalController::class, 'assign_user'])->name('goal.assign_user');
        Route::get('/goal/change-status', [GoalController::class, 'change_status'])->name('goal.change_status');
        
        Route::get('/sub_goal', [Sub_goalController::class, 'list'])->name('sub_goal');
        Route::get('/sub_goal/add', [Sub_goalController::class, 'add'])->name('sub_goal.add');
        Route::post('/sub_goal/save', [Sub_goalController::class, 'save'])->name('sub_goal.save');
        Route::get('/sub_goal/edit', [Sub_goalController::class, 'edit'])->name('sub_goal.edit');
        Route::post('/sub_goal/update', [Sub_goalController::class, 'update'])->name('sub_goal.update');
        Route::get('/sub_goal/delete', [Sub_goalController::class, 'delete'])->name('sub_goal.delete');
        Route::get('/sub_goal/change', [Sub_goalController::class, 'change'])->name('sub_goal.change');
        Route::get('/sub_goal/assign_user', [Sub_goalController::class, 'assign_user'])->name('sub_goal.assign_user');
        Route::get('/sub_goal/change-status', [Sub_goalController::class, 'change_status'])->name('sub_goal.change_status');
        Route::get('sub_goal/bulk-complete', [Sub_goalController::class, 'bulkComplete'])->name('sub_goal.bulk_complete');

        Route::get('/task', [TaskController::class, 'list'])->name('task');
        Route::get('/task/add', [TaskController::class, 'add'])->name('task.add');
        Route::post('/task/save', [TaskController::class, 'save'])->name('task.save');
        Route::get('/task/edit', [TaskController::class, 'edit'])->name('task.edit');
        Route::post('/task/update', [TaskController::class, 'update'])->name('task.update');
        Route::get('/task/delete', [TaskController::class, 'delete'])->name('task.delete');
        Route::get('/task/change', [TaskController::class, 'change'])->name('task.change');
        Route::get('/task/assign_user', [TaskController::class, 'assign_user'])->name('task.assign_user');
        Route::get('/task/change-status', [TaskController::class, 'change_status'])->name('task.change_status');
        Route::get('task/bulk-complete', [TaskController::class, 'bulkComplete'])->name('task.bulk_complete');

        Route::get('/goal/dashboard', [Goal_dashbaordController::class, 'dashboard'])->name('goal.dashboard');
        Route::get('/goal/sub_goal', [Goal_dashbaordController::class, 'sub_goal'])->name('goal.sub_goal');
        Route::get('/goal/task', [Goal_dashbaordController::class, 'task'])->name('goal.task');
        Route::post('/goal/dashboard/goal-add', [Goal_dashbaordController::class, 'goal_add'])->name('goal.dashboard.goal_add');
        Route::post('/goal/dashboard/sub-goal-add', [Goal_dashbaordController::class, 'sub_goal_add'])->name('goal.dashboard.sub_goal_add');
        Route::post('/goal/dashboard/task-add', [Goal_dashbaordController::class, 'task_add'])->name('goal.dashboard.task_add');
        
        Route::get('/user_task', [User_taskController::class, 'list'])->name('user_task');
        Route::get('/user_task/add', [User_taskController::class, 'add'])->name('user_task.add');
        Route::post('/user_task/save', [User_taskController::class, 'save'])->name('user_task.save');
        Route::get('/user_task/edit', [User_taskController::class, 'edit'])->name('user_task.edit');
        Route::post('/user_task/update', [User_taskController::class, 'update'])->name('user_task.update');
        Route::get('/user_task/delete', [User_taskController::class, 'delete'])->name('user_task.delete');
        Route::get('/user_task/change', [User_taskController::class, 'change'])->name('user_task.change');
        
        Route::get('/asset-type', [User_asset_typeController::class, 'list'])->name('asset_type');
        Route::get('/asset-type/add', [User_asset_typeController::class, 'add'])->name('asset_type.add');
        Route::post('/asset-type/save', [User_asset_typeController::class, 'save'])->name('asset_type.save');
        Route::get('/asset-type/edit', [User_asset_typeController::class, 'edit'])->name('asset_type.edit');
        Route::post('/asset-type/update', [User_asset_typeController::class, 'update'])->name('asset_type.update');
        Route::get('/asset-type/delete', [User_asset_typeController::class, 'delete'])->name('asset_type.delete');
        Route::get('/asset-type/change', [User_asset_typeController::class, 'change'])->name('asset_type.change');
        Route::post('/asset-type/import', [User_asset_typeController::class, 'import'])->name('asset_type.import');
        
        Route::get('/asset', [User_assetController::class, 'list'])->name('asset');
        Route::get('/asset/add', [User_assetController::class, 'add'])->name('asset.add');
        Route::post('/asset/save', [User_assetController::class, 'save'])->name('asset.save');
        Route::get('/asset/edit', [User_assetController::class, 'edit'])->name('asset.edit');
        Route::post('/asset/update', [User_assetController::class, 'update'])->name('asset.update');
        Route::get('/asset/delete', [User_assetController::class, 'delete'])->name('asset.delete');
        Route::get('/asset/change', [User_assetController::class, 'change'])->name('asset.change');
        Route::get('/asset/maintenance', [User_assetController::class, 'maintenance'])->name('asset.maintenance');
        Route::post('/asset/maintenance/save', [User_assetController::class, 'maintenance_save'])->name('asset.maintenance.save');
        Route::get('/asset/history', [User_assetController::class, 'history'])->name('asset.history');
        Route::post('/asset/history/save', [User_assetController::class, 'history_save'])->name('asset.history.save');
        
        Route::get('/user_reach_us', [User_reach_usController::class, 'list'])->name('user_reach_us');
        Route::get('/user_reach_us/add', [User_reach_usController::class, 'add'])->name('user_reach_us.add');
        Route::post('/user_reach_us/save', [User_reach_usController::class, 'save'])->name('user_reach_us.save');
        Route::get('/user_reach_us/edit', [User_reach_usController::class, 'edit'])->name('user_reach_us.edit');
        Route::post('/user_reach_us/update', [User_reach_usController::class, 'update'])->name('user_reach_us.update');
        Route::get('/user_reach_us/delete', [User_reach_usController::class, 'delete'])->name('user_reach_us.delete');
        Route::get('/user_reach_us/change', [User_reach_usController::class, 'change'])->name('user_reach_us.change');
        
        Route::get('/company_role', [Company_roleController::class, 'list'])->name('company_role');
        Route::get('/company_role/add', [Company_roleController::class, 'add'])->name('company_role.add');
        Route::post('/company_role/save', [Company_roleController::class, 'save'])->name('company_role.save');
        Route::get('/company_role/edit', [Company_roleController::class, 'edit'])->name('company_role.edit');
        Route::post('/company_role/update', [Company_roleController::class, 'update'])->name('company_role.update');
        Route::get('/company_role/delete', [Company_roleController::class, 'delete'])->name('company_role.delete');
        Route::get('/company_role/change', [Company_roleController::class, 'change'])->name('company_role.change');
        Route::get('/company_role/download_csv', [Company_roleController::class, 'download_csv'])->name('company_role.download_csv');
        
        Route::get('/companies', [CompaniesController::class, 'list'])->name('companies');
        Route::get('/companies/pending', [CompaniesController::class, 'pending'])->name('companies.pending');
        Route::get('/companies/not_verified', [CompaniesController::class, 'not_verified'])->name('companies.not_verified');
        Route::get('/companies/add', [CompaniesController::class, 'add'])->name('companies.add');
        Route::post('/companies/save', [CompaniesController::class, 'save'])->name('companies.save');
        Route::get('/companies/edit', [CompaniesController::class, 'edit'])->name('companies.edit');
        Route::post('/companies/update', [CompaniesController::class, 'update'])->name('companies.update');
        Route::get('/companies/delete', [CompaniesController::class, 'delete'])->name('companies.delete');
        Route::get('/companies/change', [CompaniesController::class, 'change'])->name('companies.change');
        Route::get('/companies/notify', [CompaniesController::class, 'notify'])->name('companies.notify');
        Route::get('/companies/is_verified', [CompaniesController::class, 'is_verified'])->name('companies.is_verified');
        Route::get('/companies/view', [CompaniesController::class, 'view'])->name('companies.view');
        Route::get('/companies/sendMail', [CompaniesController::class, 'sendMail'])->name('companies.sendMail');
        Route::get('/companies/download_csv', [CompaniesController::class, 'download_csv'])->name('companies.download_csv');
        
        Route::get('/business-type', [Business_typeController::class, 'list'])->name('business_type');
        Route::get('/business-type/add', [Business_typeController::class, 'add'])->name('business_type.add');
        Route::post('/business-type/save', [Business_typeController::class, 'save'])->name('business_type.save');
        Route::get('/business-type/edit', [Business_typeController::class, 'edit'])->name('business_type.edit');
        Route::post('/business-type/update', [Business_typeController::class, 'update'])->name('business_type.update');
        Route::get('/business-type/delete', [Business_typeController::class, 'delete'])->name('business_type.delete');
        Route::get('/business-type/change', [Business_typeController::class, 'change'])->name('business_type.change');
        
        Route::get('/calendar', [CalendarController::class, 'list'])->name('calendar');

        Route::get('/user_expenses', [BirthdayController::class, 'user_expenses'])->name('user_expenses');
        Route::get('/user_expenses/change-status', [BirthdayController::class, 'user_expenses_change_status'])->name('user_expenses.change_status');
        Route::get('/user_expenses/is_approved', [BirthdayController::class, 'user_expenses_is_approved'])->name('user_expenses.is_approved');

        Route::get('/birthday', [BirthdayController::class, 'list'])->name('birthday');
        
        Route::get('/user-role', [User_roleController::class, 'list'])->name('user_role');
        Route::get('/user-role/add', [User_roleController::class, 'add'])->name('user_role.add');
        Route::post('/user-role/save', [User_roleController::class, 'save'])->name('user_role.save');
        Route::get('/user-role/edit', [User_roleController::class, 'edit'])->name('user_role.edit');
        Route::post('/user-role/update', [User_roleController::class, 'update'])->name('user_role.update');
        Route::get('/user-role/delete', [User_roleController::class, 'delete'])->name('user_role.delete');
        Route::get('/user-role/change', [User_roleController::class, 'change'])->name('user_role.change');
        Route::get('/user-role/details', [User_roleController::class, 'details'])->name('user_role.details');
        Route::get('/user-role/view', [User_roleController::class, 'view'])->name('user_role.view');

        Route::get('/role_category', [Role_categoryController::class, 'list'])->name('role_category');
        Route::get('/role_category/add', [Role_categoryController::class, 'add'])->name('role_category.add');
        Route::post('/role_category/save', [Role_categoryController::class, 'save'])->name('role_category.save');
        Route::get('/role_category/edit', [Role_categoryController::class, 'edit'])->name('role_category.edit');
        Route::post('/role_category/update', [Role_categoryController::class, 'update'])->name('role_category.update');
        Route::get('/role_category/delete', [Role_categoryController::class, 'delete'])->name('role_category.delete');
        Route::get('/role_category/change', [Role_categoryController::class, 'change'])->name('role_category.change');

        Route::get('/user-role-assignment', [User_role_assignmentController::class, 'list'])->name('user_role_assignment');
        Route::get('/user-role-assignment/add', [User_role_assignmentController::class, 'add'])->name('user_role_assignment.add');
        Route::post('/user-role-assignment/save', [User_role_assignmentController::class, 'save'])->name('user_role_assignment.save');
        Route::get('/user-role-assignment/edit', [User_role_assignmentController::class, 'edit'])->name('user_role_assignment.edit');
        Route::post('/user-role-assignment/update', [User_role_assignmentController::class, 'update'])->name('user_role_assignment.update');
        Route::get('/user-role-assignment/delete', [User_role_assignmentController::class, 'delete'])->name('user_role_assignment.delete');
        Route::get('/user-role-assignment/change', [User_role_assignmentController::class, 'change'])->name('user_role_assignment.change');

        Route::get('/role_responsibility', [Role_responsibilityController::class, 'list'])->name('role_responsibility');
        Route::get('/role_responsibility/add', [Role_responsibilityController::class, 'add'])->name('role_responsibility.add');
        Route::post('/role_responsibility/save', [Role_responsibilityController::class, 'save'])->name('role_responsibility.save');
        Route::get('/role_responsibility/edit', [Role_responsibilityController::class, 'edit'])->name('role_responsibility.edit');
        Route::post('/role_responsibility/update', [Role_responsibilityController::class, 'update'])->name('role_responsibility.update');
        Route::get('/role_responsibility/delete', [Role_responsibilityController::class, 'delete'])->name('role_responsibility.delete');
        Route::get('/role_responsibility/change', [Role_responsibilityController::class, 'change'])->name('role_responsibility.change');
        
        Route::get('/user_access', [User_accessController::class, 'list'])->name('user_access');
        Route::get('/user_access/add', [User_accessController::class, 'add'])->name('user_access.add');
        Route::post('/user_access/save', [User_accessController::class, 'save'])->name('user_access.save');
        Route::get('/user_access/edit', [User_accessController::class, 'edit'])->name('user_access.edit');
        Route::post('/user_access/update', [User_accessController::class, 'update'])->name('user_access.update');
        Route::get('/user_access/delete', [User_accessController::class, 'delete'])->name('user_access.delete');
        Route::get('/user_access/change', [User_accessController::class, 'change'])->name('user_access.change');
        
        
        Route::get('/user_expense', [User_expenseController::class, 'list'])->name('user_expense');
        Route::get('/user_expense/add', [User_expenseController::class, 'add'])->name('user_expense.add');
        Route::post('/user_expense/save', [User_expenseController::class, 'save'])->name('user_expense.save');
        Route::get('/user_expense/edit', [User_expenseController::class, 'edit'])->name('user_expense.edit');
        Route::post('/user_expense/update', [User_expenseController::class, 'update'])->name('user_expense.update');
        Route::get('/user_expense/delete', [User_expenseController::class, 'delete'])->name('user_expense.delete');
        Route::get('/user_expense/change', [User_expenseController::class, 'change'])->name('user_expense.change');
        
        Route::get('/client', [ClientController::class, 'list'])->name('client');
        Route::get('/client/add', [ClientController::class, 'add'])->name('client.add');
        Route::post('/client/save', [ClientController::class, 'save'])->name('client.save');
        Route::get('/client/edit', [ClientController::class, 'edit'])->name('client.edit');
        Route::post('/client/update', [ClientController::class, 'update'])->name('client.update');
        Route::get('/client/delete', [ClientController::class, 'delete'])->name('client.delete');
        Route::get('/client/change', [ClientController::class, 'change'])->name('client.change');
        Route::get('/client/change_password', [ClientController::class, 'change_password'])->name('client.change_password');
        Route::get('/client/download', [ClientController::class, 'download'])->name('client.download');
        
        Route::get('/client-time-sheet/download', [Client_time_sheetController::class, 'download'])->name('client_time_sheet.download');
        Route::get('/client-time-sheet/download-post', [Client_time_sheetController::class, 'download_post'])->name('client_time_sheet.download_post');

        Route::get('/client-time-sheet/upload', [Client_time_sheetController::class, 'upload'])->name('client_time_sheet.upload');
        Route::post('/client-time-sheet/upload-post', [Client_time_sheetController::class, 'upload_post'])->name('client_time_sheet.upload_post');

        Route::get('/client-time-sheet', [Client_time_sheetController::class, 'list'])->name('client_time_sheet');
        
        Route::get('/branch-role', [Branch_rolesController::class, 'list'])->name('branch_role');
        Route::get('/branch-role/add', [Branch_rolesController::class, 'add'])->name('branch_role.add');
        Route::post('/branch-role/save', [Branch_rolesController::class, 'save'])->name('branch_role.save');
        Route::get('/branch-role/edit', [Branch_rolesController::class, 'edit'])->name('branch_role.edit');
        Route::post('/branch-role/update', [Branch_rolesController::class, 'update'])->name('branch_role.update');
        Route::get('/branch-role/delete', [Branch_rolesController::class, 'delete'])->name('branch_role.delete');
        Route::get('/branch-role/change', [Branch_rolesController::class, 'change'])->name('branch_role.change');
        Route::post('/branch-role/import', [Branch_rolesController::class, 'import'])->name('branch_role.import');
        
        Route::get('/employee', [EmployeeController::class, 'list'])->name('employee');
        Route::get('/employee/old', [EmployeeController::class, 'old'])->name('employee.old');
        Route::get('/employee/pending', [EmployeeController::class, 'pending'])->name('employee.pending');
        Route::get('/employee/not_verified', [EmployeeController::class, 'not_verified'])->name('employee.not_verified');
        Route::get('/employee/technology', [EmployeeController::class, 'technology'])->name('employee.technology');
        Route::get('/employee/view', [EmployeeController::class, 'view'])->name('employee.view');
        Route::get('/employee/add', [EmployeeController::class, 'add'])->name('employee.add');
        Route::post('/employee/save', [EmployeeController::class, 'save'])->name('employee.save');
        Route::get('/employee/edit', [EmployeeController::class, 'edit'])->name('employee.edit');
        Route::post('/employee/update', [EmployeeController::class, 'update'])->name('employee.update');
        Route::get('/employee/delete', [EmployeeController::class, 'delete'])->name('employee.delete');
        Route::get('/employee/change', [EmployeeController::class, 'change'])->name('employee.change');
        Route::get('/employee/notify', [EmployeeController::class, 'notify'])->name('employee.notify');
        Route::get('/employee/is_verified', [EmployeeController::class, 'is_verified'])->name('employee.is_verified');
        Route::get('/employee/check-email', [EmployeeController::class, 'check_email'])->name('employee.check_email');
        Route::get('/employee/check-emp-id', [EmployeeController::class, 'check_emp_id'])->name('employee.check_emp_id');
        Route::get('/employee/role-history', [EmployeeController::class, 'role_history'])->name('employee.role_history');
        Route::post('/employee/change-role', [EmployeeController::class, 'change_role'])->name('employee.change_role');

        Route::get('/employee/old_add', [EmployeeController::class, 'old_add'])->name('employee.old_add');
        Route::post('/employee/old_save', [EmployeeController::class, 'old_save'])->name('employee.old_save');
        Route::get('/employee/old_edit', [EmployeeController::class, 'old_edit'])->name('employee.old_edit');
        Route::post('/employee/old_update', [EmployeeController::class, 'old_update'])->name('employee.old_update');
        Route::get('/employee/old_personal', [EmployeeController::class, 'old_personal'])->name('employee.old_personal');
        Route::post('/employee/old_personal_save', [EmployeeController::class, 'old_personal_save'])->name('employee.old_personal_save');
        Route::get('/employee/old_verification', [EmployeeController::class, 'old_verification'])->name('employee.old_verification');
        Route::post('/employee/old_verification_save', [EmployeeController::class, 'old_verification_save'])->name('employee.old_verification_save');
        Route::get('/employee/old_bank', [EmployeeController::class, 'old_bank'])->name('employee.old_bank');
        Route::post('/employee/old_bank_save', [EmployeeController::class, 'old_bank_save'])->name('employee.old_bank_save');
        Route::get('/employee/old_asset', [EmployeeController::class, 'old_asset'])->name('employee.old_asset');
        Route::post('/employee/old_asset_save', [EmployeeController::class, 'old_asset_save'])->name('employee.old_asset_save');
        Route::get('/employee/old_technology', [EmployeeController::class, 'old_technology'])->name('employee.old_technology');
        Route::post('/employee/old_technology_save', [EmployeeController::class, 'old_technology_save'])->name('employee.old_technology_save');
        
        Route::get('/roles', [RolesController::class, 'list'])->name('roles');
        Route::get('/roles/add', [RolesController::class, 'add'])->name('roles.add');
        Route::post('/roles/save', [RolesController::class, 'save'])->name('roles.save');
        Route::get('/roles/edit', [RolesController::class, 'edit'])->name('roles.edit');
        Route::post('/roles/update', [RolesController::class, 'update'])->name('roles.update');
        Route::get('/roles/delete', [RolesController::class, 'delete'])->name('roles.delete');
        Route::get('/roles/change', [RolesController::class, 'change'])->name('roles.change');
        
        Route::get('/lead-type', [Lead_typeController::class, 'list'])->name('lead_type');
        Route::get('/lead-type/add', [Lead_typeController::class, 'add'])->name('lead_type.add');
        Route::post('/lead-type/save', [Lead_typeController::class, 'save'])->name('lead_type.save');
        Route::get('/lead-type/edit', [Lead_typeController::class, 'edit'])->name('lead_type.edit');
        Route::post('/lead-type/update', [Lead_typeController::class, 'update'])->name('lead_type.update');
        Route::get('/lead-type/delete', [Lead_typeController::class, 'delete'])->name('lead_type.delete');
        Route::get('/lead-type/change', [Lead_typeController::class, 'change'])->name('lead_type.change');

        Route::get('/leads', [LeadController::class, 'list'])->name('leads');
        Route::post('/leads/add-goal', [LeadController::class, 'add_goal'])->name('leads.add_goal');
        Route::post('/leads/add-lead', [LeadController::class, 'add_lead'])->name('leads.add_lead');
        Route::post('/leads/assign-to-lead-generator-processer', [LeadController::class, 'assign_to_lead_generator_processer'])->name('leads.assign_to_lead_generator_processer');
        Route::post('/leads/lead-follow-up', [LeadController::class, 'lead_follow_up'])->name('leads.lead_follow_up');
        Route::post('/leads/add-follow-up', [LeadController::class, 'add_follow_up'])->name('leads.add_follow_up');
        Route::post('/leads/get-state-list', [LeadController::class, 'get_state_list'])->name('leads.get_state_list');
        Route::post('/leads/save-lead-type', [LeadController::class, 'save_lead_type'])->name('leads.save_lead_type');
        Route::post('/leads/get-stats-list', [LeadController::class, 'get_stats_list'])->name('leads.get_stats_list');
        Route::post('/leads/get-lead-delete-stats-list', [LeadController::class, 'get_lead_delete_stats_list'])->name('leads.get_lead_delete_stats_list');
        Route::post('/leads/delete-goal', [LeadController::class, 'delete_goal'])->name('leads.delete_goal');
        Route::post('/leads/delete-lead', [LeadController::class, 'delete_lead'])->name('leads.delete_lead');
        Route::post('/leads/select-goal', [LeadController::class, 'select_goal'])->name('leads.select_goal');

        Route::get('/check_list', [Check_listController::class, 'list'])->name('check_list');
        Route::get('/check_list/add', [Check_listController::class, 'add'])->name('check_list.add');
        Route::post('/check_list/save', [Check_listController::class, 'save'])->name('check_list.save');
        Route::get('/check_list/edit', [Check_listController::class, 'edit'])->name('check_list.edit');
        Route::post('/check_list/update', [Check_listController::class, 'update'])->name('check_list.update');
        Route::get('/check_list/delete', [Check_listController::class, 'delete'])->name('check_list.delete');
        Route::get('/check_list/change', [Check_listController::class, 'change'])->name('check_list.change');

        Route::get('/product', [ProductController::class, 'list'])->name('product');
        Route::get('/product/add', [ProductController::class, 'add'])->name('product.add');
        Route::post('/product/save', [ProductController::class, 'save'])->name('product.save');
        Route::get('/product/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/product/update', [ProductController::class, 'update'])->name('product.update');
        Route::get('/product/delete', [ProductController::class, 'delete'])->name('product.delete');
        Route::get('/product/change', [ProductController::class, 'change'])->name('product.change');
        Route::get('/product/view', [ProductController::class, 'view'])->name('product.view');
        Route::get('/product/data_sync', [ProductController::class, 'data_sync'])->name('product.data_sync');

        Route::get('/project/dashboard', [ProjectController::class, 'dashboard'])->name('project.dashboard');

        Route::get('/project', [ProjectController::class, 'list'])->name('project');
        Route::get('/project-completed', [ProjectController::class, 'project_completed'])->name('project_completed');
        Route::get('/project/add', [ProjectController::class, 'add'])->name('project.add');
        Route::post('/project/save', [ProjectController::class, 'save'])->name('project.save');
        Route::get('/project/edit', [ProjectController::class, 'edit'])->name('project.edit');
        Route::post('/project/update', [ProjectController::class, 'update'])->name('project.update');
        Route::get('/project/delete', [ProjectController::class, 'delete'])->name('project.delete');
        Route::get('/project/change', [ProjectController::class, 'change'])->name('project.change');
        Route::get('/project/is_completed', [ProjectController::class, 'is_completed'])->name('project.is_completed');
        Route::get('/project/view', [ProjectController::class, 'view'])->name('project.view');
        Route::get('/project/assign_user', [ProjectController::class, 'assign_user'])->name('project.assign_user');
        Route::get('/project/change-version', [ProjectController::class, 'version'])->name('project.change_version');

        Route::get('/project/nda', [ProjectNdaController::class, 'list'])->name('project.nda');
        Route::post('/project/nda/save', [ProjectNdaController::class, 'save'])->name('project.nda.save');
        Route::get('/project/nda/change', [ProjectNdaController::class, 'change'])->name('project.nda.change');

        Route::get('/project/completed', [ProjectCompletedController::class, 'list'])->name('project.completed');
        Route::post('/project/completed/save', [ProjectCompletedController::class, 'save'])->name('project.completed.save');
        Route::get('/project/completed/change', [ProjectCompletedController::class, 'change'])->name('project.completed.change');
        Route::get('/project/completed/completed', [ProjectCompletedController::class, 'completed'])->name('project.completed.completed');

        Route::get('/project/user', [Project_user_typeController::class, 'list'])->name('project.user');
        Route::post('/project/user/save', [Project_user_typeController::class, 'save'])->name('project.user.save');
        Route::get('/project/user/change', [Project_user_typeController::class, 'change'])->name('project.user.change');

        Route::get('/project/version', [ProjectVersionController::class, 'list'])->name('project.version');
        Route::post('/project/version/save', [ProjectVersionController::class, 'save'])->name('project.version.save');
        Route::get('/project/version/change', [ProjectVersionController::class, 'change'])->name('project.version.change');

        Route::get('/project/scope', [ProjectScopeController::class, 'list'])->name('project.scope');
        Route::post('/project/scope/save', [ProjectScopeController::class, 'save'])->name('project.scope.save');
        Route::get('/project/scope/change', [ProjectScopeController::class, 'change'])->name('project.scope.change');

        Route::get('/project/test-case', [ProjectTestCaseController::class, 'list'])->name('project.test_case');
        Route::post('/project/test-case/save', [ProjectTestCaseController::class, 'save'])->name('project.test_case.save');
        Route::get('/project/test-case/change', [ProjectTestCaseController::class, 'change'])->name('project.test_case.change');
        Route::get('/project/test-case/delete', [ProjectTestCaseController::class, 'delete'])->name('project.test_case.delete');

        Route::get('/project/test-event', [ProjectTestEventController::class, 'list'])->name('project.test_event');
        Route::post('/project/test-event/save', [ProjectTestEventController::class, 'save'])->name('project.test_event.save');
        Route::get('/project/test-event/change', [ProjectTestEventController::class, 'change'])->name('project.test_event.change');

        Route::get('/project/change-request', [ProjectChangeRequestController::class, 'list'])->name('project.change_request');
        Route::post('/project/change-request/save', [ProjectChangeRequestController::class, 'save'])->name('project.change_request.save');
        Route::get('/project/change-request/change', [ProjectChangeRequestController::class, 'change'])->name('project.change_request.change');

        Route::get('/project/modules', [ProjectModuleController::class, 'list'])->name('project.modules');
        Route::post('/project/modules/save', [ProjectModuleController::class, 'save'])->name('project.modules.save');
        Route::get('/project/modules/change', [ProjectModuleController::class, 'change'])->name('project.modules.change');
        Route::get('/project/modules/assign_user', [ProjectModuleController::class, 'assign_user'])->name('project.modules.assign_user');

        Route::get('/project/roles', [ProjectRoleController::class, 'list'])->name('project.roles');
        Route::post('/project/roles/save', [ProjectRoleController::class, 'save'])->name('project.roles.save');
        Route::get('/project/roles/change', [ProjectRoleController::class, 'change'])->name('project.roles.change');

        Route::get('/project/third_party', [Project_third_partyController::class, 'list'])->name('project.third_party');
        Route::post('/project/third_party/save', [Project_third_partyController::class, 'save'])->name('project.third_party.save');
        Route::get('/project/third_party/change', [Project_third_partyController::class, 'change'])->name('project.third_party.change');

        Route::get('/project/rnd', [ProjectRndController::class, 'list'])->name('project.rnd');
        Route::post('/project/rnd/save', [ProjectRndController::class, 'save'])->name('project.rnd.save');
        Route::get('/project/rnd/change', [ProjectRndController::class, 'change'])->name('project.rnd.change');
        Route::post('/project/rnd/log', [ProjectRndController::class, 'log'])->name('project.rnd.log');
        Route::get('/project/rnd/log-list', [ProjectRndController::class, 'log_list'])->name('project.rnd.log_list');
        Route::get('/project/rnd/assign-user', [ProjectRndController::class, 'assign_user'])->name('project.rnd.assign_user');

        Route::get('/project/meeting', [Project_meetingController::class, 'list'])->name('project.meeting');
        Route::post('/project/meeting/save', [Project_meetingController::class, 'save'])->name('project.meeting.save');
        Route::get('/project/meeting/change', [Project_meetingController::class, 'change'])->name('project.meeting.change');
        Route::get('/project/meeting/assign_user', [Project_meetingController::class, 'assign_user'])->name('project.meeting.assign_user');

        Route::get('/project/dependencie', [Project_dependenciesController::class, 'list'])->name('project.dependencie');
        Route::post('/project/dependencie/save', [Project_dependenciesController::class, 'save'])->name('project.dependencie.save');
        Route::get('/project/dependencie/change', [Project_dependenciesController::class, 'change'])->name('project.dependencie.change');
        Route::post('/project/dependencie/completed', [Project_dependenciesController::class, 'completed'])->name('project.dependencie.completed');
        Route::get('/project/dependencie/uncompleted', [Project_dependenciesController::class, 'uncompleted'])->name('project.dependencie.uncompleted');

        Route::get('/project/task', [ProjectTaskController::class, 'list'])->name('project.task');
        Route::post('/project/task/save', [ProjectTaskController::class, 'save'])->name('project.task.save');
        Route::get('/project/task/change', [ProjectTaskController::class, 'change'])->name('project.task.change');
        Route::get('/project/task/delete', [ProjectTaskController::class, 'delete'])->name('project.task.delete');

        Route::get('/project/maintenance', [ProjectMaintenanceController::class, 'list'])->name('project.maintenance');
        Route::post('/project/maintenance/save', [ProjectMaintenanceController::class, 'save'])->name('project.maintenance.save');
        Route::post('/project/maintenance/add_hours', [ProjectMaintenanceController::class, 'add_hours'])->name('project.maintenance.add_hours');
        Route::get('/project/maintenance/change', [ProjectMaintenanceController::class, 'change'])->name('project.maintenance.change');
        Route::get('/project/maintenance/delete', [ProjectMaintenanceController::class, 'delete'])->name('project.maintenance.delete');
        Route::get('/project/maintenance/hours_list', [ProjectMaintenanceController::class, 'hours_list'])->name('project.maintenance.hours_list');

        Route::get('/project/assets', [ProjectAssetController::class, 'list'])->name('project.assets');
        Route::post('/project/assets/save', [ProjectAssetController::class, 'save'])->name('project.assets.save');
        Route::get('/project/assets/change', [ProjectAssetController::class, 'change'])->name('project.assets.change');

        Route::get('/project/updates', [ProjectUpdateController::class, 'list'])->name('project.updates');
        Route::post('/project/updates/save', [ProjectUpdateController::class, 'save'])->name('project.updates.save');
        Route::get('/project/updates/change', [ProjectUpdateController::class, 'change'])->name('project.updates.change');

        Route::get('/project/update', [ProjectUpdateController::class, 'update_list'])->name('project.update');
        Route::post('/project/update/save', [ProjectUpdateController::class, 'update_save'])->name('project.update.save');

        Route::get('/project/faq', [ProjectFaqController::class, 'list'])->name('project.faq');
        Route::post('/project/faq/save', [ProjectFaqController::class, 'save'])->name('project.faq.save');
        Route::get('/project/faq/change', [ProjectFaqController::class, 'change'])->name('project.faq.change');
        Route::post('/project/faq/save_answer', [ProjectFaqController::class, 'save_answer'])->name('project.faq.save_answer');

        Route::get('/project/notes', [ProjectNoteController::class, 'list'])->name('project.notes');
        Route::post('/project/notes/save', [ProjectNoteController::class, 'save'])->name('project.notes.save');
        Route::get('/project/notes/change', [ProjectNoteController::class, 'change'])->name('project.notes.change');
        Route::get('/project/notes/assign_user', [ProjectNoteController::class, 'assign_user'])->name('project.notes.assign_user');

        Route::get('/project/issues', [ProjectIssueController::class, 'list'])->name('project.issues');
        Route::post('/project/issues/save', [ProjectIssueController::class, 'save'])->name('project.issues.save');
        Route::post('/project/issues/assign', [ProjectIssueController::class, 'assign'])->name('project.issues.assign');
        Route::post('/project/issues/move', [ProjectIssueController::class, 'move'])->name('project.issues.move');
        Route::get('/project/issues/change', [ProjectIssueController::class, 'change'])->name('project.issues.change');
        Route::get('/project/issues/assign-list', [ProjectIssueController::class, 'assign_list'])->name('project.issues.assign_list');

        Route::get('/project/deployment', [ProjectDeploymentController::class, 'list'])->name('project.deployment');
        Route::post('/project/deployment/save', [ProjectDeploymentController::class, 'save'])->name('project.deployment.save');
        Route::get('/project/deployment/change', [ProjectDeploymentController::class, 'change'])->name('project.deployment.change');

        Route::get('/project/time', [ProjectTimeController::class, 'list'])->name('project.time');
        Route::post('/project/time/save', [ProjectTimeController::class, 'save'])->name('project.time.save');
        Route::get('/project/time/change', [ProjectTimeController::class, 'change'])->name('project.time.change');

        Route::get('/project/message', [ProjectMessageController::class, 'list'])->name('project.message');

        Route::get('/leave', [LeaveController::class, 'list'])->name('leave');
        Route::get('/leave/add', [LeaveController::class, 'add'])->name('leave.add');
        Route::post('/leave/save', [LeaveController::class, 'save'])->name('leave.save');
        Route::get('/leave/edit', [LeaveController::class, 'edit'])->name('leave.edit');
        Route::post('/leave/update', [LeaveController::class, 'update'])->name('leave.update');
        Route::get('/leave/delete', [LeaveController::class, 'delete'])->name('leave.delete');
        Route::get('/leave/list', [LeaveController::class, 'leave_list'])->name('leave.leave_list');
        Route::get('/leave/pending', [LeaveController::class, 'pending_list'])->name('leave.pending_list');

        Route::get('/issue', [IssueController::class, 'list'])->name('issue');
        Route::get('/issue/add', [IssueController::class, 'add'])->name('issue.add');
        Route::post('/issue/save', [IssueController::class, 'save'])->name('issue.save');
        Route::get('/issue/edit', [IssueController::class, 'edit'])->name('issue.edit');
        Route::post('/issue/update', [IssueController::class, 'update'])->name('issue.update');
        Route::get('/issue/delete', [IssueController::class, 'delete'])->name('issue.delete');
        Route::get('/issue/change', [IssueController::class, 'change'])->name('issue.change');
        
        Route::get('/work-sector', [Work_sectorController::class, 'list'])->name('work_sector');
        Route::get('/work-sector/add', [Work_sectorController::class, 'add'])->name('work_sector.add');
        Route::post('/work-sector/save', [Work_sectorController::class, 'save'])->name('work_sector.save');
        Route::get('/work-sector/edit', [Work_sectorController::class, 'edit'])->name('work_sector.edit');
        Route::post('/work-sector/update', [Work_sectorController::class, 'update'])->name('work_sector.update');
        Route::get('/work-sector/delete', [Work_sectorController::class, 'delete'])->name('work_sector.delete');
        Route::get('/work-sector/change', [Work_sectorController::class, 'change'])->name('work_sector.change');
        Route::post('/work-sector/import', [Work_sectorController::class, 'import'])->name('work_sector.import');
        
        Route::get('/vendors', [VendorsController::class, 'list'])->name('vendors');
        Route::get('/vendors/add', [VendorsController::class, 'add'])->name('vendors.add');
        Route::post('/vendors/save', [VendorsController::class, 'save'])->name('vendors.save');
        Route::get('/vendors/edit', [VendorsController::class, 'edit'])->name('vendors.edit');
        Route::post('/vendors/update', [VendorsController::class, 'update'])->name('vendors.update');
        Route::get('/vendors/delete', [VendorsController::class, 'delete'])->name('vendors.delete');
        Route::get('/vendors/change', [VendorsController::class, 'change'])->name('vendors.change');
        Route::get('/vendors/view', [VendorsController::class, 'view'])->name('vendors.view');
        
        Route::get('/vendor-type', [Vendor_typeController::class, 'list'])->name('vendor_type');
        Route::get('/vendor-type/add', [Vendor_typeController::class, 'add'])->name('vendor_type.add');
        Route::post('/vendor-type/save', [Vendor_typeController::class, 'save'])->name('vendor_type.save');
        Route::get('/vendor-type/edit', [Vendor_typeController::class, 'edit'])->name('vendor_type.edit');
        Route::post('/vendor-type/update', [Vendor_typeController::class, 'update'])->name('vendor_type.update');
        Route::get('/vendor-type/delete', [Vendor_typeController::class, 'delete'])->name('vendor_type.delete');
        Route::get('/vendor-type/change', [Vendor_typeController::class, 'change'])->name('vendor_type.change');
        
        Route::get('/hr-policy', [Hr_policyController::class, 'list'])->name('hr_policy');
        Route::get('/hr-policy/add', [Hr_policyController::class, 'add'])->name('hr_policy.add');
        Route::post('/hr-policy/save', [Hr_policyController::class, 'save'])->name('hr_policy.save');
        Route::get('/hr-policy/edit', [Hr_policyController::class, 'edit'])->name('hr_policy.edit');
        Route::post('/hr-policy/update', [Hr_policyController::class, 'update'])->name('hr_policy.update');
        Route::get('/hr-policy/delete', [Hr_policyController::class, 'delete'])->name('hr_policy.delete');
        Route::get('/hr-policy/change', [Hr_policyController::class, 'change'])->name('hr_policy.change');

        Route::get('/holiday', [HolidayController::class, 'list'])->name('holiday');
        Route::get('/holiday/add', [HolidayController::class, 'add'])->name('holiday.add');
        Route::post('/holiday/save', [HolidayController::class, 'save'])->name('holiday.save');
        Route::get('/holiday/edit', [HolidayController::class, 'edit'])->name('holiday.edit');
        Route::post('/holiday/update', [HolidayController::class, 'update'])->name('holiday.update');
        Route::get('/holiday/delete', [HolidayController::class, 'delete'])->name('holiday.delete');
        Route::get('/holiday/change', [HolidayController::class, 'change'])->name('holiday.change');

        Route::get('/deployment-target', [Deployment_targetController::class, 'list'])->name('deployment_target');
        Route::get('/deployment-target/add', [Deployment_targetController::class, 'add'])->name('deployment_target.add');
        Route::post('/deployment-target/save', [Deployment_targetController::class, 'save'])->name('deployment_target.save');
        Route::get('/deployment-target/edit', [Deployment_targetController::class, 'edit'])->name('deployment_target.edit');
        Route::post('/deployment-target/update', [Deployment_targetController::class, 'update'])->name('deployment_target.update');
        Route::get('/deployment-target/delete', [Deployment_targetController::class, 'delete'])->name('deployment_target.delete');
        Route::get('/deployment-target/change', [Deployment_targetController::class, 'change'])->name('deployment_target.change');
        Route::post('/deployment-target/import', [Deployment_targetController::class, 'import'])->name('deployment_target.import');

        Route::get('/notes', [NotesController::class, 'list'])->name('notes');
        Route::get('/notes/add', [NotesController::class, 'add'])->name('notes.add');
        Route::post('/notes/save', [NotesController::class, 'save'])->name('notes.save');
        Route::get('/notes/edit', [NotesController::class, 'edit'])->name('notes.edit');
        Route::post('/notes/update', [NotesController::class, 'update'])->name('notes.update');
        Route::get('/notes/delete', [NotesController::class, 'delete'])->name('notes.delete');
        Route::get('/notes/change', [NotesController::class, 'change'])->name('notes.change');

        Route::get('/modules', [ModulesController::class, 'list'])->name('modules');
        Route::get('/modules/add', [ModulesController::class, 'add'])->name('modules.add');
        Route::post('/modules/save', [ModulesController::class, 'save'])->name('modules.save');
        Route::get('/modules/edit', [ModulesController::class, 'edit'])->name('modules.edit');
        Route::post('/modules/update', [ModulesController::class, 'update'])->name('modules.update');
        Route::get('/modules/delete', [ModulesController::class, 'delete'])->name('modules.delete');
        Route::get('/modules/change', [ModulesController::class, 'change'])->name('modules.change');
        Route::post('/modules/import', [ModulesController::class, 'import'])->name('modules.import');

        Route::get('/email_content', [Email_contentController::class, 'list'])->name('email_content');
        Route::get('/email_content/add', [Email_contentController::class, 'add'])->name('email_content.add');
        Route::post('/email_content/save', [Email_contentController::class, 'save'])->name('email_content.save');
        Route::get('/email_content/edit', [Email_contentController::class, 'edit'])->name('email_content.edit');
        Route::post('/email_content/update', [Email_contentController::class, 'update'])->name('email_content.update');
        Route::get('/email_content/delete', [Email_contentController::class, 'delete'])->name('email_content.delete');
        Route::get('/email_content/change', [Email_contentController::class, 'change'])->name('email_content.change');

        Route::get('/email_footer', [Email_footerController::class, 'list'])->name('email_footer');
        Route::post('/email_footer/update', [Email_footerController::class, 'update'])->name('email_footer.update');

        Route::get('/page-placeholder', [Page_placeholderController::class, 'list'])->name('page_placeholder');
        Route::get('/page-placeholder/add', [Page_placeholderController::class, 'add'])->name('page_placeholder.add');
        Route::post('/page-placeholder/save', [Page_placeholderController::class, 'save'])->name('page_placeholder.save');
        Route::get('/page-placeholder/edit', [Page_placeholderController::class, 'edit'])->name('page_placeholder.edit');
        Route::post('/page-placeholder/update', [Page_placeholderController::class, 'update'])->name('page_placeholder.update');
        Route::get('/page-placeholder/delete', [Page_placeholderController::class, 'delete'])->name('page_placeholder.delete');
        Route::get('/page-placeholder/change', [Page_placeholderController::class, 'change'])->name('page_placeholder.change');


        Route::get('/report/month', [ReportsController::class, 'month'])->name('report.month');
        Route::get('/report/year', [ReportsController::class, 'year'])->name('report.year');
        Route::get('/report/project', [ReportsController::class, 'project'])->name('report.project');

        

    });

    Route::name('api.')
    ->prefix('api')
    ->group(function () {


        

    });

        
