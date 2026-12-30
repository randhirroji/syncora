<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraBranchPaginationTest extends TestCase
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
            $table->string('phonecode')->nullable();
            $table->string('currency_name')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('alt_country_id')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('person_title')->nullable();
            $table->string('person_first_name')->nullable();
            $table->string('person_middle_name')->nullable();
            $table->string('person_last_name')->nullable();
            $table->integer('person_role')->nullable();
            $table->string('contact')->nullable();
            $table->string('valid_till')->nullable();
            $table->string('alt_email')->nullable();
            $table->string('alt_contact')->nullable();
            $table->string('p_postal_address')->nullable();
            $table->string('p_zip')->nullable();
            $table->string('p_nearest_landmark')->nullable();
            $table->integer('p_country')->nullable();
            $table->integer('p_state')->nullable();
            $table->integer('p_city')->nullable();
            $table->tinyInteger('same_as')->default(0);
            $table->string('c_postal_address')->nullable();
            $table->string('c_zip')->nullable();
            $table->string('c_nearest_landmark')->nullable();
            $table->integer('c_country')->nullable();
            $table->integer('c_state')->nullable();
            $table->integer('c_city')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('business_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('valid_till')->nullable();
            $table->string('email')->nullable();
            $table->string('alt_email')->nullable();
            $table->string('contact')->nullable();
            $table->string('alt_contact')->nullable();
            $table->string('person_title')->nullable();
            $table->string('person_first_name')->nullable();
            $table->string('person_middle_name')->nullable();
            $table->string('person_last_name')->nullable();
            $table->string('date_of_incorporation')->nullable();
            $table->integer('business_type_id')->nullable();
            $table->integer('person_role')->nullable();
            $table->string('website')->nullable();
            $table->string('number_of_employees')->nullable();
            $table->string('industry')->nullable();
            $table->string('facebook_link')->nullable();
            $table->string('linkedin_link')->nullable();
            $table->string('twitter_link')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('alt_country_id')->nullable();
            $table->integer('p_country')->nullable();
            $table->integer('p_state')->nullable();
            $table->integer('p_city')->nullable();
            $table->string('p_postal_address')->nullable();
            $table->string('p_zip')->nullable();
            $table->string('p_nearest_landmark')->nullable();
            $table->integer('c_country')->nullable();
            $table->integer('c_state')->nullable();
            $table->integer('c_city')->nullable();
            $table->string('c_postal_address')->nullable();
            $table->string('c_zip')->nullable();
            $table->string('c_nearest_landmark')->nullable();
            $table->tinyInteger('same_as')->default(0);
            $table->string('pan_card')->nullable();
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_social_media_platforms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->string('social_media_platform_id')->nullable();
            $table->string('platform_name')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
        });

        Schema::create('social_media_platforms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('branch_social_media_platforms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('branch_id');
            $table->string('social_media_platform_id')->nullable();
            $table->string('platform_name')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
        });

        Schema::create('states', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('state_id')->nullable();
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

        Schema::create('company_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->string('user_type')->nullable();
            $table->timestamps();
        });
    }

    public function test_branch_list_uses_laravel_pagination_and_search()
    {
        DB::table('countries')->insert([
            'id' => 1,
            'name' => 'India',
            'currency_name' => 'Indian Rupee',
            'currency_symbol' => 'INR',
            'status' => 1,
        ]);

        for ($i = 1; $i <= 12; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            DB::table('branches')->insert([
                'id' => $i,
                'company_id' => 5,
                'country_id' => 1,
                'name' => 'Branch ' . $num,
                'email' => 'branch' . $num . '@test.com',
                'person_title' => 'Mr.',
                'person_first_name' => 'Lead' . $num,
                'person_last_name' => 'Manager',
                'contact' => '98765432' . $num,
                'status' => 1,
                'created_at' => now()->subDays(15 - $i),
            ]);
        }

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $page1 = $this->withSession($session)->get(route('branch'));
        $page1->assertStatus(200);
        $page1->assertSee('Search branches...');
        $page1->assertSee('laravel-table-toolbar', false);
        $page1->assertSee('Branch 12');
        $page1->assertDontSee('Branch 01');
        $page1->assertDontSee('new simpleDatatables.DataTable', false);

        $page2 = $this->withSession($session)->get(route('branch', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Branch 02');
        $page2->assertSee('Branch 01');
        $page2->assertDontSee('Branch 12');

        $searchRes = $this->withSession($session)->get(route('branch', ['search' => 'Branch 05']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Branch 05');
        $searchRes->assertDontSee('Branch 12');

        $perPageRes = $this->withSession($session)->get(route('branch', ['per_page' => 25]));
        $perPageRes->assertStatus(200);
        $perPageRes->assertSee('Branch 01');
        $perPageRes->assertSee('Branch 12');
    }

    public function test_branch_list_filters_by_status_dropdown()
    {
        DB::table('countries')->insert([
            'id' => 1,
            'name' => 'India',
            'currency_name' => 'Indian Rupee',
            'currency_symbol' => 'INR',
            'status' => 1,
        ]);

        DB::table('branches')->insert([
            [
                'id' => 1, 'company_id' => 5, 'country_id' => 1,
                'name' => 'Active Kolkata', 'email' => 'active@test.com',
                'status' => 1, 'created_at' => now(),
            ],
            [
                'id' => 2, 'company_id' => 5, 'country_id' => 1,
                'name' => 'Inactive Delhi', 'email' => 'inactive@test.com',
                'status' => 0, 'created_at' => now(),
            ],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $allRes = $this->withSession($session)->get(route('branch'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Active Kolkata');
        $allRes->assertSee('Inactive Delhi');
        $allRes->assertSee('filterBranchByStatus', false);

        $activeRes = $this->withSession($session)->get(route('branch', ['status' => '1']));
        $activeRes->assertStatus(200);
        $activeRes->assertSee('Active Kolkata');
        $activeRes->assertDontSee('Inactive Delhi');

        $inactiveRes = $this->withSession($session)->get(route('branch', ['status' => '0']));
        $inactiveRes->assertStatus(200);
        $inactiveRes->assertSee('Inactive Delhi');
        $inactiveRes->assertDontSee('Active Kolkata');
    }

    public function test_branch_add_and_edit_do_not_require_https_for_social_media_links()
    {
        DB::table('companies')->insert([
            'id' => 5,
            'name' => 'Acme HQ',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('social_media_platforms')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Instagram',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('branches')->insert([
            'id' => 10,
            'company_id' => 5,
            'country_id' => 1,
            'name' => 'HQ Branch',
            'email' => 'hq@test.com',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('branch_social_media_platforms')->insert([
            'id' => 1,
            'branch_id' => 10,
            'social_media_platform_id' => '1',
            'platform_name' => '',
            'link' => '@hqbranch',
            'created_at' => now(),
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $addRes = $this->withSession($session)->get('/branch/add');
        $addRes->assertStatus(200);
        $addHtml = $addRes->getContent();
        $this->assertStringContainsString('Enter Profile URL / Username / Handle', $addHtml);
        $this->assertStringNotContainsString('/^https?:\\/\\/.+/i', $addHtml);

        $editRes = $this->withSession($session)->get('/branch/edit?id=10');
        $editRes->assertStatus(200);
        $editHtml = $editRes->getContent();
        $this->assertStringContainsString('Enter Profile URL / Username / Handle', $editHtml);
        $this->assertStringContainsString('@hqbranch', $editHtml);
        $this->assertStringNotContainsString('/^https?:\\/\\/.+/i', $editHtml);
    }

    public function test_company_branch_add_and_edit_match_branch_social_media_behavior()
    {
        DB::table('companies')->insert([
            'id' => 5,
            'name' => 'Acme HQ',
            'date_of_incorporation' => '2020-01-01',
            'pan_card' => 'pan.pdf',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('social_media_platforms')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Instagram',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('branches')->insert([
            'id' => 15,
            'company_id' => 5,
            'country_id' => 1,
            'name' => 'Company Branch',
            'email' => 'cbranch@test.com',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('branch_social_media_platforms')->insert([
            'id' => 2,
            'branch_id' => 15,
            'social_media_platform_id' => '1',
            'platform_name' => '',
            'link' => '@companybranch',
            'created_at' => now(),
        ]);

        $session = [
            'pmz_user_id' => 5,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ];

        $addRes = $this->withSession($session)->get('/company/branch/add');
        $addRes->assertStatus(200);
        $addHtml = $addRes->getContent();
        $this->assertStringContainsString('Enter Profile URL / Username / Handle', $addHtml);
        $this->assertStringContainsString('validateSocialMedia()', $addHtml);
        $this->assertStringContainsString('var indexM = 1;', $addHtml);
        $this->assertStringNotContainsString('placeholder="https://"', $addHtml);

        $saveRes = $this->withSession($session)->post('/company/branch/save', [
            'name' => 'Saved Branch',
            'email' => 'saved@test.com',
            'social_media_id' => ['Other', '1'],
            'social_media_name' => ['Threads', ''],
            'social_media_link' => ['@saved_threads', '@saved_ig'],
        ]);
        $saveRes->assertRedirect(route('company.branch'));

        $savedBranchId = DB::table('branches')->where('email', 'saved@test.com')->value('id');
        $this->assertDatabaseHas('branch_social_media_platforms', [
            'branch_id' => $savedBranchId,
            'social_media_platform_id' => 'Other',
            'platform_name' => 'Threads',
            'link' => '@saved_threads',
        ]);
        $this->assertDatabaseHas('branch_social_media_platforms', [
            'branch_id' => $savedBranchId,
            'social_media_platform_id' => '1',
            'platform_name' => null,
            'link' => '@saved_ig',
        ]);

        $editRes = $this->withSession($session)->get('/company/branch/edit?id=15');
        $editRes->assertStatus(200);
        $editHtml = $editRes->getContent();
        $this->assertStringContainsString('Enter Profile URL / Username / Handle', $editHtml);
        $this->assertStringContainsString('validateSocialMedia()', $editHtml);
        $this->assertStringContainsString('@companybranch', $editHtml);
        $this->assertStringNotContainsString('placeholder="https://"', $editHtml);
    }

    public function test_company_identification_view_and_branch_view_display_social_media()
    {
        DB::table('countries')->insert([
            'id' => 1,
            'name' => 'India',
            'currency_name' => 'Indian Rupee',
            'currency_symbol' => 'INR',
            'status' => 1,
        ]);

        DB::table('business_types')->insert([
            'id' => 1,
            'name' => 'IT Services',
            'status' => 1,
        ]);

        DB::table('companies')->insert([
            'id' => 9,
            'name' => 'Beta Corp',
            'date_of_incorporation' => '2021-03-10',
            'business_type_id' => 1,
            'website' => 'https://betacorp.example',
            'number_of_employees' => '25',
            'industry' => 'Software',
            'p_country' => 1,
            'c_country' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('social_media_platforms')->insert([
            'id' => 1,
            'company_id' => 9,
            'name' => 'Instagram',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('company_social_media_platforms')->insert([
            [
                'company_id' => 9,
                'social_media_platform_id' => '1',
                'platform_name' => '',
                'link' => '@betacorp_ig',
                'created_at' => now(),
            ],
            [
                'company_id' => 9,
                'social_media_platform_id' => 'Other',
                'platform_name' => 'Threads',
                'link' => 'https://threads.net/@betacorp',
                'created_at' => now(),
            ],
        ]);

        DB::table('branches')->insert([
            'id' => 7,
            'company_id' => 9,
            'country_id' => 1,
            'name' => 'Mumbai Branch',
            'email' => 'mumbai@betacorp.example',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('branch_social_media_platforms')->insert([
            [
                'branch_id' => 7,
                'social_media_platform_id' => '1',
                'platform_name' => '',
                'link' => '@mumbaibranch',
                'created_at' => now(),
            ],
            [
                'branch_id' => 7,
                'social_media_platform_id' => 'Other',
                'platform_name' => 'X / Twitter',
                'link' => 'https://x.com/mumbaibranch',
                'created_at' => now(),
            ],
        ]);

        $session = [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 9,
        ];

        $companyView = $this->withSession($session)->get('/companies/view?id=9&type=identification');
        $companyView->assertStatus(200);
        $companyView->assertSee('<h3>Social Media</h3>', false);
        $companyView->assertSee('Instagram');
        $companyView->assertSee('@betacorp_ig');
        $companyView->assertSee('Threads');
        $companyView->assertSee('href="https://threads.net/@betacorp"', false);
        $companyView->assertSee('Software');

        $companyOfficialView = $this->withSession($session)->get('/companies/view?id=9&type=official');
        $companyOfficialView->assertStatus(200);
        $companyOfficialView->assertSee('Official Information');
        $companyOfficialView->assertSee('<div class="form-merge">', false);
        $companyOfficialView->assertDontSee('col-md-3 custom-col', false);
        $companyOfficialView->assertSee('IT Services');
        $companyOfficialView->assertSee('CMP-0009');
        $companyOfficialView->assertSee('Company Type');
        $companyOfficialView->assertSee('Industry');
        $companyOfficialView->assertSee('Employees');
        $companyOfficialView->assertSee('Verified');

        $branchView = $this->withSession($session)->get('/branch/view?id=7');
        $branchView->assertStatus(200);
        $branchView->assertSee('<h3>Social Media</h3>', false);
        $branchView->assertSee('Instagram');
        $branchView->assertSee('@mumbaibranch');
        $branchView->assertSee('X / Twitter');
        $branchView->assertSee('href="https://x.com/mumbaibranch"', false);
        $branchView->assertDontSee('Edit Branch');
        $branchView->assertSee('href="' . route('branch') . '"', false);
        $branchView->assertSee('Cancel');
    }
}
