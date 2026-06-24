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
		Schema::create('device_types', static function (Blueprint $table) {
			$table->id();
			$table->string('brand', 100);       // Gyártó, pl: Dell
			$table->string('model', 100);       // Modell, pl: Latitude 5540
			$table->string('type_name', 255);   // Teljes megnevezés
			$table->timestamps();
		});
	}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_types');
    }
};
