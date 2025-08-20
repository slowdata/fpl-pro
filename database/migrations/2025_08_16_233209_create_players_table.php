<?php

use App\Enums\PlayerPosition;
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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('fpl_id')->unique();
            $table->string('name');
            $table->enum('position', 
                array_map(fn($p) => $p->value, PlayerPosition::cases())); // 1 GK, 2 DEF, 3 MID, 4 FWD
            $table->foreignId('team_id')->constrained('teams');
            $table->decimal('price', 8, 2);
            $table->integer('total_points')->default(0);
            $table->decimal('form', 5, 2);
            $table->string('status', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
