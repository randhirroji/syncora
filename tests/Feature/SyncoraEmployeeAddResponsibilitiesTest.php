<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraEmployeeAddResponsibilitiesTest extends TestCase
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

        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('work_sectors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('role_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('role_responsibilities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_role_type_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_role_user_role_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_role_id');
            $table->integer('user_role_type_id');
            $table->timestamps();
        });

        Schema::create('user_role_responsibilities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_role_id');
            $table->integer('user_role_detail_id');
            $table->timestamps();
        });

        Schema::create('role_metrics', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('role_responsibility_id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name');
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
            $table->integer('user_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->string('user_type')->nullable();
            $table->timestamps();
        });
    }

    private function companySession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_employee_add_page_renders_responsibilities_div_builder_without_broken_ternary(): void
    {
        DB::table('user_roles')->insert([
            'id' => 1,
            'name' => 'Developer Role',
            'description' => 'Builds features',
            'company_id' => 5,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession($this->companySession())->get('/employee/add');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="responsibilities_div"', $html);
        $this->assertStringContainsString("document.getElementById('responsibilities_div').innerHTML = role_modal_body;", $html);
        $this->assertStringContainsString('id="incorporation_date"', $html);
        $this->assertStringContainsString('renderRichHtml(userRole.description)', $html);
        $this->assertStringContainsString('renderRichHtml(val.description)', $html);
        $this->assertStringNotContainsString('escapeHtml(userRole.description)', $html);
        $this->assertStringNotContainsString('escapeHtml(val.description)', $html);
        $this->assertStringNotContainsString('+(response.user_role.description)?', $html);
    }

    public function test_user_role_responsibilities_list_returns_responsibilities_and_metrics(): void
    {
        DB::table('user_roles')->insert([
            'id' => 10,
            'name' => 'Senior Engineer',
            'description' => null,
            'company_id' => 5,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('role_categories')->insert([
            'id' => 20,
            'name' => 'Engineering',
            'company_id' => 5,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('role_responsibilities')->insert([
            'id' => 30,
            'user_role_type_id' => 20,
            'name' => 'Code Review',
            'description' => null,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('user_role_user_role_types')->insert([
            'id' => 1,
            'user_role_id' => 10,
            'user_role_type_id' => 20,
            'created_at' => now(),
        ]);

        DB::table('user_role_responsibilities')->insert([
            'id' => 40,
            'user_role_id' => 10,
            'user_role_detail_id' => 30,
            'created_at' => now(),
        ]);

        DB::table('role_metrics')->insert([
            'id' => 50,
            'role_responsibility_id' => 30,
            'name' => 'PR Turnaround Hours',
            'created_at' => now(),
        ]);

        $response = $this->withSession($this->companySession())
            ->get('/common/user_role_responsibilities_list?role_id=10');

        $response->assertStatus(200);
        $payload = json_decode($response->getContent(), true);

        $this->assertIsArray($payload);
        $this->assertSame('Senior Engineer', $payload['user_role']['name']);
        $this->assertNull($payload['user_role']['description']);
        $this->assertCount(1, $payload['user_role_user_role_type']);
        $this->assertSame('Engineering', $payload['user_role_user_role_type'][0]['user_role_type_name']);
        $this->assertCount(1, $payload['user_role_user_role_type'][0]['responsibility']);
        $this->assertSame('Code Review', $payload['user_role_user_role_type'][0]['responsibility'][0]['name']);
        $this->assertCount(1, $payload['role_metric']);
        $this->assertSame('PR Turnaround Hours', $payload['role_metric'][0]['name']);
    }

    public function test_user_role_responsibilities_list_handles_role_without_responsibilities(): void
    {
        DB::table('user_roles')->insert([
            'id' => 11,
            'name' => 'Intern',
            'description' => 'Training role',
            'company_id' => 5,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession($this->companySession())
            ->get('/common/user_role_responsibilities_list?role_id=11');

        $response->assertStatus(200);
        $payload = json_decode($response->getContent(), true);

        $this->assertSame('Intern', $payload['user_role']['name']);
        $this->assertSame('Training role', $payload['user_role']['description']);
        $this->assertSame([], $payload['user_role_user_role_type']);
        $this->assertSame([], $payload['role_metric']);
    }

    public function test_employee_old_personal_birthday_dob_has_datepicker(): void
    {
        $details = (object) [
            'id' => 9,
            'dob' => '1995-05-15',
            'email_personal' => 'personal@example.com',
            'country_id' => 1,
            'contact_no' => '1234567890',
            'whats_app' => '1234567890',
            'linkedin' => '',
            'profile_image' => '',
            'p_country' => '',
            'p_country_name' => '',
            'p_state' => '',
            'p_state_name' => '',
            'p_city' => '',
            'p_city_name' => '',
            'p_postal_address' => '',
            'p_zip' => '',
            'p_nearest_landmark' => '',
            'same_as' => 0,
            'c_country' => '',
            'c_country_name' => '',
            'c_state' => '',
            'c_state_name' => '',
            'c_city' => '',
            'c_city_name' => '',
            'c_postal_address' => '',
            'c_zip' => '',
            'c_nearest_landmark' => '',
        ];

        $view = $this->withSession($this->companySession())->view('employee.old_personal', [
            'details' => $details,
            'country_list' => collect(),
            'state_list' => collect(),
            'city_list' => collect(),
            'c_state_list' => collect(),
            'c_city_list' => collect(),
        ]);

        $view->assertSee('id="dob"', false);
        $view->assertSee("$('#dob').datepicker(", false);
    }

    public function test_employee_old_add_and_role_history_avoid_rendering_null_role_definition(): void
    {
        DB::table('user_roles')->insert([
            'id' => 1,
            'name' => 'QA Engineer',
            'description' => null,
            'company_id' => 5,
            'status' => 1,
        ]);

        $response = $this->withSession($this->companySession())->get(route('employee.old_add'));
        $response->assertStatus(200);
        $response->assertSee('renderRichHtml(userRole.description)', false);
        $response->assertDontSee('response.user_role.description', false);

        $roleHistoryView = $this->withSession($this->companySession())->view('employee.role_history', [
            'user_id' => 1,
            'role_list' => DB::table('user_roles')->where('company_id', 5)->get(),
            'list' => collect(),
            'search' => '',
            'per_page' => 10,
        ]);
        $roleHistoryView->assertSee('renderRichHtml(userRole.description)', false);
        $roleHistoryView->assertDontSee('response.user_role.description', false);
    }
}
