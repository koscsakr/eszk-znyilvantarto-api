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
		Schema::create('contract_device', static function (Blueprint $table) {
			$table->id(); // Egyedi azonosító a pivot sorok könnyebb kezeléséhez
			
			// Idegen kulcs a szerződésekre. Ha a szerződést törlik, a kapcsolat is törlődik cascade-olva.
			$table->foreignId('contract_id')
				  ->constrained('contracts')
				  ->onDelete('cascade');
				  
			// Idegen kulcs az eszköztípusra. RESTRICT: nem engedjük törölni a típust, ha szerződésen van!
			$table->foreignId('device_type_id')
				  ->constrained('device_types')
				  ->onDelete('restrict');
				  
			// Az egyedi gyári szám eszközönként (Globálisan egyedinek kell lennie a specifikáció szerint)
			$table->string('serial_number', 100)->unique();
			
			$table->timestamps();
		});
	}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_device');
    }
};
