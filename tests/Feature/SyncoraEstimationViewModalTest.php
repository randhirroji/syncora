<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraEstimationViewModalTest extends TestCase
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

        Schema::create('estimations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('project_type')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('estimation_type')->nullable();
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
            $table->string('hours')->nullable();
            $table->timestamps();
        });

        Schema::create('estimation_types', function (Blueprint $table) {
            $table->increments('id');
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
    }

    public function test_estimation_view_uses_app_modal_design_for_add_module_and_add_feature(): void
    {
        DB::table('estimation_types')->insert([
            'id' => 1,
            'name' => 'Backend',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('estimations')->insert([
            'id' => 4,
            'company_id' => 5,
            'project_type' => 'Web',
            'title' => 'CRM Upgrade',
            'description' => 'Scope breakdown',
            'estimation_type' => '1',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('estimation_modules')->insert([
            'id' => 1,
            'estimation_id' => 4,
            'name' => 'Auth Module',
            'description' => '<p>Login and roles</p>',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('estimation_features')->insert([
            'id' => 1,
            'estimation_id' => 4,
            'estimation_module_id' => 1,
            'name' => 'Two-Factor Auth',
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/estimation/view?id=4');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('class="page-header"', $html);
        $this->assertStringContainsString('Dashboard / Estimation / View', $html);
        $this->assertStringContainsString('s-card table-card', $html);
        $this->assertStringContainsString('class="table-head"', $html);
        $this->assertStringContainsString('class="table-wrap"', $html);
        $this->assertStringContainsString('Auth Module', $html);
        $this->assertStringContainsString('Two-Factor Auth', $html);
        $this->assertStringContainsString('class="act edit"', $html);
        $this->assertStringNotContainsString('id="datatablesSimple"', $html);
        $this->assertStringNotContainsString('id="datatablesSimple1"', $html);
        $this->assertStringContainsString('id="module-modal-title"', $html);
        $this->assertStringContainsString('Save Module', $html);
        $this->assertStringContainsString('id="feature-modal-title"', $html);
        $this->assertStringContainsString('Save Feature', $html);
        $this->assertStringContainsString('modal-content app-modal', $html);
        $this->assertStringContainsString('app-modal-header', $html);
        $this->assertStringContainsString('app-modal-body', $html);
        $this->assertStringContainsString('app-modal-footer', $html);
        $this->assertStringNotContainsString('background:#4B5F82', $html);
    }
}
