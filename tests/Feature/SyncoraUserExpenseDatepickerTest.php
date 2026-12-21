<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraUserExpenseDatepickerTest extends TestCase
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

        Schema::create('user_expenses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('title');
            $table->string('price')->nullable();
            $table->date('date')->nullable();
            $table->text('description')->nullable();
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

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    private function sessionData(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_user_expense_add_and_edit_pages_initialize_date_datepicker(): void
    {
        $addResponse = $this->withSession($this->sessionData())->get('/user_expense/add');
        $addResponse->assertStatus(200);
        $addHtml = $addResponse->getContent();
        $this->assertStringContainsString('class="date-input-wrapper"', $addHtml);
        $this->assertStringContainsString("$('#date').datepicker(", $addHtml);

        DB::table('user_expenses')->insert([
            'id' => 1,
            'company_id' => 5,
            'user_id' => 1,
            'title' => 'Travel',
            'price' => '150',
            'date' => '2026-06-15',
            'description' => 'Cab fare',
            'status' => 1,
            'created_at' => now(),
        ]);

        $editResponse = $this->withSession($this->sessionData())->get('/user_expense/edit?id=1');
        $editResponse->assertStatus(200);
        $editHtml = $editResponse->getContent();
        $this->assertStringContainsString('class="date-input-wrapper"', $editHtml);
        $this->assertStringContainsString("$('#date').datepicker(", $editHtml);
    }

    public function test_user_expenses_listing_shows_expense_title_separately_from_user_title(): void
    {
        DB::table('users')->insert([
            'id' => 10,
            'company_id' => 5,
            'title' => 'Mr.',
            'first_name' => 'Alex',
            'middle_name' => null,
            'last_name' => 'Dev',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('user_expenses')->insert([
            'id' => 2,
            'company_id' => 5,
            'user_id' => 10,
            'title' => 'Client Dinner',
            'price' => '450',
            'date' => '2026-06-20',
            'description' => 'Dinner bill',
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession($this->sessionData())->get('/user_expenses');

        $response->assertStatus(200);
        $response->assertSee('Client Dinner');
        $response->assertSee('Mr.');
        $response->assertSee('Alex');
        $response->assertDontSee('<td>Mr.</td>', false);
    }
}
