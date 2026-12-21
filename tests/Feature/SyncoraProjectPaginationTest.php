<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraProjectPaginationTest extends TestCase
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

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('sortname')->nullable();
            $table->string('phonecode')->nullable();
            $table->string('currency_name')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->nullable();
            $table->integer('state_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('company_id')->nullable();
            $table->tinyInteger('status')->default(1);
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

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('bugs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('link')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('posting_calendars', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->integer('client_id')->nullable();
            $table->integer('posting_calendar_type_id')->nullable();
            $table->date('post_date')->nullable();
            $table->text('post')->nullable();
            $table->tinyInteger('posting_status')->nullable();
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

    public function test_country_and_city_lists_support_laravel_pagination_and_search()
    {
        $session = $this->companySession();

        $countries = [];
        for ($i = 1; $i <= 15; $i++) {
            $countries[] = [
                'id' => $i,
                'name' => sprintf('Country %02d', $i),
                'sortname' => 'C' . $i,
                'status' => 1,
                'created_at' => now(),
            ];
        }
        DB::table('countries')->insert($countries);
        DB::table('states')->insert(['id' => 1, 'country_id' => 1, 'name' => 'StateAlpha', 'status' => 1]);

        $cities = [];
        for ($i = 1; $i <= 14; $i++) {
            $cities[] = [
                'id' => $i,
                'country_id' => 1,
                'state_id' => 1,
                'name' => sprintf('City %02d', $i),
                'status' => 1,
                'created_at' => now(),
            ];
        }
        DB::table('cities')->insert($cities);

        $countryP1 = $this->withSession($session)->get(route('country'));
        $countryP1->assertStatus(200);
        $countryP1->assertSee('Showing 1 to 10 of 15 entries');
        $countryP1->assertDontSee('id="datatablesSimple"', false);

        $countryP2 = $this->withSession($session)->get(route('country', ['page' => 2]));
        $countryP2->assertStatus(200);
        $countryP2->assertSee('Country 11');
        $countryP2->assertSee('Showing 11 to 15 of 15 entries');

        $citySearch = $this->withSession($session)->get(route('city', ['search' => 'City 14']));
        $citySearch->assertStatus(200);
        $citySearch->assertSee('City 14');
        $citySearch->assertDontSee('City 01');
        $citySearch->assertSee('Showing 1 to 1 of 1 entries');
    }

    public function test_employee_bug_and_posting_calendar_paginate_while_preserving_stat_counts()
    {
        $session = $this->companySession();

        DB::table('user_roles')->insert(['id' => 1, 'name' => 'Engineer', 'company_id' => 5, 'status' => 1]);
        $users = [];
        $bugs = [];
        $posts = [];
        for ($i = 1; $i <= 13; $i++) {
            $users[] = [
                'id' => $i,
                'company_id' => 5,
                'role_id' => 1,
                'title' => 'Mr.',
                'first_name' => sprintf('EmpFirst%02d', $i),
                'last_name' => 'Tester',
                'email' => "emp{$i}@test.local",
                'emp_id' => "E{$i}",
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now()->subMinutes($i),
            ];
            $bugs[] = [
                'id' => $i,
                'company_id' => 5,
                'user_id' => 1,
                'title' => sprintf('BugIssue %02d', $i),
                'status' => $i <= 3 ? 0 : 1,
                'created_at' => now()->subMinutes($i),
            ];
            $posts[] = [
                'id' => $i,
                'company_id' => 5,
                'post_date' => '2026-12-08',
                'post' => sprintf('PostCaption %02d', $i),
                'posting_status' => $i <= 4 ? 1 : 2,
                'status' => 1,
                'created_at' => now()->subMinutes($i),
            ];
        }
        DB::table('users')->insert($users);
        DB::table('bugs')->insert($bugs);
        DB::table('posting_calendars')->insert($posts);

        $empRes = $this->withSession($session)->get(route('employee', ['per_page' => 10, 'page' => 2]));
        $empRes->assertStatus(200);
        $empRes->assertSee('Showing 11 to 13 of 13 entries');

        // Stat cards on Bug & Posting Calendar should reflect ALL 13 records even on page 1 (10 rows)
        $bugRes = $this->withSession($session)->get(route('bug'));
        $bugRes->assertStatus(200);
        $bugRes->assertSee('Showing 1 to 10 of 13 entries');
        $bugRes->assertSee('<strong>13</strong>', false);
        $bugRes->assertSee('<strong>3</strong>', false);

        $pcRes = $this->withSession($session)->get(route('posting_calendars'));
        $pcRes->assertStatus(200);
        $pcRes->assertSee('Showing 1 to 10 of 13 entries');
        $pcRes->assertSee('<strong>13</strong>', false);
        $pcRes->assertSee('<strong>4</strong>', false);
    }
}
