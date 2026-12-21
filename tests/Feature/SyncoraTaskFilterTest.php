<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraTaskFilterTest extends TestCase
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
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('goals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('goal_assigns', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('goal_id');
            $table->integer('user_id');
            $table->timestamps();
        });

        Schema::create('sub_goals', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->integer('goal_id')->nullable();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('sub_goal_assigns', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sub_goal_id');
            $table->integer('user_id');
            $table->timestamps();
        });

        Schema::create('holiday_masters', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->integer('holiday_master_id')->nullable();
            $table->date('t_start')->nullable();
            $table->date('t_end')->nullable();
            $table->string('holiday_image')->nullable();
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
            $table->string('profile_image')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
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
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('task_assigns', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('task_id');
            $table->integer('user_id');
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

    public function test_task_list_filters_by_financial_year_id()
    {
        DB::table('financial_years')->insert([
            ['id' => 1, 'company_id' => 5, 'title' => 'FY 2025-2026', 'start_date' => '2025-04-01', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'title' => 'FY 2026-2027', 'start_date' => '2026-04-01', 'status' => 1],
        ]);
        DB::table('goals')->insert(['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 'name' => 'Growth Goal']);
        DB::table('sub_goals')->insert(['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 'goal_id' => 1, 'name' => 'Q1 Target']);
        DB::table('tasks')->insert([
            [
                'id' => 10,
                'company_id' => 5,
                'financial_year_id' => 1,
                'goal_id' => 1,
                'sub_goal_id' => 1,
                'task' => 'Legacy FY Task',
                'start_date' => '2025-05-01',
                'end_date' => '2025-05-15',
                'is_completed' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 11,
                'company_id' => 5,
                'financial_year_id' => 2,
                'goal_id' => 1,
                'sub_goal_id' => 1,
                'task' => 'Current FY Task',
                'start_date' => '2026-05-01',
                'end_date' => '2026-05-15',
                'is_completed' => 0,
                'status' => 1,
                'created_at' => now(),
            ],
        ]);

        $session = $this->companySession();

        $allResponse = $this->withSession($session)->get(route('task'));
        $allResponse->assertStatus(200);
        $allResponse->assertSee('Legacy FY Task');
        $allResponse->assertSee('Current FY Task');

        $filteredResponse = $this->withSession($session)->get(route('task', ['financial_year_id' => 2]));
        $filteredResponse->assertStatus(200);
        $filteredResponse->assertSee('Current FY Task');
        $filteredResponse->assertDontSee('Legacy FY Task');
        $filteredResponse->assertSee('FY 2026-2027');
    }

    public function test_holiday_goal_and_sub_goal_filter_by_financial_year_id()
    {
        DB::table('financial_years')->insert([
            ['id' => 1, 'company_id' => 5, 'title' => 'FY 2025-2026', 'start_date' => '2025-04-01', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'title' => 'FY 2026-2027', 'start_date' => '2026-04-01', 'status' => 1],
        ]);

        DB::table('holiday_masters')->insert([
            ['id' => 1, 'name' => 'Old Diwali'],
            ['id' => 2, 'name' => 'New Diwali'],
        ]);
        DB::table('holidays')->insert([
            ['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 'holiday_master_id' => 1, 't_start' => '2025-10-20', 't_end' => '2025-10-21', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'financial_year_id' => 2, 'holiday_master_id' => 2, 't_start' => '2026-11-08', 't_end' => '2026-11-09', 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('goals')->insert([
            ['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 'name' => 'Legacy FY Goal', 'start_date' => '2025-04-01', 'end_date' => '2026-03-31', 'is_completed' => 1, 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'financial_year_id' => 2, 'name' => 'Current FY Goal', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_completed' => 0, 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('sub_goals')->insert([
            ['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 'goal_id' => 1, 'name' => 'Legacy Sub Goal', 'start_date' => '2025-04-01', 'end_date' => '2025-09-30', 'is_completed' => 1, 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'financial_year_id' => 2, 'goal_id' => 2, 'name' => 'Current Sub Goal', 'start_date' => '2026-04-01', 'end_date' => '2026-09-30', 'is_completed' => 0, 'status' => 1, 'created_at' => now()],
        ]);

        $session = $this->companySession();

        $holidayRes = $this->withSession($session)->get(route('holiday', ['financial_year_id' => 2]));
        $holidayRes->assertStatus(200);
        $holidayRes->assertSee('New Diwali');
        $holidayRes->assertDontSee('Old Diwali');

        $goalRes = $this->withSession($session)->get(route('goal', ['financial_year_id' => 2]));
        $goalRes->assertStatus(200);
        $goalRes->assertSee('Current FY Goal');
        $goalRes->assertDontSee('Legacy FY Goal');

        $subGoalRes = $this->withSession($session)->get(route('sub_goal', ['financial_year_id' => 2]));
        $subGoalRes->assertStatus(200);
        $subGoalRes->assertSee('Current Sub Goal');
        $subGoalRes->assertDontSee('Legacy Sub Goal');
    }
}
