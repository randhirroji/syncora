<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraLeaveSettingTest extends TestCase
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

        Schema::create('company_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('financial_year_id')->nullable();
            $table->tinyInteger('is_sunday_off')->default(0);
            $table->tinyInteger('is_monday_off')->default(0);
            $table->tinyInteger('is_tuesday_off')->default(0);
            $table->tinyInteger('is_wednesday_off')->default(0);
            $table->tinyInteger('is_thursday_off')->default(0);
            $table->tinyInteger('is_friday_off')->default(0);
            $table->tinyInteger('is_saturday_off')->default(0);
            $table->integer('casual_leave')->nullable();
            $table->integer('sick_leave')->nullable();
            $table->integer('work_hour')->nullable();
            $table->string('lunch_start_time', 50)->nullable();
            $table->string('lunch_end_time', 50)->nullable();
            $table->string('tea_start_time', 50)->nullable();
            $table->string('tea_end_time', 50)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function test_leave_setting_renders_time_pickers_and_updates_times()
    {
        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $viewRes = $this->withSession($session)->get(route('leave_setting'));
        $viewRes->assertStatus(200);
        $viewRes->assertSee('time-input-wrapper', false);
        $viewRes->assertSee("openTimePicker('lunch_start_time')", false);
        $viewRes->assertSee("openTimePicker('lunch_end_time')", false);
        $viewRes->assertSee("openTimePicker('tea_start_time')", false);
        $viewRes->assertSee("openTimePicker('tea_end_time')", false);
        $viewRes->assertSee('showPicker', false);

        $updateRes = $this->withSession($session)->post(route('leave_setting.update'), [
            'is_sunday_off' => 1,
            'casual_leave' => 12,
            'sick_leave' => 8,
            'work_hour' => 9,
            'lunch_start_time' => '13:00',
            'lunch_end_time' => '14:00',
            'tea_start_time' => '16:30',
            'tea_end_time' => '16:45',
        ]);
        $updateRes->assertRedirect(route('leave_setting'));

        $this->assertDatabaseHas('company_settings', [
            'company_id' => 5,
            'lunch_start_time' => '13:00',
            'lunch_end_time' => '14:00',
            'tea_start_time' => '16:30',
            'tea_end_time' => '16:45',
        ]);
    }
}
