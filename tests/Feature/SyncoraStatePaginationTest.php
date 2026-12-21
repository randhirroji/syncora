<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraStatePaginationTest extends TestCase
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
    }

    private function superAdminSession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_state_list_uses_laravel_pagination_per_page_and_search()
    {
        DB::table('countries')->insert([
            ['id' => 1, 'name' => 'India', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'name' => 'Canada', 'status' => 1, 'created_at' => now()],
        ]);

        $rows = [];
        for ($i = 1; $i <= 25; $i++) {
            $rows[] = [
                'id' => $i,
                'country_id' => $i <= 20 ? 1 : 2,
                'name' => sprintf('TestState %02d', $i),
                'status' => 1,
                'created_at' => now(),
            ];
        }
        DB::table('states')->insert($rows);

        $session = $this->superAdminSession();

        // Page 1 default (10 per page)
        $page1 = $this->withSession($session)->get(route('state'));
        $page1->assertStatus(200);
        $page1->assertDontSee('id="datatablesSimple"', false);
        $page1->assertSee('TestState 01');
        $page1->assertSee('TestState 10');
        $page1->assertDontSee('TestState 11');
        $page1->assertSee('Showing 1 to 10 of 25 entries');
        $page1->assertSee('page=2');

        // Page 2
        $page2 = $this->withSession($session)->get(route('state', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('TestState 11');
        $page2->assertSee('TestState 20');
        $page2->assertDontSee('TestState 01');
        $page2->assertSee('Showing 11 to 20 of 25 entries');

        // Custom per_page=25
        $perPage25 = $this->withSession($session)->get(route('state', ['per_page' => 25]));
        $perPage25->assertStatus(200);
        $perPage25->assertSee('TestState 01');
        $perPage25->assertSee('TestState 25');
        $perPage25->assertSee('Showing 1 to 25 of 25 entries');

        // Search across country/state preserves query string
        $searchRes = $this->withSession($session)->get(route('state', ['search' => 'Canada']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('TestState 21');
        $searchRes->assertSee('TestState 25');
        $searchRes->assertDontSee('TestState 01');
        $searchRes->assertSee('Showing 1 to 5 of 5 entries');
    }
}
