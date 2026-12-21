<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraServiceFilterTest extends TestCase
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

        Schema::create('service_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('key_name')->nullable();
            $table->string('other_name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('service_type_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function test_service_list_filters_by_service_type_id()
    {
        DB::table('service_types')->insert([
            ['id' => 1, 'name' => 'Cloud Hosting', 'status' => 1],
            ['id' => 2, 'name' => 'Web Development', 'status' => 1],
        ]);

        DB::table('services')->insert([
            ['id' => 1, 'company_id' => 5, 'service_type_id' => 1, 'name' => 'AWS Hosting Plan', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'service_type_id' => 2, 'name' => 'Laravel Portal Build', 'status' => 1, 'created_at' => now()],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allRes = $this->withSession($session)->get(route('service'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Cloud Hosting');
        $allRes->assertSee('Web Development');
        $allRes->assertSee('AWS Hosting Plan');
        $allRes->assertSee('Laravel Portal Build');

        $filteredRes = $this->withSession($session)->get(route('service', ['service_type_id' => 2]));
        $filteredRes->assertStatus(200);
        $filteredRes->assertSee('Laravel Portal Build');
        $filteredRes->assertDontSee('AWS Hosting Plan');
    }
}
