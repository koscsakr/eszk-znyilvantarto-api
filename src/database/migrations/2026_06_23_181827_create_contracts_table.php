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
		Schema::create('contracts', static function (Blueprint $table) {
			$table->id();
			$table->string('contract_number', 50)->unique(); // Egyedi szerződésszám, indexelve
			$table->string('title', 255);                     // Szerződés megnevezése
			$table->string('client_name', 255);               // Ügyfél neve
			$table->date('signed_at');                        // Aláírás dátuma
			$table->timestamps();
		});
	}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
