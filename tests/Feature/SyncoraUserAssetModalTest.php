<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraUserAssetModalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('work_sector')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('same_as')->default(0);
            $table->integer('p_country')->nullable();
            $table->integer('p_state')->nullable();
            $table->integer('p_city')->nullable();
            $table->integer('c_country')->nullable();
            $table->integer('c_state')->nullable();
            $table->integer('c_city')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('work_sectors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('user_assets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('asset_type_id')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_asset_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->string('user_type')->nullable();
            $table->timestamps();
        });

        Schema::create('user_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('bank_name')->nullable();
            $table->integer('account_type')->nullable();
            $table->integer('account_holder_type')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('mmid')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_banks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_holding_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_account_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('name')->nullable();
            $table->integer('rate')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_locations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('location_name')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->tinyInteger('is_primary')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('sortname')->nullable();
            $table->string('phonecode')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('state_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('technology_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('text')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('training_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('training_id');
            $table->integer('user_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('training_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('training_id');
            $table->integer('user_id');
            $table->tinyInteger('is_completed')->default(0);
            $table->timestamps();
        });
    }

    public function test_user_asset_uses_app_modal_design_matching_project_modules(): void
    {
        DB::table('users')->insert([
            'id' => 10,
            'company_id' => 5,
            'role_id' => 1,
            'first_name' => 'Alex',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('user_asset_types')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Laptop',
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 10,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/user/asset');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringContainsString('app-modal-close', $html);
        $this->assertStringContainsString('id="modal-subtitle"', $html);
        $this->assertStringContainsString('form-input', $html);
        $this->assertStringContainsString('Save Asset', $html);
        $this->assertStringContainsString('Save Asset Type', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
    }

    public function test_user_bank_uses_app_modal_design_matching_project_modules(): void
    {
        DB::table('users')->insert([
            'id' => 11,
            'company_id' => 5,
            'role_id' => 1,
            'first_name' => 'Alex',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 11,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/user/bank');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringContainsString('id="modal-subtitle"', $html);
        $this->assertStringContainsString('Save Bank', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
    }

    public function test_user_technology_uses_app_modal_design_matching_project_modules(): void
    {
        DB::table('users')->insert([
            'id' => 12,
            'company_id' => 5,
            'role_id' => 1,
            'first_name' => 'Alex',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 12,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/user/technology');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringContainsString('id="modal-subtitle"', $html);
        $this->assertStringContainsString('Save Technology', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
    }

    public function test_user_location_uses_app_modal_design_matching_project_modules(): void
    {
        DB::table('users')->insert([
            'id' => 13,
            'company_id' => 5,
            'role_id' => 1,
            'first_name' => 'Alex',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 13,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
            'pmz_user_latitude' => '23.0225',
            'pmz_user_longitude' => '72.5714',
        ])->get('/user/location');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringContainsString('Save Location', $html);
        $this->assertStringContainsString('Add Location', $html);
        $this->assertStringContainsString('id="errorModalLabel"', $html);
        $this->assertStringContainsString('Action required before continuing', $html);
        $this->assertStringContainsString('Profile completed', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
        $this->assertStringNotContainsString('modal-header bg-danger', $html);
        $this->assertStringNotContainsString('modal-header bg-success', $html);
    }

    public function test_dashboard_user_add_location_modal_uses_app_modal_design(): void
    {
        $user = (object) [
            'id' => 14,
            'title' => 'Mr.',
            'first_name' => 'Alex',
            'middle_name' => '',
            'last_name' => 'Dev',
            'email' => 'alex@example.com',
            'p_address_1' => '',
            'p_address_2' => '',
            'p_country' => '',
            'p_state' => '',
            'p_city' => '',
            'p_zip_code' => '',
            'c_address_1' => '',
            'c_address_2' => '',
            'c_country' => '',
            'c_state' => '',
            'c_city' => '',
            'c_zip_code' => '',
            'profile_image' => '',
        ];

        $view = $this->withSession([
            'pmz_user_id' => 14,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
            'pmz_user_latitude' => '23.0225',
            'pmz_user_longitude' => '72.5714',
        ])->view('dashboard.user', [
            'project_list' => collect(),
            'pending_project_list' => collect(),
            'issue_list' => collect(),
            'user_activity' => collect(),
            'module_list' => [],
            'leave_list' => collect(),
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'holiday_list' => collect(),
            'total_holiday' => 0,
            'total_weekend' => 104,
            'days' => 365,
            'total_day' => 261,
            'total_leave_hour' => 0,
            'total_hour' => 0,
            'total_minute' => 0,
            'timesheet_detial' => collect(),
            'latitude' => '23.0225',
            'longitude' => '72.5714',
            'accuracy' => '10',
            'user_details' => $user,
            'labels' => collect(),
            'values' => collect(),
        ]);

        $view->assertSee('modal-content app-modal', false);
        $view->assertSee('app-modal-header', false);
        $view->assertSee('app-modal-body', false);
        $view->assertSee('app-modal-footer', false);
        $view->assertSee('Save your current coordinates as a location', false);
        $view->assertSee('Add Location', false);
    }

    public function test_user_training_view_add_log_modal_uses_app_modal_design(): void
    {
        DB::table('technologies')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Laravel',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('trainings')->insert([
            'id' => 4,
            'technology_id' => 1,
            'title' => 'Queue Mastery',
            'description' => '<p>Async workers</p>',
            'text' => 'https://example.com',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('training_users')->insert([
            'id' => 1,
            'training_id' => 4,
            'user_id' => 15,
            'is_completed' => 0,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 15,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/user-training/view?id=4');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringContainsString('Add Training Log', $html);
        $this->assertStringContainsString('Save Log', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
    }

    public function test_user_personal_country_state_city_modals_use_app_modal_design(): void
    {
        DB::table('countries')->insert([
            'id' => 1,
            'name' => 'India',
            'sortname' => 'IN',
            'phonecode' => '91',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('states')->insert([
            'id' => 10,
            'country_id' => 1,
            'name' => 'Gujarat',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('cities')->insert([
            'id' => 100,
            'state_id' => 10,
            'name' => 'Ahmedabad',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('users')->insert([
            'id' => 16,
            'company_id' => 5,
            'role_id' => 1,
            'first_name' => 'Alex',
            'p_country' => 1,
            'p_state' => 10,
            'p_city' => 100,
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 16,
            'pmz_user_type' => 'employee',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/user/personal');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('Choose a country from the list', $html);
        $this->assertStringContainsString('Choose a state from the list', $html);
        $this->assertStringContainsString('Choose a city from the list', $html);
        $this->assertStringContainsString('app-modal-search', $html);
        $this->assertStringContainsString('app-modal-list', $html);
        $this->assertStringContainsString('<label class="app-modal-item country-item">', $html);
        $this->assertStringContainsString('<label class="app-modal-item state-item">', $html);
        $this->assertStringContainsString('<label class="app-modal-item city-item">', $html);
        $this->assertStringContainsString('app-modal-flag', $html);
        $this->assertStringNotContainsString('modal-content modal-modal', $html);
    }
}
