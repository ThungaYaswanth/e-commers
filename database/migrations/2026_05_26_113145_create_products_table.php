<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('name');

            $table->string('slug')->unique();

            $table->string('thumbnail')->nullable();

            $table->text('gallery')->nullable();

            $table->decimal('sale_price', 10, 2);

            $table->decimal('original_price', 10, 2);

            $table->string('color')->nullable();

            $table->string('weight')->nullable();

            $table->integer('stock')->default(0)->after('weight');

            $table->longText('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};
