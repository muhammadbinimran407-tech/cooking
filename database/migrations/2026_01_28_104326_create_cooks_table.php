<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Cook;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cooks', function (Blueprint $table) {
            $table->id();
            $table->string('name');      
    $table->string('slug')->unique();
    $table->string('specialty');
    $table->text('bio');
    $table->string('email');
    $table->string('image_url')->nullable();
    $table->string('description')->nullable();
    $table->string('Category')->nullable();
    $table->string('ingredients');
    $table->decimal('price', 8, 2);
    $table->boolean('available')->default(true);
    $table->string('cover_image')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooks');
    }
};
