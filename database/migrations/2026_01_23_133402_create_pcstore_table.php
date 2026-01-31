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
        Schema::create('pcstore', function (Blueprint $table) {
            $table->id('pc_id'); // primary key id
            $table->string('pc_name',50);
            $table->integer('pc_qty');
            $table->decimal('pc_price',10,2);
            $table->text('pc_images')->nullable();
            $table->timestamps(); // create_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pcstore');
    }
};
