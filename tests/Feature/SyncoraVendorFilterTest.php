<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraVendorFilterTest extends TestCase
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

        Schema::create('vendor_types', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('type_name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('vendor_type_id')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('phone')->nullable();
            $table->integer('alt_country_id')->nullable();
            $table->string('alt_phone')->nullable();
            $table->string('associated_for')->nullable();
            $table->text('notes')->nullable();
            $table->string('assigned_user')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('sortname')->nullable();
            $table->string('phonecode')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function test_vendors_list_filters_by_vendor_type_id_and_populates_counts()
    {
        DB::table('vendor_types')->insert([
            ['id' => 1, 'company_id' => 5, 'type_name' => 'Hardware Supplier', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'type_name' => 'Software Partner', 'status' => 1],
        ]);

        DB::table('vendors')->insert([
            ['id' => 1, 'company_id' => 5, 'vendor_type_id' => 1, 'name' => 'Alpha Hardware', 'phone' => '1112223333', 'email' => 'hw@test.com', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'vendor_type_id' => 2, 'name' => 'Beta Cloud Co', 'phone' => '4445556666', 'email' => 'sw@test.com', 'status' => 1, 'created_at' => now()],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allRes = $this->withSession($session)->get(route('vendors'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Hardware Supplier');
        $allRes->assertSee('Software Partner');
        $allRes->assertSee('Alpha Hardware');
        $allRes->assertSee('Beta Cloud Co');
        $allRes->assertDontSee('Type 1');

        $filteredRes = $this->withSession($session)->get(route('vendors', ['vendor_type_id' => 2]));
        $filteredRes->assertStatus(200);
        $filteredRes->assertSee('Beta Cloud Co');
        $filteredRes->assertDontSee('Alpha Hardware');
    }

    public function test_vendors_add_and_edit_use_country_modal_like_bank_add(): void
    {
        DB::table('vendor_types')->insert([
            'id' => 1,
            'company_id' => 5,
            'type_name' => 'Hardware Supplier',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('countries')->insert([
            ['id' => 1, 'name' => 'India', 'sortname' => 'IN', 'phonecode' => '91', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'name' => 'United States', 'sortname' => 'US', 'phonecode' => '1', 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('vendors')->insert([
            'id' => 10,
            'company_id' => 5,
            'vendor_type_id' => 1,
            'name' => 'Acme Supply',
            'email' => 'acme@test.com',
            'country_id' => 1,
            'phone' => '9876543210',
            'alt_country_id' => 2,
            'alt_phone' => '5551234567',
            'associated_for' => 'IT',
            'notes' => 'Primary vendor',
            'assigned_user' => '',
            'status' => 1,
            'created_at' => now(),
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $addRes = $this->withSession($session)->get('/vendors/add');
        $addRes->assertStatus(200);
        $addHtml = $addRes->getContent();
        $this->assertStringContainsString('id="country_id_div"', $addHtml);
        $this->assertStringContainsString("clickCountry('country_id')", $addHtml);
        $this->assertStringContainsString('id="alt_country_id_div"', $addHtml);
        $this->assertStringContainsString("clickCountry('alt_country_id')", $addHtml);
        $this->assertStringContainsString('id="countryModal"', $addHtml);
        $this->assertStringContainsString('Choose a country from the list', $addHtml);
        $this->assertStringNotContainsString('<select id="country_id"', $addHtml);

        $editRes = $this->withSession($session)->get('/vendors/edit?id=10');
        $editRes->assertStatus(200);
        $editHtml = $editRes->getContent();
        $this->assertStringContainsString('id="country_id_div"', $editHtml);
        $this->assertStringContainsString('India', $editHtml);
        $this->assertStringContainsString('United States', $editHtml);
        $this->assertStringContainsString('id="countryModal"', $editHtml);
        $this->assertStringNotContainsString('<select id="country_id"', $editHtml);
    }
}
