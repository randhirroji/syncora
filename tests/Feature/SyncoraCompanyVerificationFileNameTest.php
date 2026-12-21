<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SyncoraCompanyVerificationFileNameTest extends TestCase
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
            $table->string('pan_card')->nullable();
            $table->string('pan_card_file')->nullable();
            $table->string('gstin_no')->nullable();
            $table->string('gstin_no_file')->nullable();
            $table->string('licence_no')->nullable();
            $table->string('licence_no_file')->nullable();
            $table->date('date_of_incorporation')->nullable();
            $table->integer('business_type_id')->nullable();
            $table->string('website')->nullable();
            $table->integer('number_of_employees')->nullable();
            $table->string('industry')->nullable();
            $table->integer('p_country')->nullable();
            $table->integer('p_state')->nullable();
            $table->integer('p_city')->nullable();
            $table->string('p_postal_address')->nullable();
            $table->string('p_zip')->nullable();
            $table->string('p_nearest_landmark')->nullable();
            $table->tinyInteger('same_as')->default(0);
            $table->integer('c_country')->nullable();
            $table->integer('c_state')->nullable();
            $table->integer('c_city')->nullable();
            $table->string('c_postal_address')->nullable();
            $table->string('c_zip')->nullable();
            $table->string('c_nearest_landmark')->nullable();
            $table->tinyInteger('is_update')->default(1);
            $table->tinyInteger('is_verified')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('company_communications', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->tinyInteger('is_readed')->default(0);
            $table->timestamps();
        });

        Schema::create('business_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('sortname')->nullable();
            $table->tinyInteger('status')->default(1);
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

        Schema::create('social_media_platforms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name');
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

        Schema::create('branches', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
        });
    }

    public function test_company_verification_shows_saved_and_selected_file_names(): void
    {
        DB::table('companies')->insert([
            'id' => 5,
            'name' => 'Acme Corp',
            'valid_till' => now()->addYear()->toDateString(),
            'pan_card' => 'ABCDE1234F',
            'pan_card_file' => 'pan_doc_123.pdf',
            'gstin_no' => '24ABCDE1234F1Z5',
            'gstin_no_file' => 'gstin_doc_456.pdf',
            'licence_no' => 'LIC-999',
            'licence_no_file' => null,
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 5,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 5,
        ])->get('/company/verification');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="pan_card_file_name"', $html);
        $this->assertStringContainsString('pan_doc_123.pdf', $html);
        $this->assertStringContainsString('id="gstin_no_file_name"', $html);
        $this->assertStringContainsString('gstin_doc_456.pdf', $html);
        $this->assertStringContainsString('id="licence_no_file_name"', $html);
        $this->assertStringContainsString('flex-direction: column; align-items: flex-start;', $html);
        $this->assertStringContainsString('this.files[0].name', $html);
    }

    public function test_company_identification_does_not_require_https_for_social_media_profile_handle(): void
    {
        DB::table('companies')->insert([
            'id' => 6,
            'name' => 'Beta Corp',
            'valid_till' => now()->addYear()->toDateString(),
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('social_media_platforms')->insert([
            'id' => 1,
            'name' => 'Instagram',
            'status' => 1,
            'created_at' => now(),
        ]);

        DB::table('company_social_media_platforms')->insert([
            'id' => 1,
            'company_id' => 6,
            'social_media_platform_id' => '1',
            'platform_name' => '',
            'link' => '@betacorp',
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 6,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 6,
        ])->get('/company/identification');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('Enter Profile URL / Username / Handle', $html);
        $this->assertStringContainsString('@betacorp', $html);
        $this->assertStringContainsString('var indexM = 1;', $html);
        $this->assertStringNotContainsString('/^https?:\\/\\/.+/i', $html);

        // Save mixed rows (Other followed by standard platform) and confirm platform_name does not leak
        $postRes = $this->withSession([
            'pmz_user_id' => 6,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 6,
        ])->post('/update-company-profile-identification', [
            'date_of_incorporation' => '2024-01-15',
            'same_as' => '1',
            'social_media_id' => ['Other', '1'],
            'social_media_name' => ['Threads', ''],
            'social_media_link' => ['@betacorp_threads', '@betacorp_ig'],
        ]);

        $postRes->assertRedirect(route('company.verification'));

        $rows = DB::table('company_social_media_platforms')
            ->where('company_id', 6)
            ->orderBy('id')
            ->get();
        $this->assertCount(2, $rows);
        $this->assertSame('Other', $rows[0]->social_media_platform_id);
        $this->assertSame('Threads', $rows[0]->platform_name);
        $this->assertSame('@betacorp_threads', $rows[0]->link);
        $this->assertSame('1', $rows[1]->social_media_platform_id);
        $this->assertSame('', $rows[1]->platform_name);
        $this->assertSame('@betacorp_ig', $rows[1]->link);
    }

    public function test_company_identification_empty_social_media_renders_row_0_with_index_1(): void
    {
        DB::table('companies')->insert([
            'id' => 7,
            'name' => 'Gamma Corp',
            'valid_till' => now()->addYear()->toDateString(),
            'is_update' => 1,
            'is_verified' => 1,
            'status' => 1,
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'pmz_user_id' => 7,
            'pmz_user_type' => 'company',
            'pmz_user_is_update' => 1,
            'pmz_user_is_verified' => 1,
            'pmz_user_company_id' => 7,
        ])->get('/company/identification');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="social_media_link_0"', $html);
        $this->assertStringContainsString('var indexM = 1;', $html);
        $this->assertStringNotContainsString('placeholder="https://"', $html);
    }
}
