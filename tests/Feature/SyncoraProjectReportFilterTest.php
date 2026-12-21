<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraProjectReportFilterTest extends TestCase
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

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->string('project_type')->nullable();
            $table->string('project_name')->nullable();
            $table->date('start_date')->nullable();
            $table->string('total_hours')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('profile_image')->nullable();
            $table->timestamps();
        });

        Schema::create('project_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('project_id');
            $table->integer('user_id');
            $table->timestamps();
        });

        Schema::create('user_time_sheets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('project_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->date('sheet_date')->nullable();
            $table->integer('hours')->default(0);
            $table->integer('minutes')->default(0);
            $table->timestamps();
        });
    }

    public function test_project_report_uses_fiscal_year_dropdown_and_filters_by_financial_year_id()
    {
        DB::table('financial_years')->insert([
            ['id' => 1, 'company_id' => 5, 'title' => '2025-2026', 'start_date' => '2025-04-01', 'end_date' => '2026-03-31', 'is_default' => 0, 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'title' => '2026-2027', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_default' => 1, 'status' => 1],
        ]);

        DB::table('projects')->insert([
            ['id' => 1, 'company_id' => 5, 'project_type' => 'Project', 'project_name' => 'Legacy Project', 'start_date' => '2025-05-01', 'total_hours' => 100, 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'project_type' => 'Project', 'project_name' => 'Future FY Project', 'start_date' => '2026-06-01', 'total_hours' => 200, 'status' => 1],
        ]);

        DB::table('user_time_sheets')->insert([
            ['id' => 1, 'project_id' => 1, 'user_id' => 1, 'sheet_date' => '2025-08-10', 'hours' => 6, 'minutes' => 15],
            ['id' => 2, 'project_id' => 1, 'user_id' => 1, 'sheet_date' => '2026-08-10', 'hours' => 9, 'minutes' => 45],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        // FY 2025-2026: only Legacy Project (started before 2026-03-31) and only 2025-08-10 hours
        $fy1 = $this->withSession($session)->get(route('report.project', ['financial_year_id' => 1]));
        $fy1->assertStatus(200);
        $fy1->assertSee('2025-04-01 To 2026-03-31');
        $fy1->assertSee('2026-04-01 - 2027-03-31');
        $fy1->assertSee('Legacy Project');
        $fy1->assertDontSee('Future FY Project');
        $fy1->assertSee('6 Hour  15 Min', false);
        $fy1->assertDontSee('9 Hour  45 Min', false);

        // FY 2026-2027 (default): includes Future FY Project and 2026-08-10 hours
        $fy2 = $this->withSession($session)->get(route('report.project'));
        $fy2->assertStatus(200);
        $fy2->assertSee('2026-04-01 To 2027-03-31');
        $fy2->assertSee('Future FY Project');
        $fy2->assertSee('9 Hour  45 Min', false);
    }
}
