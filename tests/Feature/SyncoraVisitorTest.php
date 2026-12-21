<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraVisitorTest extends TestCase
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
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_visitors', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->string('title', 50);
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('company_mobile', 20);
            $table->string('company_email')->nullable();
            $table->string('company_name')->nullable();
            $table->string('address')->nullable();
            $table->string('photo')->nullable();
            $table->date('visit_date')->nullable();
            $table->string('check_in', 20)->nullable();
            $table->string('check_out', 20)->nullable();
            $table->string('purpose')->nullable();
            $table->string('vehicle_number', 50)->nullable();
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

    public function test_visitor_add_save_edit_and_update_work_properly()
    {
        $session = $this->companySession();

        $addRes = $this->withSession($session)->get(route('visitor.add'));
        $addRes->assertStatus(200);
        $addRes->assertSee('id="visit_date" type="text"', false);
        $addRes->assertSee("$('#visit_date').datepicker(", false);
        $addRes->assertSee('id="company_email" type="email"', false);
        $addRes->assertSee('id="address" type="text"', false);
        $addRes->assertSee('name="vehicle_number"', false);
        $addRes->assertDontSee('type="visit_date"', false);
        $addRes->assertDontSee('type="company_email"', false);
        $addRes->assertDontSee('type="check_in"', false);
        $addRes->assertDontSee('type="check_out"', false);

        // Save with empty mobile (ensure NOT NULL column fallback doesn't fail)
        $saveRes = $this->withSession($session)->post(route('visitor.save'), [
            'title' => 'Mr',
            'first_name' => 'John',
            'middle_name' => '',
            'last_name' => 'Doe',
            'company_name' => 'Acme',
            'company_mobile' => '',
            'company_email' => 'john@acme.test',
            'address' => 'Street 1',
            'visit_date' => '2026-12-08',
            'check_in' => '10:00',
            'check_out' => '11:30',
            'vehicle_number' => 'WB01AB1234',
            'purpose' => 'Demo meeting',
            'status' => 1,
        ]);
        $saveRes->assertRedirect(route('visitor'));

        $visitor = DB::table('company_visitors')->first();
        $this->assertNotNull($visitor);
        $this->assertSame('2026-12-08', $visitor->visit_date);
        $this->assertSame('WB01AB1234', $visitor->vehicle_number);
        $this->assertSame('', $visitor->company_mobile);

        $editRes = $this->withSession($session)->get(route('visitor.edit', ['id' => $visitor->id]));
        $editRes->assertStatus(200);
        $editRes->assertSee('id="visit_date" type="text"', false);
        $editRes->assertSee("$('#visit_date').datepicker(", false);
        $editRes->assertSee('value="2026-12-08"', false);
        $editRes->assertSee('value="WB01AB1234"', false);
        $editRes->assertDontSee('type="visit_date"', false);
        $editRes->assertDontSee('type="company_email"', false);

        $updateRes = $this->withSession($session)->post(route('visitor.update'), [
            'id' => $visitor->id,
            'title' => 'Mr',
            'first_name' => 'John',
            'last_name' => 'Smith',
            'company_mobile' => '9876543210',
            'visit_date' => '2026-12-09',
            'check_in' => '12:00',
            'check_out' => '13:00',
            'vehicle_number' => 'WB02CD5678',
            'purpose' => 'Follow up',
            'status' => 1,
        ]);
        $updateRes->assertRedirect(route('visitor'));

        $updated = DB::table('company_visitors')->where('id', $visitor->id)->first();
        $this->assertSame('2026-12-09', $updated->visit_date);
        $this->assertSame('WB02CD5678', $updated->vehicle_number);
        $this->assertSame('Smith', $updated->last_name);

        // Invalid edit ID redirects cleanly instead of crashing
        $missingRes = $this->withSession($session)->get(route('visitor.edit', ['id' => 9999]));
        $missingRes->assertRedirect(route('visitor'));
    }
}
