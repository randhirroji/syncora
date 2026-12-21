<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraTrainingCsvExportTest extends TestCase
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

        Schema::create('technologies', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('technology_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('text')->nullable();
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

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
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

        Schema::create('rnds', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('project_type')->nullable();
            $table->string('title');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('rnd_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('rnd_id');
            $table->integer('user_id');
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('type')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('title');
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('is_completed')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('activity_id');
            $table->integer('user_id');
            $table->timestamps();
        });
    }

    public function test_training_list_includes_assigned_user_names_for_csv_export(): void
    {
        DB::table('technologies')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Laravel',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('trainings')->insert([
            [
                'id' => 1,
                'company_id' => 5,
                'technology_id' => 1,
                'title' => 'Testing Workshop',
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'company_id' => 5,
                'technology_id' => 1,
                'title' => 'Unassigned Course',
                'status' => 1,
                'created_at' => now()->subMinute(),
            ],
        ]);

        DB::table('users')->insert([
            [
                'id' => 10,
                'company_id' => 5,
                'title' => 'Mr.',
                'first_name' => 'Alex',
                'last_name' => 'Dev',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 11,
                'company_id' => 5,
                'title' => 'Ms.',
                'first_name' => 'Sam',
                'last_name' => 'Lee',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
        ]);

        DB::table('training_users')->insert([
            ['id' => 1, 'training_id' => 1, 'user_id' => 10, 'is_completed' => 0, 'created_at' => now()],
            ['id' => 2, 'training_id' => 1, 'user_id' => 11, 'is_completed' => 1, 'created_at' => now()],
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/training');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('data-export="Alex Dev, Sam Lee"', $html);
        $this->assertStringContainsString('data-export=""', $html);
        $this->assertStringContainsString('title="Alex Dev"', $html);
        $this->assertStringContainsString('title="Sam Lee"', $html);
        $this->assertStringContainsString('<label for="assign_emp_`+val.id+`"', $html);
        $this->assertStringContainsString('id="assign_emp_`+val.id+`" name="user__`+val.id+`"', $html);
        $this->assertStringContainsString('<label for="assign_freelancer_`+val.id+`"', $html);
        $this->assertStringContainsString('id="assign_freelancer_`+val.id+`" name="user__`+val.id+`"', $html);

        $js = file_get_contents(public_path('admin/js/datatables/datatables-simple-demo.js'));
        $this->assertStringContainsString("cell.getAttribute('data-export')", $js);
    }

    public function test_rnd_and_activity_lists_include_assigned_user_names_for_csv_export(): void
    {
        DB::table('users')->insert([
            [
                'id' => 20,
                'company_id' => 5,
                'title' => 'Mr.',
                'first_name' => 'Alex',
                'last_name' => 'Dev',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 21,
                'company_id' => 5,
                'title' => 'Ms.',
                'first_name' => 'Sam',
                'last_name' => 'Lee',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
        ]);

        DB::table('rnds')->insert([
            'id' => 1,
            'company_id' => 5,
            'project_type' => 'Internal',
            'title' => 'AI Spike',
            'status' => 1,
            'created_at' => now(),
        ]);
        DB::table('rnd_users')->insert([
            ['id' => 1, 'rnd_id' => 1, 'user_id' => 20, 'created_at' => now()],
            ['id' => 2, 'rnd_id' => 1, 'user_id' => 21, 'created_at' => now()],
        ]);

        DB::table('activities')->insert([
            'id' => 1,
            'company_id' => 5,
            'type' => 'INTERNAL',
            'title' => 'Sprint Review',
            'status' => 1,
            'is_completed' => 0,
            'created_at' => now(),
        ]);
        DB::table('activity_users')->insert([
            ['id' => 1, 'activity_id' => 1, 'user_id' => 20, 'created_at' => now()],
            ['id' => 2, 'activity_id' => 1, 'user_id' => 21, 'created_at' => now()],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $rndResponse = $this->withSession($session)->get('/rnd');
        $rndResponse->assertStatus(200);
        $rndHtml = $rndResponse->getContent();
        $this->assertStringContainsString('data-export="Alex Dev, Sam Lee"', $rndHtml);
        $this->assertStringContainsString('<label for="assign_emp_`+val.id+`"', $rndHtml);
        $this->assertStringContainsString('id="assign_emp_`+val.id+`" name="user__`+val.id+`"', $rndHtml);
        $this->assertStringContainsString('<label for="assign_freelancer_`+val.id+`"', $rndHtml);
        $this->assertStringContainsString('id="assign_freelancer_`+val.id+`" name="user__`+val.id+`"', $rndHtml);

        $activityResponse = $this->withSession($session)->get('/activity');
        $activityResponse->assertStatus(200);
        $activityHtml = $activityResponse->getContent();
        $this->assertStringContainsString('data-export="Alex Dev, Sam Lee"', $activityHtml);
        $this->assertStringContainsString('<label for="`+empCheckboxId+`"', $activityHtml);
        $this->assertStringContainsString('id="`+empCheckboxId+`" name="user__`+val.id+`"', $activityHtml);
        $this->assertStringContainsString('<label for="`+freelancerCheckboxId+`"', $activityHtml);
        $this->assertStringContainsString('id="`+freelancerCheckboxId+`" name="user__`+val.id+`"', $activityHtml);
    }
}
