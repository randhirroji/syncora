<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraGoalDashboardTest extends TestCase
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

        Schema::create('financial_years', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('goals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('sub_goals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->integer('goal_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->integer('goal_id')->nullable();
            $table->integer('sub_goal_id')->nullable();
            $table->string('task');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('task_type_id')->nullable();
            $table->tinyInteger('is_completed')->default(0);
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

    public function test_goal_dashboard_renders_add_modals_and_existing_task_titles()
    {
        DB::table('financial_years')->insert([
            'id' => 1,
            'company_id' => 5,
            'title' => '2026-2027',
            'is_default' => 1,
            'status' => 1,
        ]);

        DB::table('goals')->insert([
            'id' => 10,
            'company_id' => 5,
            'financial_year_id' => 1,
            'name' => 'Scale Revenue',
            'status' => 1,
        ]);

        DB::table('sub_goals')->insert([
            'id' => 20,
            'company_id' => 5,
            'financial_year_id' => 1,
            'goal_id' => 10,
            'name' => 'Launch V2',
            'status' => 1,
        ]);

        DB::table('tasks')->insert([
            'id' => 30,
            'company_id' => 5,
            'financial_year_id' => 1,
            'goal_id' => 10,
            'sub_goal_id' => 20,
            'task' => 'Finalize QA Checklist',
            'is_completed' => 0,
            'status' => 1,
        ]);

        $res = $this->withSession($this->adminSession())->get(route('goal.dashboard'));

        $res->assertStatus(200);
        $res->assertSee('openDashboardGoalModal()', false);
        $res->assertSee('openDashboardSubGoalModal()', false);
        $res->assertSee('openDashboardTaskModal()', false);
        $res->assertSee('id="addGoalModal"', false);
        $res->assertSee('id="addSubGoalModal"', false);
        $res->assertSee('id="addTaskModal"', false);
        $res->assertSee('2026-2027');
        $res->assertSee('Scale Revenue');
        $res->assertSee('Launch V2');
        $res->assertSee('Finalize QA Checklist');
    }

    public function test_goal_dashboard_adds_goal_sub_goal_and_task_via_modal_endpoints()
    {
        DB::table('financial_years')->insert([
            'id' => 1,
            'company_id' => 5,
            'title' => '2026-2027',
            'is_default' => 1,
            'status' => 1,
        ]);

        $session = $this->adminSession();

        // Missing fields validation
        $invalidGoal = $this->withSession($session)->post(route('goal.dashboard.goal_add'), [
            'name' => '',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]);
        $invalidGoal->assertStatus(200);
        $invalidGoal->assertJson(['status' => 422]);

        // Add Goal
        $goalRes = $this->withSession($session)->post(route('goal.dashboard.goal_add'), [
            'financial_year_id' => 1,
            'name' => 'Expand APAC',
            'description' => 'Regional growth',
            'start_date' => '2026-12-01',
            'end_date' => '2027-03-31',
        ]);
        $goalRes->assertStatus(200);
        $goalRes->assertJson([
            'status' => 200,
            'latest_data' => [
                'name' => 'Expand APAC',
                'financial_year_id' => 1,
            ],
            'counts' => [
                'goal_count' => 1,
                'sub_goal_count' => 0,
            ],
        ]);
        $goalId = $goalRes->json('latest_data.id');

        // Duplicate Goal guard
        $dupGoal = $this->withSession($session)->post(route('goal.dashboard.goal_add'), [
            'financial_year_id' => 1,
            'name' => 'Expand APAC',
            'start_date' => '2026-12-01',
            'end_date' => '2027-03-31',
        ]);
        $dupGoal->assertStatus(200);
        $dupGoal->assertJson(['status' => 201, 'message' => 'Goal already exist.']);

        // Add Sub Goal
        $subGoalRes = $this->withSession($session)->post(route('goal.dashboard.sub_goal_add'), [
            'goal_id' => $goalId,
            'name' => 'Open Singapore Office',
            'description' => 'Entity setup',
            'start_date' => '2026-12-05',
            'end_date' => '2027-01-31',
        ]);
        $subGoalRes->assertStatus(200);
        $subGoalRes->assertJson([
            'status' => 200,
            'latest_data' => [
                'name' => 'Open Singapore Office',
                'goal_id' => $goalId,
                'financial_year_id' => 1,
            ],
            'counts' => [
                'goal_count' => 1,
                'sub_goal_count' => 1,
            ],
        ]);
        $subGoalId = $subGoalRes->json('latest_data.id');

        // Add Task
        $taskRes = $this->withSession($session)->post(route('goal.dashboard.task_add'), [
            'sub_goal_id' => $subGoalId,
            'task' => 'Register Business Name',
            'description' => 'File ACRA docs',
            'start_date' => '2026-12-06',
            'end_date' => '2026-12-20',
        ]);
        $taskRes->assertStatus(200);
        $taskRes->assertJson([
            'status' => 200,
            'latest_data' => [
                'task' => 'Register Business Name',
                'goal_id' => $goalId,
                'sub_goal_id' => $subGoalId,
                'financial_year_id' => 1,
            ],
            'counts' => [
                'goal_count' => 1,
                'sub_goal_count' => 1,
                'task_count' => 0,
                'pending_task_count' => 1,
            ],
        ]);

        // Drill-down JSON endpoints still work
        $drillSub = $this->withSession($session)->get(route('goal.sub_goal', ['goal_id' => $goalId]));
        $drillSub->assertStatus(200);
        $drillSub->assertJsonFragment(['name' => 'Open Singapore Office']);
        $drillSub->assertJsonFragment(['task' => 'Register Business Name']);

        $drillTask = $this->withSession($session)->get(route('goal.task', ['sub_goal_id' => $subGoalId]));
        $drillTask->assertStatus(200);
        $drillTask->assertJsonFragment(['task' => 'Register Business Name']);
    }
}
