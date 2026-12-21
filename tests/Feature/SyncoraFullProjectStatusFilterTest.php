<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraFullProjectStatusFilterTest extends TestCase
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

        Schema::create('financial_years', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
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

        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->string('user_type')->nullable();
            $table->tinyInteger('is_readed')->default(0);
            $table->timestamps();
        });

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
            $table->string('phone')->nullable();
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

        Schema::create('user_leaves', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('leave_type')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->text('leave_reason')->nullable();
            $table->text('accept_comment')->nullable();
            $table->tinyInteger('status')->default(2);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('type')->nullable();
            $table->integer('type_id')->nullable();
            $table->string('title');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('activity_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('activity_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->tinyInteger('is_completed')->default(0);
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
    }

    private function adminSession(int $userId = 1, string $type = 'super_admin'): array
    {
        return [
            'pmz_user_id' => $userId,
            'pmz_user_type' => $type,
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];
    }

    public function test_standalone_and_joined_views_filter_by_status_without_ambiguity()
    {
        DB::table('companies')->insert(['id' => 5, 'name' => 'Syncora Corp', 'status' => 1]);
        DB::table('users')->insert([
            'id' => 10, 'company_id' => 5, 'title' => 'Other',
            'first_name' => 'QA', 'last_name' => 'Tester', 'status' => 1,
        ]);

        DB::table('financial_years')->insert([
            ['id' => 1, 'company_id' => 5, 'title' => 'FY-Active', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_default' => 1, 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'title' => 'FY-Inactive', 'start_date' => '2025-04-01', 'end_date' => '2026-03-31', 'is_default' => 0, 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('bugs')->insert([
            ['id' => 1, 'company_id' => 5, 'user_id' => 10, 'title' => 'Bug Active One', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'user_id' => 10, 'title' => 'Bug Inactive Two', 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        $fyInactive = $this->withSession($session)->get(route('financial_year', ['status' => '0']));
        $fyInactive->assertStatus(200);
        $fyInactive->assertSee('<td>FY-Inactive</td>', false);
        $fyInactive->assertDontSee('<td>FY-Active</td>', false);

        $bugActive = $this->withSession($session)->get(route('bug', ['status' => '1']));
        $bugActive->assertStatus(200);
        $bugActive->assertSee('Bug Active One');
        $bugActive->assertDontSee('Bug Inactive Two');

        $bugInactive = $this->withSession($session)->get(route('bug', ['status' => '0']));
        $bugInactive->assertStatus(200);
        $bugInactive->assertSee('Bug Inactive Two');
        $bugInactive->assertDontSee('Bug Active One');
    }

    public function test_multi_filter_views_combine_status_with_existing_filters()
    {
        DB::table('vendor_types')->insert([
            ['id' => 1, 'company_id' => 5, 'type_name' => 'Cloud', 'status' => 1],
        ]);
        DB::table('vendors')->insert([
            ['id' => 1, 'company_id' => 5, 'vendor_type_id' => 1, 'name' => 'Vendor Active Cloud', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'vendor_type_id' => 1, 'name' => 'Vendor Inactive Cloud', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('user_roles')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Developer', 'status' => 1],
        ]);
        DB::table('users')->insert([
            ['id' => 21, 'company_id' => 5, 'role_id' => 1, 'first_name' => 'ActiveDev', 'last_name' => 'One', 'is_update' => 1, 'is_verified' => 1, 'status' => 1, 'created_at' => now()],
            ['id' => 22, 'company_id' => 5, 'role_id' => 1, 'first_name' => 'InactiveDev', 'last_name' => 'Two', 'is_update' => 1, 'is_verified' => 1, 'status' => 0, 'created_at' => now()],
        ]);

        $session = $this->adminSession();

        $vendorRes = $this->withSession($session)->get(route('vendors', ['vendor_type_id' => 1, 'status' => '0']));
        $vendorRes->assertStatus(200);
        $vendorRes->assertSee('Vendor Inactive Cloud');
        $vendorRes->assertDontSee('Vendor Active Cloud');
        $vendorRes->assertSee('vendorFilterForm', false);

        $empRes = $this->withSession($session)->get(route('employee', ['role_id' => 1, 'status' => '0']));
        $empRes->assertStatus(200);
        $empRes->assertSee('InactiveDev');
        $empRes->assertDontSee('ActiveDev');
        $empRes->assertSee('employeeFilterForm', false);
    }

    public function test_special_status_views_filter_by_their_own_status_codes()
    {
        DB::table('users')->insert([
            'id' => 40, 'company_id' => 5, 'role_id' => 1, 'title' => 'Other',
            'first_name' => 'Emp', 'last_name' => 'User', 'is_update' => 1,
            'is_verified' => 1, 'status' => 1,
        ]);

        DB::table('user_leaves')->insert([
            ['id' => 1, 'company_id' => 5, 'user_id' => 40, 'leave_reason' => 'Approved Trip', 'from_date' => '2026-06-01', 'to_date' => '2026-06-02', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'user_id' => 40, 'leave_reason' => 'Review Trip', 'from_date' => '2026-06-05', 'to_date' => '2026-06-06', 'status' => 2, 'created_at' => now()],
            ['id' => 3, 'company_id' => 5, 'user_id' => 40, 'leave_reason' => 'Rejected Trip', 'from_date' => '2026-06-08', 'to_date' => '2026-06-09', 'status' => 0, 'created_at' => now()],
        ]);

        DB::table('activities')->insert([
            ['id' => 1, 'company_id' => 5, 'type' => 'OTHER', 'title' => 'Completed Activity', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'type' => 'OTHER', 'title' => 'Pending Activity', 'status' => 1, 'created_at' => now()],
        ]);
        DB::table('activity_users')->insert([
            ['id' => 1, 'activity_id' => 1, 'user_id' => 40, 'is_completed' => 1, 'created_at' => now()],
            ['id' => 2, 'activity_id' => 2, 'user_id' => 40, 'is_completed' => 0, 'created_at' => now()],
        ]);

        $userSession = $this->adminSession(40, 'user');

        $leaveReview = $this->withSession($userSession)->get(route('leave', ['status' => '2']));
        $leaveReview->assertStatus(200);
        $leaveReview->assertSee('Review Trip');
        $leaveReview->assertDontSee('Approved Trip');
        $leaveReview->assertDontSee('Rejected Trip');

        $actPending = $this->withSession($userSession)->get(route('user_activity', ['status' => '0']));
        $actPending->assertStatus(200);
        $actPending->assertSee('Pending Activity');
        $actPending->assertDontSee('Completed Activity');
    }
}
