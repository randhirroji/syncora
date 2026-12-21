<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraBusinessDocumentTest extends TestCase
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

        Schema::create('business_document_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('business_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('category_ids')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('link')->nullable();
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

    public function test_business_document_add_page_loads_with_categories_and_valid_js()
    {
        DB::table('business_document_categories')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Compliance', 'status' => 1],
            ['id' => 2, 'company_id' => null, 'name' => 'Global Policy', 'status' => 1],
        ]);

        // Test both company session and super_admin session without company_id
        $response = $this->withSession([
            'pmz_user_id' => 1,
            'pmz_user_type' => 'super_admin',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => '',
        ])->get(route('business_document.add'));

        $response->assertStatus(200);
        $response->assertSee('Global Policy');
        $response->assertSee('var company_id = null;', false);
        $response->assertDontSee('var company_id = ;', false);
    }

    public function test_business_document_save_handles_empty_and_selected_categories()
    {
        $responseEmpty = $this->withSession($this->companySession())
            ->post(route('business_document.save'), [
                'title' => 'Doc Without Category',
                'link' => 'https://example.com/doc1',
                'description' => 'Desc 1',
                'status' => 1,
            ]);

        $responseEmpty->assertRedirect(route('business_document'));
        $this->assertDatabaseHas('business_documents', [
            'title' => 'Doc Without Category',
            'category_ids' => '',
        ]);

        $responseWithCats = $this->withSession($this->companySession())
            ->post(route('business_document.save'), [
                'title' => 'Doc With Categories',
                'link' => 'https://example.com/doc2',
                'categorys' => [1, 2],
                'description' => 'Desc 2',
                'status' => 1,
            ]);

        $responseWithCats->assertRedirect(route('business_document'));
        $this->assertDatabaseHas('business_documents', [
            'title' => 'Doc With Categories',
            'category_ids' => '1,2',
        ]);
    }

    public function test_api_business_document_category_add_creates_and_returns_categories()
    {
        $response = $this->withSession($this->companySession())
            ->post(route('api.business_document_category.add'), [
                'name' => 'Legal Contracts',
                'company_id' => 5,
            ]);

        $response->assertStatus(200);
        $payload = json_decode($response->getContent(), true);
        $this->assertEquals(200, $payload['status']);
        $this->assertEquals('Legal Contracts', $payload['latest_data']['name']);
        $this->assertDatabaseHas('business_document_categories', [
            'name' => 'Legal Contracts',
            'company_id' => 5,
        ]);
    }

    public function test_business_document_list_filters_by_category_id()
    {
        DB::table('business_document_categories')->insert([
            ['id' => 1, 'company_id' => 5, 'name' => 'Compliance', 'status' => 1],
            ['id' => 2, 'company_id' => 5, 'name' => 'HR Policy', 'status' => 1],
            ['id' => 11, 'company_id' => 5, 'name' => 'Tax Records', 'status' => 1],
        ]);

        DB::table('business_documents')->insert([
            ['id' => 1, 'company_id' => 5, 'category_ids' => '1,2', 'title' => 'Compliance & HR Doc', 'status' => 1, 'created_at' => now()],
            ['id' => 2, 'company_id' => 5, 'category_ids' => '11', 'title' => 'Tax Only Doc', 'status' => 1, 'created_at' => now()],
        ]);

        $session = $this->companySession();

        $allRes = $this->withSession($session)->get(route('business_document'));
        $allRes->assertStatus(200);
        $allRes->assertSee('Compliance');
        $allRes->assertSee('HR Policy');
        $allRes->assertSee('Compliance &amp; HR Doc', false);
        $allRes->assertSee('Tax Only Doc');

        $filteredRes = $this->withSession($session)->get(route('business_document', ['category_id' => 1]));
        $filteredRes->assertStatus(200);
        $filteredRes->assertSee('Compliance &amp; HR Doc', false);
        $filteredRes->assertDontSee('Tax Only Doc');
    }
}
