<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraEmployeeFilterTest extends TestCase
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

    private function seedRolesAndUsers(): void
    {
        DB::table('user_roles')->insert([
            ['id' => 1, 'name' => 'Developer Role', 'company_id' => 5, 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'name' => 'Manager Role', 'company_id' => 5, 'status' => 1, 'created_at' => now()],
        ]);

        DB::table('users')->insert([
            [
                'id' => 101,
                'company_id' => 5,
                'role_id' => 1,
                'title' => 'Mr.',
                'first_name' => 'VerifiedDev',
                'last_name' => 'User',
                'email' => 'verified.dev@example.com',
                'emp_id' => 'EMP-101',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 102,
                'company_id' => 5,
                'role_id' => 2,
                'title' => 'Ms.',
                'first_name' => 'VerifiedMgr',
                'last_name' => 'User',
                'email' => 'verified.mgr@example.com',
                'emp_id' => 'EMP-102',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 103,
                'company_id' => 5,
                'role_id' => 1,
                'title' => 'Mr.',
                'first_name' => 'UnverifiedDev',
                'last_name' => 'User',
                'email' => 'unverified.dev@example.com',
                'emp_id' => 'EMP-103',
                'is_update' => 1,
                'is_verified' => 0,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 104,
                'company_id' => 5,
                'role_id' => 2,
                'title' => 'Mr.',
                'first_name' => 'PendingMgr',
                'last_name' => 'User',
                'email' => 'pending.mgr@example.com',
                'emp_id' => 'EMP-104',
                'is_update' => 0,
                'is_verified' => 0,
                'status' => 1,
                'created_at' => now(),
            ],
            [
                'id' => 105,
                'company_id' => 5,
                'role_id' => 1,
                'title' => 'Mr.',
                'first_name' => 'OldVerifiedDev',
                'last_name' => 'User',
                'email' => 'old.verified@example.com',
                'emp_id' => 'EMP-105',
                'is_update' => 1,
                'is_verified' => 1,
                'status' => 2,
                'created_at' => now(),
            ],
            [
                'id' => 106,
                'company_id' => 5,
                'role_id' => 2,
                'title' => 'Ms.',
                'first_name' => 'OldUnverifiedMgr',
                'last_name' => 'User',
                'email' => 'old.unverified@example.com',
                'emp_id' => 'EMP-106',
                'is_update' => 1,
                'is_verified' => 0,
                'status' => 2,
                'created_at' => now(),
            ],
        ]);
    }

    public function test_employee_list_filters_by_role_and_verified()
    {
        $this->seedRolesAndUsers();
        $session = $this->companySession();

        // Default: verified active/inactive updated employees (is_verified = 1)
        $defaultRes = $this->withSession($session)->get(route('employee'));
        $defaultRes->assertStatus(200);
        $defaultRes->assertSee('Developer Role');
        $defaultRes->assertSee('Manager Role');
        $defaultRes->assertSee('VerifiedDev');
        $defaultRes->assertSee('VerifiedMgr');
        $defaultRes->assertDontSee('UnverifiedDev');

        // Filter by role_id = 1 with default verified = 1
        $roleRes = $this->withSession($session)->get(route('employee', ['role_id' => 1]));
        $roleRes->assertStatus(200);
        $roleRes->assertSee('VerifiedDev');
        $roleRes->assertDontSee('VerifiedMgr');
        $roleRes->assertDontSee('UnverifiedDev');

        // Filter by is_verified = 0
        $unverifiedRes = $this->withSession($session)->get(route('employee', ['is_verified' => '0']));
        $unverifiedRes->assertStatus(200);
        $unverifiedRes->assertSee('UnverifiedDev');
        $unverifiedRes->assertDontSee('VerifiedDev');

        // Filter by is_verified = all and role_id = 1
        $allDevRes = $this->withSession($session)->get(route('employee', ['is_verified' => 'all', 'role_id' => 1]));
        $allDevRes->assertStatus(200);
        $allDevRes->assertSee('VerifiedDev');
        $allDevRes->assertSee('UnverifiedDev');
        $allDevRes->assertDontSee('VerifiedMgr');
    }

    public function test_employee_old_pending_and_not_verified_filter_correctly()
    {
        $this->seedRolesAndUsers();
        $session = $this->companySession();

        // Old employees: default shows both verified and unverified
        $oldAll = $this->withSession($session)->get(route('employee.old'));
        $oldAll->assertStatus(200);
        $oldAll->assertSee('OldVerifiedDev');
        $oldAll->assertSee('OldUnverifiedMgr');

        // Old employees filtered by role_id = 2 and is_verified = 0
        $oldFiltered = $this->withSession($session)->get(route('employee.old', ['role_id' => 2, 'is_verified' => '0']));
        $oldFiltered->assertStatus(200);
        $oldFiltered->assertSee('OldUnverifiedMgr');
        $oldFiltered->assertDontSee('OldVerifiedDev');

        // Pending employees filtered by role_id
        $pendingMatch = $this->withSession($session)->get(route('employee.pending', ['role_id' => 2]));
        $pendingMatch->assertStatus(200);
        $pendingMatch->assertSee('PendingMgr');

        $pendingNoMatch = $this->withSession($session)->get(route('employee.pending', ['role_id' => 1]));
        $pendingNoMatch->assertStatus(200);
        $pendingNoMatch->assertDontSee('PendingMgr');

        // Not verified employees filtered by role_id
        $notVerifiedMatch = $this->withSession($session)->get(route('employee.not_verified', ['role_id' => 1]));
        $notVerifiedMatch->assertStatus(200);
        $notVerifiedMatch->assertSee('UnverifiedDev');

        $notVerifiedNoMatch = $this->withSession($session)->get(route('employee.not_verified', ['role_id' => 2]));
        $notVerifiedNoMatch->assertStatus(200);
        $notVerifiedNoMatch->assertDontSee('UnverifiedDev');
    }
}
