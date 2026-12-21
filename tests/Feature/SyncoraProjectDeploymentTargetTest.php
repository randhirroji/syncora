<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraProjectDeploymentTargetTest extends TestCase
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

        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('deployment_targets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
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

    public function test_project_add_renders_add_new_deployment_target_option_and_modal()
    {
        DB::table('countries')->insert([
            'id' => 1,
            'name' => 'India',
            'status' => 1,
        ]);

        DB::table('deployment_targets')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'AWS EC2',
            'status' => 1,
        ]);

        $response = $this->withSession($this->companySession())->get(route('project.add'));
        $response->assertStatus(200);
        $response->assertSee('id="addNewDeploymentTargetOption"', false);
        $response->assertSee('Add New Option');
        $response->assertSee('id="addDeploymentTargetModal"', false);
        $response->assertSee(route('api.deployment_target.add'), false);
        $response->assertDontSee('app-modal-item lc-item d-flex', false);
        $response->assertSee('app-modal-item lc-item justify-content-between align-items-center', false);
    }

    public function test_api_deployment_target_add_creates_and_prevents_duplicates()
    {
        $session = $this->companySession();

        $res = $this->withSession($session)->post(route('api.deployment_target.add'), [
            'company_id' => 5,
            'name' => 'Kubernetes Cluster',
        ]);

        $res->assertStatus(200);
        $payload = json_decode($res->getContent(), true);
        $this->assertEquals(200, $payload['status']);
        $this->assertEquals('Kubernetes Cluster', $payload['latest_data']['name']);
        $this->assertCount(1, $payload['data']);
        $this->assertDatabaseHas('deployment_targets', [
            'company_id' => 5,
            'name' => 'Kubernetes Cluster',
        ]);

        $dup = $this->withSession($session)->post(route('api.deployment_target.add'), [
            'company_id' => 5,
            'name' => 'Kubernetes Cluster',
        ]);
        $dup->assertStatus(200);
        $dupPayload = json_decode($dup->getContent(), true);
        $this->assertEquals(201, $dupPayload['status']);
    }
}
