<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraExtraStatusFiltersTest extends TestCase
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

        Schema::create('user_asset_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('work_sectors', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->integer('name')->nullable();
            $table->integer('rate')->nullable();
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('emp_id')->nullable();
            $table->date('dob')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->string('user_type')->nullable();
            $table->tinyInteger('is_readed')->default(0);
            $table->timestamps();
        });

        Schema::create('user_expenses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('title');
            $table->string('price')->nullable();
            $table->date('date')->nullable();
            $table->tinyInteger('is_approved')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->string('project_name')->nullable();
            $table->string('project_type')->default('Project');
            $table->string('project_icon')->nullable();
            $table->date('start_date')->nullable();
            $table->integer('total_hours')->default(0);
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('is_completed_init')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('project_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('project_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('communication_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->integer('communication_type_id')->nullable();
            $table->date('date')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_time_sheets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->string('title');
            $table->date('sheet_date')->nullable();
            $table->string('hours')->default('1');
            $table->string('minutes')->default('0');
            $table->text('description')->nullable();
            $table->tinyInteger('is_approved')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    private function adminSession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_asset_type_work_sector_and_technology_filter_by_status()
    {
        DB::table('users')->insert([
            'id' => 10, 'company_id' => 5, 'title' => 'Other',
            'first_name' => 'Tech', 'last_name' => 'Lead', 'is_update' => 1,
            'is_verified' => 1, 'status' => 1,
        ]);

        DB::table('user_asset_types')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Asset Active', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'name' => 'Asset Inactive', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('work_sectors')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Sector Active', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'name' => 'Sector Inactive', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('technologies')->insert([
            ['id' => 1, 'company_id' => 5, 'user_id' => 10, 'name' => 'Tech Active', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'user_id' => 10, 'name' => 'Tech Inactive', 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        $assetRes = $this->withSession($session)->get(route('asset_type', ['status' => '0']));
        $assetRes->assertStatus(200);
        $assetRes->assertSee('Asset Inactive');
        $assetRes->assertDontSee('Asset Active');

        $sectorRes = $this->withSession($session)->get(route('work_sector', ['status' => '1']));
        $sectorRes->assertStatus(200);
        $sectorRes->assertSee('Sector Active');
        $sectorRes->assertDontSee('Sector Inactive');

        $techRes = $this->withSession($session)->get(route('technology', ['status' => '0']));
        $techRes->assertStatus(200);
        $techRes->assertSee('Tech Inactive');
        $techRes->assertDontSee('Tech Active');
    }

    public function test_expenses_projects_communication_timesheet_and_old_employees_have_status_filter()
    {
        DB::table('users')->insert([
            'id' => 11, 'company_id' => 5, 'title' => 'Other',
            'first_name' => 'Emp', 'last_name' => 'Old', 'is_update' => 1,
            'is_verified' => 1, 'status' => 2, 'created_at' => now(),
        ]);

        DB::table('user_expenses')->insert([
            ['id' => 1, 'company_id' => 5, 'user_id' => 11, 'title' => 'Expense Active', 'price' => '100', 'date' => '2026-06-01', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'user_id' => 11, 'title' => 'Expense Inactive', 'price' => '200', 'date' => '2026-06-02', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('projects')->insert([
            ['id' => 1, 'company_id' => 5, 'project_name' => 'Project Active', 'project_type' => 'Project', 'start_date' => '2026-05-01', 'is_completed' => 0, 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'project_name' => 'Project Inactive', 'project_type' => 'Project', 'start_date' => '2026-05-02', 'is_completed' => 0, 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('communication_types')->insert([
            'id' => 1, 'company_id' => 5, 'name' => 'Call', 'status' => 1,
        ]);

        DB::table('communications')->insert([
            ['id' => 1, 'company_id' => 5, 'project_id' => 1, 'communication_type_id' => 1, 'date' => '2026-06-01', 'description' => 'Active Note', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'project_id' => 2, 'communication_type_id' => 1, 'date' => '2026-06-02', 'description' => 'Inactive Note', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('user_time_sheets')->insert([
            ['id' => 1, 'company_id' => 5, 'user_id' => 11, 'project_id' => 1, 'title' => 'Sheet Active', 'sheet_date' => '2026-06-01', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'user_id' => 11, 'project_id' => 2, 'title' => 'Sheet Inactive', 'sheet_date' => '2026-06-02', 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        $expRes = $this->withSession($session)->get(route('user_expenses', ['status' => '0']));
        $expRes->assertStatus(200);
        $expRes->assertSee('<td>200</td>', false);
        $expRes->assertSee('<td>2026-06-02</td>', false);
        $expRes->assertDontSee('<td>100</td>', false);
        $expRes->assertDontSee('<td>2026-06-01</td>', false);

        $projRes = $this->withSession($session)->get(route('project', ['status' => '0']));
        $projRes->assertStatus(200);
        $projRes->assertSee('Project Inactive');
        $projRes->assertDontSee('Project Active');
        $projRes->assertSee('projectFilterForm', false);

        $compRes = $this->withSession($session)->get(route('project_completed', ['status' => '1']));
        $compRes->assertStatus(200);
        $compRes->assertSee('Project Active');
        $compRes->assertDontSee('Project Inactive');
        $compRes->assertSee('projectCompletedFilterForm', false);

        $commRes = $this->withSession($session)->get(route('communication', ['status' => '1']));
        $commRes->assertStatus(200);
        $commRes->assertSee('Project Active');
        $commRes->assertDontSee('Project Inactive');

        $tsRes = $this->withSession($session)->get(route('company_time_sheet', ['status' => '0']));
        $tsRes->assertStatus(200);
        $tsRes->assertSee('Sheet Inactive');
        $tsRes->assertDontSee('Sheet Active');
        $tsRes->assertSee('companyTimesheetFilterForm', false);

        $oldEmpRes = $this->withSession($session)->get(route('employee.old'));
        $oldEmpRes->assertStatus(200);
        $oldEmpRes->assertSee('All Status');
        $oldEmpRes->assertSee('filter_status_employeeFilterForm', false);
    }

    public function test_project_listing_filters_by_project_type_renders_create_date_export_and_assigned_users()
    {
        DB::table('users')->insert([
            'id' => 12, 'company_id' => 5, 'title' => 'Other',
            'first_name' => 'Alice', 'last_name' => 'Coder', 'is_update' => 1,
            'is_verified' => 1, 'status' => 1, 'created_at' => now(),
        ]);

        DB::table('products')->insert([
            'id' => 1, 'company_id' => 5, 'name' => 'Core ERP', 'status' => 1, 'created_at' => now(),
        ]);

        DB::table('projects')->insert([
            ['id' => 1, 'company_id' => 5, 'product_id' => null, 'project_name' => 'Custom Portal', 'project_type' => 'Project', 'start_date' => '2026-05-01', 'total_hours' => 40, 'is_completed' => 0, 'status' => 1, 'created_at' => '2026-06-15 10:00:00'],
            ['id' => 2, 'company_id' => 5, 'product_id' => 1, 'project_name' => null, 'project_type' => 'Product', 'start_date' => '2026-05-10', 'total_hours' => 80, 'is_completed' => 0, 'status' => 1, 'created_at' => '2026-06-20 10:00:00'],
        ]);

        DB::table('project_users')->insert([
            'project_id' => 1, 'user_id' => 12, 'status' => 1, 'created_at' => now(),
        ]);

        $session = $this->adminSession();

        $allRes = $this->withSession($session)->get(route('project'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Custom Portal');
        $allRes->assertSee('Core ERP');
        $allRes->assertSee('01st May, 2026');
        $allRes->assertSee('15th Jun, 2026');
        $allRes->assertSee('data-export="Alice Coder"', false);
        $allRes->assertSee('title="Alice Coder"', false);
        $allRes->assertSee('fa-download"></i> Export', false);
        $allRes->assertDontSee('>Submit</button>', false);
        $allRes->assertSee('<div class="table-wrap">', false);

        $styleCss = file_get_contents(public_path('admin/css/style-new.css'));
        $this->assertMatchesRegularExpression('/\.table-wrap\s*\{[^}]*overflow-x:\s*auto;/s', $styleCss);

        $filteredRes = $this->withSession($session)->get(route('project', ['search_project_type' => 'Product']));
        $filteredRes->assertStatus(200);
        $filteredRes->assertSee('Core ERP');
        $filteredRes->assertDontSee('Custom Portal');
        $filteredRes->assertSee('<span class="filter-text">Product</span>', false);
        $filteredRes->assertSee('20th Jun, 2026');
    }
}
