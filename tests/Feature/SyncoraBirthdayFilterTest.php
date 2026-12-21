<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraBirthdayFilterTest extends TestCase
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

        Schema::create('branches', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('branch_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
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

    public function test_birthday_filters_by_period_and_branch()
    {
        Carbon::setTestNow(Carbon::create(2026, 6, 10, 9, 0, 0));

        DB::table('branches')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Alpha HQ', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'name' => 'Beta Studio', 'status' => 1],
        ]);

        DB::table('users')->insert([
            [
                'id' => 1, 'company_id' => 5, 'branch_id' => 1, 'title' => 'Other',
                'first_name' => 'Sam', 'last_name' => 'Today', 'dob' => '1994-06-10',
                'is_update' => 1, 'is_verified' => 1, 'status' => 1,
            ],
            [
                'id' => 2, 'company_id' => 5, 'branch_id' => 1, 'title' => 'Other',
                'first_name' => 'Nina', 'last_name' => 'WeekSoon', 'dob' => '1992-06-14',
                'is_update' => 1, 'is_verified' => 1, 'status' => 1,
            ],
            [
                'id' => 3, 'company_id' => 5, 'branch_id' => 2, 'title' => 'Other',
                'first_name' => 'Raj', 'last_name' => 'LaterJune', 'dob' => '1990-06-25',
                'is_update' => 1, 'is_verified' => 1, 'status' => 1,
            ],
            [
                'id' => 4, 'company_id' => 5, 'branch_id' => 1, 'title' => 'Other',
                'first_name' => 'Maya', 'last_name' => 'NextMonth', 'dob' => '1991-07-05',
                'is_update' => 1, 'is_verified' => 1, 'status' => 1,
            ],
            [
                'id' => 5, 'company_id' => 5, 'branch_id' => 2, 'title' => 'Other',
                'first_name' => 'Liam', 'last_name' => 'FarFuture', 'dob' => '1989-11-20',
                'is_update' => 1, 'is_verified' => 1, 'status' => 1,
            ],
        ]);

        $session = $this->companySession();

        $allRes = $this->withSession($session)->get(route('birthday'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Alpha HQ');
        $allRes->assertSee('Beta Studio');
        $allRes->assertDontSee('Kolkata Branch');
        $allRes->assertSee('Nina  WeekSoon');
        $allRes->assertSee('Raj  LaterJune');
        $allRes->assertSee('Maya  NextMonth');
        $allRes->assertSee('Liam  FarFuture');

        $next7Res = $this->withSession($session)->get(route('birthday', ['period' => 'next_7_days']));
        $next7Res->assertStatus(200);
        $next7Res->assertSee('Nina  WeekSoon');
        $next7Res->assertDontSee('Raj  LaterJune');
        $next7Res->assertDontSee('Maya  NextMonth');
        $next7Res->assertDontSee('Liam  FarFuture');

        $next30Res = $this->withSession($session)->get(route('birthday', ['period' => 'next_30_days']));
        $next30Res->assertStatus(200);
        $next30Res->assertSee('Nina  WeekSoon');
        $next30Res->assertSee('Raj  LaterJune');
        $next30Res->assertSee('Maya  NextMonth');
        $next30Res->assertDontSee('Liam  FarFuture');

        $thisMonthRes = $this->withSession($session)->get(route('birthday', ['period' => 'this_month']));
        $thisMonthRes->assertStatus(200);
        $thisMonthRes->assertSee('Nina  WeekSoon');
        $thisMonthRes->assertSee('Raj  LaterJune');
        $thisMonthRes->assertDontSee('Maya  NextMonth');

        $nextMonthRes = $this->withSession($session)->get(route('birthday', ['period' => 'next_month']));
        $nextMonthRes->assertStatus(200);
        $nextMonthRes->assertSee('Maya  NextMonth');
        $nextMonthRes->assertDontSee('Nina  WeekSoon');
        $nextMonthRes->assertDontSee('Raj  LaterJune');

        $branchAndPeriodRes = $this->withSession($session)->get(route('birthday', [
            'period' => 'this_month',
            'branch_id' => 2,
        ]));
        $branchAndPeriodRes->assertStatus(200);
        $branchAndPeriodRes->assertSee('Raj  LaterJune');
        $branchAndPeriodRes->assertDontSee('Nina  WeekSoon');
        $branchAndPeriodRes->assertDontSee('Liam  FarFuture');
    }
}
