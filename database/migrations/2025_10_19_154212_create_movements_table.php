<?php

use App\Models\Responsible;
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
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('number')->unique();
            $table->mediumText('desc')->nullable();

            $table->foreignIdFor(Responsible::class);

            $table->enum('status', ['planned', 'exited', 'delivered', 'completed'])->default('planned');

            $table->longText('notes')->nullable();
            $table->string('destination');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};
