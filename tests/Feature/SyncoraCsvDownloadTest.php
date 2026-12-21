<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraCsvDownloadTest extends TestCase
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

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('sortname')->nullable();
            $table->string('name');
            $table->integer('phonecode')->nullable();
            $table->string('currency_code')->nullable();
            $table->string('currency_name')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('person_title')->nullable();
            $table->string('person_first_name')->nullable();
            $table->string('person_middle_name')->nullable();
            $table->string('person_last_name')->nullable();
            $table->string('person_role')->nullable();
            $table->string('contact')->nullable();
            $table->date('valid_till')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->string('project_name')->nullable();
            $table->string('project_icon')->nullable();
            $table->string('project_type')->default('Project');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('project_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('version_name')->nullable();
            $table->timestamps();
        });

        Schema::create('user_time_sheets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->integer('project_version_id')->nullable();
            $table->date('sheet_date')->nullable();
            $table->integer('hours')->default(0);
            $table->integer('minutes')->default(0);
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_approved')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('estimations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('estimation_type')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('estimation_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('estimation_modules', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('estimation_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('estimation_features', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('estimation_id');
            $table->integer('estimation_module_id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('estimation_feature_hours', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('estimation_feature_id');
            $table->integer('estimation_type_id');
            $table->integer('hours')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('financial_years', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_default')->default(0);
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
            'pmz_user_company_id' => 1,
        ];
    }

    public function test_country_download_csv_streams_valid_csv()
    {
        DB::table('countries')->insert([
            'id' => 1,
            'sortname' => 'IN',
            'name' => 'India',
            'phonecode' => 91,
            'currency_code' => 'INR',
            'currency_name' => 'Indian Rupee',
            'currency_symbol' => '₹',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('country.download_csv'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('ID,Name,"Sort Name","Phone Code"', $content);
        $this->assertStringContainsString('India', $content);
    }

    public function test_companies_download_csv_streams_valid_csv()
    {
        DB::table('company_roles')->insert(['id' => 1, 'name' => 'Director', 'status' => 1]);
        DB::table('companies')->insert([
            'id' => 1,
            'name' => 'Syncora Tech',
            'email' => 'info@syncora.com',
            'person_title' => 'Mr',
            'person_first_name' => 'Aarav',
            'person_last_name' => 'Sharma',
            'person_role' => 1,
            'contact' => '9999999999',
            'valid_till' => '2027-12-31',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('companies.download_csv'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('"Company Name"', $content);
        $this->assertStringContainsString('Syncora Tech', $content);
        $this->assertStringContainsString('info@syncora.com', $content);
    }

    public function test_company_role_download_csv_streams_valid_csv()
    {
        DB::table('company_roles')->insert([
            'id' => 1,
            'name' => 'Managing Director',
            'description' => 'Executive lead',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('company_role.download_csv'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('ID,Name,"Company Name",Description,Status', $content);
        $this->assertStringContainsString('Managing Director', $content);
    }

    public function test_estimation_download_csv_streams_estimation_data()
    {
        DB::table('estimation_types')->insert([
            ['id' => 1, 'company_id' => 1, 'name' => 'Backend', 'status' => 1],
            ['id' => 2, 'company_id' => 1, 'name' => 'Frontend', 'status' => 1],
        ]);
        DB::table('estimations')->insert([
            'id' => 10,
            'company_id' => 1,
            'name' => 'Syncora Portal',
            'estimation_type' => '1,2',
            'status' => 1,
        ]);
        DB::table('estimation_modules')->insert([
            'id' => 20,
            'estimation_id' => 10,
            'name' => 'Auth Module',
            'description' => '<p>Login and RBAC</p>',
            'status' => 1,
        ]);
        DB::table('estimation_features')->insert([
            'id' => 30,
            'company_id' => 1,
            'estimation_id' => 10,
            'estimation_module_id' => 20,
            'name' => 'SSO Login',
            'status' => 1,
        ]);
        DB::table('estimation_feature_hours')->insert([
            ['estimation_feature_id' => 30, 'estimation_type_id' => 1, 'hours' => 8, 'status' => 1],
            ['estimation_feature_id' => 30, 'estimation_type_id' => 2, 'hours' => 5, 'status' => 1],
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('estimation.download', ['id' => 10]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('"Estimation Name",Module,"Module Description",Feature,"Backend (Hours)","Frontend (Hours)","Total Hours"', $content);
        $this->assertStringContainsString('"Syncora Portal","Auth Module","Login and RBAC","SSO Login",8,5,13', $content);
    }

    public function test_company_time_sheet_csv_download_includes_products_and_projects()
    {
        DB::table('users')->insert([
            'id' => 1,
            'company_id' => 1,
            'title' => 'Mr',
            'first_name' => 'Rohan',
            'last_name' => 'Verma',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);
        DB::table('products')->insert(['id' => 5, 'name' => 'Syncora SaaS']);
        DB::table('projects')->insert([
            'id' => 7,
            'company_id' => 1,
            'product_id' => 5,
            'project_type' => 'Product',
            'project_name' => null,
            'status' => 1,
        ]);
        DB::table('user_time_sheets')->insert([
            'id' => 1,
            'company_id' => 1,
            'user_id' => 1,
            'project_id' => 7,
            'sheet_date' => '2026-12-01',
            'hours' => 6,
            'minutes' => 30,
            'title' => 'API Integration',
            'description' => 'Integrated CSV export',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('company_time_sheet', ['search_type' => 2]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('Syncora SaaS', $content);
        $this->assertStringContainsString('API Integration', $content);
    }

    public function test_client_time_sheet_download_post_filters_and_streams_csv()
    {
        DB::table('users')->insert([
            'id' => 1,
            'company_id' => 1,
            'title' => 'Ms',
            'first_name' => 'Priya',
            'last_name' => 'Patel',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);
        DB::table('project_versions')->insert(['id' => 2, 'version_name' => 'v1.2']);
        DB::table('user_time_sheets')->insert([
            [
                'id' => 1,
                'company_id' => 1,
                'user_id' => 1,
                'project_id' => 9,
                'project_version_id' => 2,
                'sheet_date' => '2026-12-02',
                'hours' => 4,
                'minutes' => 0,
                'title' => 'In Range Work',
                'description' => 'Included entry',
                'status' => 1,
            ],
            [
                'id' => 2,
                'company_id' => 1,
                'user_id' => 1,
                'project_id' => 9,
                'project_version_id' => 2,
                'sheet_date' => '2026-10-01',
                'hours' => 3,
                'minutes' => 0,
                'title' => 'Old Work',
                'description' => 'Excluded entry',
                'status' => 1,
            ],
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('client_time_sheet.download_post', [
                'project_id' => '',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
            ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('In Range Work', $content);
        $this->assertStringNotContainsString('Old Work', $content);
    }

    public function test_all_sample_and_demo_csv_files_referenced_in_views_exist()
    {
        $expectedFiles = [
            'public/sample_csv/account_type.csv',
            'public/sample_csv/asset_type.csv',
            'public/sample_csv/bank.csv',
            'public/sample_csv/branch_role.csv',
            'public/sample_csv/city.csv',
            'public/sample_csv/deployment_target.csv',
            'public/sample_csv/holding_type.csv',
            'public/sample_csv/master_holiday.csv',
            'public/sample_csv/modules.csv',
            'public/sample_csv/state.csv',
            'public/sample_csv/technology.csv',
            'public/sample_csv/work_sector.csv',
            'public/assets/csv/lead.csv',
        ];

        foreach ($expectedFiles as $relativePath) {
            $fullPath = base_path($relativePath);
            $this->assertFileExists($fullPath, "Missing CSV file: {$relativePath}");
            $this->assertNotEmpty(trim(file_get_contents($fullPath)), "Empty CSV file: {$relativePath}");
        }
    }

    public function test_financial_year_download_csv_streams_valid_csv()
    {
        DB::table('financial_years')->insert([
            'id' => 1,
            'company_id' => 1,
            'title' => 'FY 2026-2027',
            'description' => 'Annual fiscal period',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_default' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession($this->adminSession())
            ->get(route('financial_year.download_csv'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString('ID,Title,"Start Date","End Date",Description,"Is Default","Created Date",Status', $content);
        $this->assertStringContainsString('"FY 2026-2027",2026-04-01,2027-03-31,"Annual fiscal period",Yes', $content);
    }
}
