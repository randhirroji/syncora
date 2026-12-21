<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraUserRoleResponsibilityTest extends TestCase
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

        Schema::create('role_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('parent_id')->default(0);
            $table->string('name');
            $table->integer('order')->default(0);
            $table->tinyInteger('is_list')->default(1);
            $table->tinyInteger('is_add')->default(1);
            $table->tinyInteger('is_edit')->default(1);
            $table->tinyInteger('is_delete')->default(1);
            $table->tinyInteger('is_export')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('role_responsibilities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_role_type_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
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

    public function test_user_role_add_page_renders_add_new_responsibility_option_and_modal()
    {
        DB::table('role_categories')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Engineering',
            'status' => 1,
        ]);

        $response = $this->withSession($this->companySession())->get(route('user_role.add'));
        $response->assertStatus(200);
        $response->assertSee('id="addNewResponsibilityOption"', false);
        $response->assertSee('Add New Option');
        $response->assertSee('id="addResponsibilityModal"', false);
        $response->assertSee(route('api.role_responsibility.add'), false);
    }

    public function test_api_role_responsibility_add_creates_and_prevents_duplicates()
    {
        DB::table('role_categories')->insert([
            'id' => 2,
            'company_id' => 5,
            'name' => 'QA',
            'status' => 1,
        ]);

        $session = $this->companySession();

        $res = $this->withSession($session)->post(route('api.role_responsibility.add'), [
            'company_id' => 5,
            'user_role_type_id' => 2,
            'selected_user_role_type_ids' => '2',
            'name' => 'Automated Regression Testing',
            'description' => 'Maintain PHPUnit suite',
        ]);

        $res->assertStatus(200);
        $payload = json_decode($res->getContent(), true);
        $this->assertEquals(200, $payload['status']);
        $this->assertEquals('Automated Regression Testing', $payload['latest_data']['name']);
        $this->assertCount(1, $payload['data']);
        $this->assertDatabaseHas('role_responsibilities', [
            'company_id' => 5,
            'user_role_type_id' => 2,
            'name' => 'Automated Regression Testing',
        ]);

        // Duplicate within same category returns status 201
        $dup = $this->withSession($session)->post(route('api.role_responsibility.add'), [
            'company_id' => 5,
            'user_role_type_id' => 2,
            'selected_user_role_type_ids' => '2',
            'name' => 'Automated Regression Testing',
        ]);
        $dup->assertStatus(200);
        $dupPayload = json_decode($dup->getContent(), true);
        $this->assertEquals(201, $dupPayload['status']);
    }
}
