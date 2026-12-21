<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraNotificationFilterTest extends TestCase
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

        Schema::create('notification_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('notification_type_id')->nullable();
            $table->string('name');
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
    }

    public function test_notification_list_filters_by_notification_type_id_and_status(): void
    {
        DB::table('notification_types')->insert([
            ['id' => 1, 'name' => 'Email Alert', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'name' => 'Push Alert', 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('notifications')->insert([
            ['id' => 1, 'company_id' => 5, 'notification_type_id' => 1, 'name' => 'Welcome Email', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'notification_type_id' => 1, 'name' => 'Disabled Email', 'status' => 0, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'notification_type_id' => 2, 'name' => 'Task Push', 'status' => 1, 'created_at' => now()],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allRes = $this->withSession($session)->get('/notification');
        $allRes->assertStatus(200);
        $allRes->assertSee('Email Alert');
        $allRes->assertSee('Push Alert');
        $allRes->assertSee('Welcome Email');
        $allRes->assertSee('Task Push');
        $allRes->assertSee("filterByNotificationType('1')", false);

        $filteredType = $this->withSession($session)->get('/notification?notification_type_id=1');
        $filteredType->assertStatus(200);
        $filteredType->assertSee('Welcome Email');
        $filteredType->assertSee('Disabled Email');
        $filteredType->assertDontSee('Task Push');

        $filteredBoth = $this->withSession($session)->get('/notification?notification_type_id=1&status=1');
        $filteredBoth->assertStatus(200);
        $filteredBoth->assertSee('Welcome Email');
        $filteredBoth->assertDontSee('Disabled Email');
        $filteredBoth->assertDontSee('Task Push');
    }
}
