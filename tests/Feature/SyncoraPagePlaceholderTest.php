<?php

namespace Tests\Feature;

use App\Models\Page_placeholder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraPagePlaceholderTest extends TestCase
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

        Schema::create('user_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->string('user_type')->nullable();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->string('project_name')->nullable();
            $table->string('project_type')->default('Project');
            $table->date('start_date')->nullable();
            $table->integer('total_hours')->default(0);
            $table->tinyInteger('is_completed')->default(0);
            $table->tinyInteger('is_completed_init')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('project_users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('project_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    private function superAdminSession(): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 1,
            'pmz_user_first_name' => 'Admin',
        ];
    }

    public function test_helpers_return_empty_safely_when_table_is_missing_and_crud_creates_table(): void
    {
        $this->assertFalse(Schema::hasTable('page_placeholders'));
        $this->assertSame([], get_page_placeholders('project/add'));
        $this->assertSame('Fallback Search', page_placeholder('search', 'Fallback Search', 'project'));

        $session = $this->superAdminSession();

        $listRes = $this->withSession($session)->get(route('page_placeholder'));
        $listRes->assertStatus(200);
        $listRes->assertSee('Page Placeholders');
        $this->assertTrue(Schema::hasTable('page_placeholders'));

        $addRes = $this->withSession($session)->get(route('page_placeholder.add'));
        $addRes->assertStatus(200);
        $addRes->assertSee('Add Page Placeholder');

        $saveRes = $this->withSession($session)->post(route('page_placeholder.save'), [
            'page_name' => 'Project Add',
            'page_url' => 'http://localhost/pmz_laravel_new/project/add?foo=1',
            'field_key' => 'project_name',
            'field_label' => 'Project Name',
            'placeholder_text' => 'Custom Project Name Prompt',
            'status' => 1,
        ]);
        $saveRes->assertRedirect(route('page_placeholder'));

        $this->assertDatabaseHas('page_placeholders', [
            'page_url' => 'project/add',
            'field_key' => 'project_name',
            'placeholder_text' => 'Custom Project Name Prompt',
            'status' => 1,
        ]);

        $record = Page_placeholder::first();

        $editRes = $this->withSession($session)->get(route('page_placeholder.edit', ['id' => $record->id]));
        $editRes->assertStatus(200);
        $editRes->assertSee('Custom Project Name Prompt');

        // Duplicate (same normalized page_url + field_key) is blocked
        $dupRes = $this->withSession($session)->post(route('page_placeholder.save'), [
            'page_name' => 'Duplicate',
            'page_url' => '/project/add/',
            'field_key' => 'project_name',
            'placeholder_text' => 'Another Prompt',
            'status' => 1,
        ]);
        $dupRes->assertStatus(302);
        $this->assertSame(1, Page_placeholder::count());

        $updateRes = $this->withSession($session)->post(route('page_placeholder.update'), [
            'id' => $record->id,
            'page_name' => 'Project Add Updated',
            'page_url' => 'project/add',
            'field_key' => 'project_name',
            'field_label' => 'Project Name',
            'placeholder_text' => 'Updated Project Prompt',
            'status' => 1,
        ]);
        $updateRes->assertRedirect(route('page_placeholder'));
        $this->assertDatabaseHas('page_placeholders', [
            'id' => $record->id,
            'placeholder_text' => 'Updated Project Prompt',
        ]);

        $changeRes = $this->withSession($session)->get(route('page_placeholder.change', ['id' => $record->id]));
        $changeRes->assertRedirect(route('page_placeholder'));
        $this->assertDatabaseHas('page_placeholders', ['id' => $record->id, 'status' => 0]);

        $deleteRes = $this->withSession($session)->get(route('page_placeholder.delete', ['id' => $record->id]));
        $deleteRes->assertRedirect(route('page_placeholder'));
        $this->assertSame(0, Page_placeholder::count());
    }

    public function test_non_super_admin_cannot_access_page_placeholders_admin(): void
    {
        $userSession = [
            'pmz_user_id' => 10,
            'pmz_user_type' => 'user',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 1,
        ];

        $res = $this->withSession($userSession)->get(route('page_placeholder'));
        $res->assertRedirect(route('dashboard.user'));
    }

    public function test_page_placeholders_apply_across_site_layouts_and_pagination_search(): void
    {
        Page_placeholder::ensureTableExists();

        Page_placeholder::create([
            'page_name' => 'Global',
            'page_url' => '*',
            'field_key' => 'search',
            'field_label' => 'Search',
            'placeholder_text' => 'Global Search...',
            'status' => 1,
        ]);

        Page_placeholder::create([
            'page_name' => 'Projects Listing',
            'page_url' => 'project',
            'field_key' => 'search',
            'field_label' => 'Search Projects',
            'placeholder_text' => 'Type project title...',
            'status' => 1,
        ]);

        Page_placeholder::create([
            'page_name' => 'Projects Inactive Override',
            'page_url' => 'project',
            'field_key' => 'search',
            'field_label' => 'Disabled',
            'placeholder_text' => 'Should Not Apply',
            'status' => 0,
        ]);

        Page_placeholder::create([
            'page_name' => 'Super Admin Login',
            'page_url' => 'super_admin',
            'field_key' => 'email',
            'field_label' => 'Admin Email',
            'placeholder_text' => 'Enter super admin email',
            'status' => 1,
        ]);

        $projectRes = $this->withSession($this->superAdminSession())->get('/project');
        $projectRes->assertStatus(200);
        $projectRes->assertSee('placeholder="Type project title..."', false);
        $projectRes->assertSee('window.__pagePlaceholders', false);
        $projectRes->assertDontSee('Should Not Apply');

        $loginRes = $this->get('/super_admin');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('window.__pagePlaceholders', false);
        $loginRes->assertSee('Enter super admin email');
    }

    public function test_parameterized_route_placeholders_match_and_seeder_is_idempotent(): void
    {
        Page_placeholder::ensureTableExists();

        Page_placeholder::create([
            'page_name' => 'Client Password',
            'page_url' => 'client/detail/password/{id}',
            'field_key' => 'otp',
            'field_label' => 'OTP',
            'placeholder_text' => 'Custom OTP Prompt',
            'status' => 1,
        ]);

        $resolved = get_page_placeholders('client/detail/password/42');
        $this->assertSame('Custom OTP Prompt', $resolved['otp'] ?? null);

        Page_placeholder::create([
            'page_name' => 'Projects Listing',
            'page_url' => 'project',
            'field_key' => 'search',
            'field_label' => 'Table Search',
            'placeholder_text' => 'Admin Customized Search',
            'status' => 1,
        ]);

        $seeder = new \Database\Seeders\PagePlaceholderSeeder();
        $seeder->run();

        $this->assertGreaterThan(500, Page_placeholder::count());
        $this->assertDatabaseHas('page_placeholders', [
            'page_url' => 'project',
            'field_key' => 'search',
            'placeholder_text' => 'Admin Customized Search',
        ]);
        $this->assertDatabaseHas('page_placeholders', [
            'page_url' => 'super_admin',
            'field_key' => 'email',
            'placeholder_text' => 'Enter your email',
        ]);
        $this->assertDatabaseHas('page_placeholders', [
            'page_url' => 'branch/add',
            'field_key' => 'social_media_link',
            'placeholder_text' => 'Enter Profile URL / Username / Handle',
        ]);
    }
}
