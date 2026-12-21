<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraIdeaboxTagTest extends TestCase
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

        Schema::create('ideaboxes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('ideabox_tags')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('ideabox_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    private function companySession(int $companyId = 5): array
    {
        return [
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => $companyId,
        ];
    }

    public function test_ideabox_add_renders_tag_list_container_and_add_tag_modal()
    {
        DB::table('ideabox_tags')->insert([
            'id' => 1,
            'company_id' => 5,
            'name' => 'Growth',
            'status' => 1,
        ]);

        $response = $this->withSession($this->companySession())->get(route('ideabox.add'));

        $response->assertStatus(200);
        $response->assertSee('id="ideabox_tag_list"', false);
        $response->assertSee('id="openModal"', false);
        $response->assertSee('renderIdeaboxTagList', false);
        $response->assertSee(route('ideabox.tag_save'), false);
        $response->assertDontSee("getElementById('client_list')", false);
        $response->assertDontSee('app-modal-item lc-item d-flex', false);
    }

    public function test_ideabox_edit_renders_preselected_tags_and_fixed_tag_modal()
    {
        DB::table('ideabox_tags')->insert([
            'id' => 2,
            'company_id' => 5,
            'name' => 'Automation',
            'status' => 1,
        ]);

        DB::table('ideaboxes')->insert([
            'id' => 10,
            'company_id' => 5,
            'title' => 'Workflow Idea',
            'description' => '<p>Automate tasks</p>',
            'ideabox_tags' => '2',
            'status' => 1,
        ]);

        $response = $this->withSession($this->companySession())->get(route('ideabox.edit', ['id' => 10]));

        $response->assertStatus(200);
        $response->assertSee('id="ideabox_tag_list"', false);
        $response->assertSee('value="2" data-name="Automation"  checked', false);
        $response->assertSee('renderIdeaboxTagList', false);
        $response->assertDontSee("getElementById('client_list')", false);
    }

    public function test_ideabox_tag_save_creates_tag_and_rejects_blank_or_duplicate_names()
    {
        $blank = $this->withSession($this->companySession())
            ->get(route('ideabox.tag_save', ['name' => '   ']));

        $blank->assertStatus(200);
        $blank->assertJson([
            'status' => false,
            'message' => 'Tag name is required.',
        ]);

        $created = $this->withSession($this->companySession())
            ->get(route('ideabox.tag_save', ['name' => '  Product Launch  ']));

        $created->assertStatus(200);
        $created->assertJson([
            'status' => true,
            'latest_data' => [
                'name' => 'Product Launch',
                'company_id' => 5,
            ],
        ]);
        $this->assertDatabaseHas('ideabox_tags', [
            'company_id' => 5,
            'name' => 'Product Launch',
            'status' => 1,
        ]);

        $duplicate = $this->withSession($this->companySession())
            ->get(route('ideabox.tag_save', ['name' => 'Product Launch']));

        $duplicate->assertStatus(200);
        $duplicate->assertJson([
            'status' => false,
            'message' => 'Tag already exist.',
        ]);

        $otherCompany = $this->withSession($this->companySession(9))
            ->get(route('ideabox.tag_save', ['name' => 'Product Launch']));

        $otherCompany->assertStatus(200);
        $otherCompany->assertJson([
            'status' => true,
            'latest_data' => [
                'name' => 'Product Launch',
                'company_id' => 9,
            ],
        ]);
    }
}
