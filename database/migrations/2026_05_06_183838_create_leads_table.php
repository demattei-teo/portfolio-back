<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->enum('service', ['necesito una pagina web', 'tengo una idea', 'necesito un sistema']);
            $table->string('email');
            $table->string('description');
            $table->string('detail_idea')->nullable();
            $table->string('phone');
            $table->string('detail_system')->nullable();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
