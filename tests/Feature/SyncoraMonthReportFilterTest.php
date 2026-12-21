<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraMonthReportFilterTest extends TestCase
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

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->date('t_start')->nullable();
            $table->date('t_end')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_leaves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_time_sheets', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->date('sheet_date')->nullable();
            $table->integer('hours')->default(0);
            $table->integer('minutes')->default(0);
            $table->timestamps();
        });
    }

    public function test_month_report_uses_fiscal_years_and_filters_by_month_and_fiscal_year()
    {
        DB::table('financial_years')->insert([
            ['id' => 1, 'company_id' => 5, 'title' => '2025-2026', 'start_date' => '2025-04-01', 'end_date' => '2026-03-31', 'is_default' => 0, 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'title' => '2026-2027', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_default' => 1, 'status' => 1],
        ]);

        DB::table('users')->insert([
            'id' => 10,
            'company_id' => 5,
            'first_name' => 'Aarav',
            'last_name' => 'Mehta',
            'status' => 1,
        ]);

        // Timesheet in Jan 2026 (belongs to FY 2025-2026!) and June 2026 (belongs to FY 2026-2027)
        DB::table('user_time_sheets')->insert([
            ['id' => 1, 'user_id' => 10, 'sheet_date' => '2026-01-15', 'hours' => 7, 'minutes' => 30],
            ['id' => 2, 'user_id' => 10, 'sheet_date' => '2026-06-15', 'hours' => 4, 'minutes' => 15],
        ]);

        // Holiday in Jan 2026 (1 day) vs unrelated month
        DB::table('holidays')->insert([
            ['id' => 1, 'company_id' => 5, 'financial_year_id' => 1, 't_start' => '2026-01-26', 't_end' => '2026-01-26', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'financial_year_id' => 2, 't_start' => '2026-08-15', 't_end' => '2026-08-15', 'status' => 1],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        // Filter Jan in FY 2025-2026 => resolves to Jan 2026 (7 Hour 30 Min, 1 holiday)
        $janRes = $this->withSession($session)->get(route('report.month', ['month' => 1, 'financial_year_id' => 1]));
        $janRes->assertStatus(200);
        $janRes->assertSee('2025-2026');
        $janRes->assertSee('2026-2027');
        $janRes->assertSee('7 Hour  30 Min', false);
        $janRes->assertDontSee('4 Hour  15 Min', false);

        // Filter June in FY 2026-2027 => resolves to June 2026 (4 Hour 15 Min)
        $junRes = $this->withSession($session)->get(route('report.month', ['month' => 6, 'financial_year_id' => 2]));
        $junRes->assertStatus(200);
        $junRes->assertSee('4 Hour  15 Min', false);
        $junRes->assertDontSee('7 Hour  30 Min', false);
    }
}
