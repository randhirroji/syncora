<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('page_placeholders')) {
            Schema::create('page_placeholders', function (Blueprint $table) {
                $table->increments('id');
                $table->string('page_name')->nullable();
                $table->string('page_url');
                $table->string('field_key');
                $table->string('field_label')->nullable();
                $table->string('placeholder_text', 500);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();

                $table->index(['page_url', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_placeholders');
    }
};
