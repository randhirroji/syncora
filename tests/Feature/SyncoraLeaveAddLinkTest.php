<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraLeaveAddLinkTest extends TestCase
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

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->date('valid_till')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('profile_image')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('parent_id')->default(0);
            $table->string('type')->nullable();
            $table->string('name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_role_assignments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->integer('user_role_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_role_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_role_id')->nullable();
            $table->integer('user_access_id')->nullable();
            $table->tinyInteger('is_list')->default(1);
            $table->tinyInteger('is_add')->default(1);
            $table->tinyInteger('is_edit')->default(1);
            $table->tinyInteger('is_delete')->default(1);
            $table->tinyInteger('is_export')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_leaves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('leave_type')->nullable();
            $table->string('leave_hours')->nullable();
            $table->string('from_time')->nullable();
            $table->string('to_time')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->text('leave_reason')->nullable();
            $table->text('accept_comment')->nullable();
            $table->tinyInteger('status')->default(2);
            $table->timestamps();
        });
    }

    public function test_leave_pending_and_leave_list_add_buttons_link_to_leave_add()
    {
        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $pendingRes = $this->withSession($session)->get(route('leave.pending_list'));
        $pendingRes->assertStatus(200);
        $pendingRes->assertSee('href="' . route('leave.add') . '"', false);
        $pendingRes->assertDontSee('<a href="#" class="btn btn-primary">', false);

        $approvedRes = $this->withSession($session)->get(route('leave.leave_list'));
        $approvedRes->assertStatus(200);
        $approvedRes->assertSee('href="' . route('leave.add') . '"', false);
        $approvedRes->assertDontSee('<a href="#" class="btn btn-primary">', false);

        $addRes = $this->withSession($session)->get(route('leave.add'));
        $addRes->assertStatus(200);
    }

    public function test_leave_add_shows_user_list_for_company_and_hides_it_for_user()
    {
        DB::table('companies')->insert([
            'id' => 5,
            'name' => 'Acme Co',
            'valid_till' => '2030-12-31',
            'status' => 1,
        ]);

        DB::table('users')->insert([
            'id' => 25,
            'company_id' => 5,
            'title' => 'Mr.',
            'first_name' => 'Rohan',
            'last_name' => 'Sharma',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);

        // Logged in as regular user: no user dropdown; saves under session pmz_user_id
        $userSession = [
            'pmz_user_id' => 25,
            'pmz_user_type' => 'user',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
        $userAdd = $this->withSession($userSession)->get(route('leave.add'));
        $userAdd->assertStatus(200);
        $userAdd->assertDontSee('name="user_id"', false);

        $userSave = $this->withSession($userSession)->post(route('leave.save'), [
            'leave_type' => 1,
            'from_date' => '2026-12-11',
            'to_date' => '2026-12-12',
            'leave_reason' => 'Personal leave',
        ]);
        $userSave->assertRedirect(route('leave'));
        $this->assertDatabaseHas('user_leaves', [
            'company_id' => 5,
            'user_id' => 25,
            'leave_reason' => 'Personal leave',
        ]);

        // Logged in as company: user dropdown is shown and selected user_id is saved
        $companySession = [
            'pmz_user_id' => 5,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
        $companyAdd = $this->withSession($companySession)->get(route('leave.add'));
        $companyAdd->assertStatus(200);
        $companyAdd->assertSee('name="user_id"', false);
        $companyAdd->assertSee('Rohan Sharma');

        $companySave = $this->withSession($companySession)->post(route('leave.save'), [
            'user_id' => 25,
            'leave_type' => 1,
            'from_date' => '2026-12-14',
            'to_date' => '2026-12-15',
            'leave_reason' => 'Company submitted leave',
        ]);
        $companySave->assertRedirect(route('leave'));
        $this->assertDatabaseHas('user_leaves', [
            'company_id' => 5,
            'user_id' => 25,
            'leave_reason' => 'Company submitted leave',
        ]);
    }

    public function test_leave_list_filters_by_leave_type_and_month()
    {
        DB::table('users')->insert([
            'id' => 30,
            'company_id' => 5,
            'title' => 'Other',
            'first_name' => 'Dev',
            'last_name' => 'Patel',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);

        DB::table('user_leaves')->insert([
            [
                'id' => 1, 'company_id' => 5, 'user_id' => 30, 'leave_type' => 1,
                'from_date' => '2026-03-10', 'to_date' => '2026-03-11',
                'leave_reason' => 'March Full Leave', 'status' => 1, 'created_at' => now(),
            ],
            [
                'id' => 2, 'company_id' => 5, 'user_id' => 30, 'leave_type' => 2,
                'from_date' => '2026-03-15', 'to_date' => '2026-03-15',
                'leave_reason' => 'March Partial Leave', 'status' => 1, 'created_at' => now(),
            ],
            [
                'id' => 3, 'company_id' => 5, 'user_id' => 30, 'leave_type' => 1,
                'from_date' => '2026-07-08', 'to_date' => '2026-07-09',
                'leave_reason' => 'July Full Leave', 'status' => 0, 'created_at' => now(),
            ],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allRes = $this->withSession($session)->get(route('leave.leave_list'));
        $allRes->assertStatus(200);
        $allRes->assertSee('March Full Leave');
        $allRes->assertSee('March Partial Leave');
        $allRes->assertSee('July Full Leave');
        $allRes->assertSee('Full Day');
        $allRes->assertSee('Partial');
        $allRes->assertSee('December');

        $typeRes = $this->withSession($session)->get(route('leave.leave_list', ['leave_type' => 2]));
        $typeRes->assertStatus(200);
        $typeRes->assertSee('March Partial Leave');
        $typeRes->assertDontSee('March Full Leave');
        $typeRes->assertDontSee('July Full Leave');

        $monthRes = $this->withSession($session)->get(route('leave.leave_list', ['month' => 7]));
        $monthRes->assertStatus(200);
        $monthRes->assertSee('July Full Leave');
        $monthRes->assertDontSee('March Full Leave');
        $monthRes->assertDontSee('March Partial Leave');

        $combinedRes = $this->withSession($session)->get(route('leave.leave_list', ['leave_type' => 1, 'month' => 3]));
        $combinedRes->assertStatus(200);
        $combinedRes->assertSee('March Full Leave');
        $combinedRes->assertDontSee('March Partial Leave');
        $combinedRes->assertDontSee('July Full Leave');
    }

    public function test_leave_pending_filters_by_leave_type()
    {
        DB::table('users')->insert([
            'id' => 31,
            'company_id' => 5,
            'title' => 'Other',
            'first_name' => 'Kiran',
            'last_name' => 'Nair',
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
        ]);

        DB::table('user_leaves')->insert([
            [
                'id' => 10, 'company_id' => 5, 'user_id' => 31, 'leave_type' => 1,
                'from_date' => '2026-04-10', 'to_date' => '2026-04-11',
                'leave_reason' => 'Pending Full Leave', 'status' => 2, 'created_at' => now(),
            ],
            [
                'id' => 11, 'company_id' => 5, 'user_id' => 31, 'leave_type' => 2,
                'from_date' => '2026-04-15', 'to_date' => '2026-04-15',
                'leave_reason' => 'Pending Partial Leave', 'status' => 2, 'created_at' => now(),
            ],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allPending = $this->withSession($session)->get(route('leave.pending_list'));
        $allPending->assertStatus(200);
        $allPending->assertSee('Pending Full Leave');
        $allPending->assertSee('Pending Partial Leave');
        $allPending->assertSee('Full Day');
        $allPending->assertSee('Partial');
        $allPending->assertDontSee('Sick Leave');

        $filteredPending = $this->withSession($session)->get(route('leave.pending_list', ['leave_type' => 2]));
        $filteredPending->assertStatus(200);
        $filteredPending->assertSee('Pending Partial Leave');
        $filteredPending->assertDontSee('Pending Full Leave');
    }

    public function test_pending_leave_list_displays_user_profile_image_and_fallback_avatar(): void
    {
        DB::table('users')->insert([
            [
                'id' => 11,
                'company_id' => 5,
                'title' => 'Mr.',
                'first_name' => 'Dev',
                'last_name' => 'One',
                'profile_image' => 'dev_one.png',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 12,
                'company_id' => 5,
                'title' => 'Ms.',
                'first_name' => 'Dev',
                'last_name' => 'Two',
                'profile_image' => null,
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
        ]);

        DB::table('user_leaves')->insert([
            [
                'company_id' => 5,
                'user_id' => 11,
                'leave_type' => 1,
                'from_date' => '2026-06-01',
                'to_date' => '2026-06-02',
                'leave_reason' => 'With Photo Leave',
                'status' => 2,
                'created_at' => now(),
            ],
            [
                'company_id' => 5,
                'user_id' => 12,
                'leave_type' => 1,
                'from_date' => '2026-06-03',
                'to_date' => '2026-06-04',
                'leave_reason' => 'Fallback Avatar Leave',
                'status' => 2,
                'created_at' => now()->subMinute(),
            ],
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/leave/pending');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('uploads/user_images/thumbnail/dev_one.png', $html);
        $this->assertStringContainsString('alt="Mr. Dev One"', $html);
        $this->assertStringContainsString('image/avatar1.png', $html);
        $this->assertStringContainsString('alt="Ms. Dev Two"', $html);
        $this->assertStringNotContainsString('randomuser.me/api/portraits', $html);
    }

    public function test_leave_edit_uses_financial_year_form_card_design(): void
    {
        DB::table('user_leaves')->insert([
            'id' => 1,
            'company_id' => 5,
            'user_id' => 11,
            'leave_type' => 2,
            'leave_hours' => 4,
            'from_time' => '09:00',
            'to_time' => '13:00',
            'from_date' => '2026-06-10',
            'to_date' => '2026-06-10',
            'leave_reason' => 'Doctor visit',
            'accept_comment' => 'Approved half day',
            'status' => 2,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/leave/edit?id=1');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('class="page-header"', $html);
        $this->assertStringContainsString('Dashboard / Leave / Edit', $html);
        $this->assertStringContainsString('class="company-profile-content"', $html);
        $this->assertStringContainsString('class="s-card form-card"', $html);
        $this->assertStringContainsString('class="form-grid"', $html);
        $this->assertStringContainsString('class="date-input-wrapper"', $html);
        $this->assertStringContainsString('class="status-radio-group"', $html);
        $this->assertStringContainsString('for="status_review"', $html);
        $this->assertStringContainsString('class="company-profile-footer"', $html);
        $this->assertStringContainsString('Your information is secure and encrypted.', $html);
    }
}
