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
		Schema::create('api_logs', function (Blueprint $table) {
			$table->id();
			$table->string('method', 10);        // GET, POST, PUT, DELETE
			$table->string('url', 2048);         // A teljes meghívott URL
			$table->string('ip_address', 45);    // IP cím (IPv4 és IPv6 kompatibilis)
			$table->longText('request_payload')->nullable();  // Bejövő adatok (JSON string)
			$table->longText('response_payload')->nullable(); // Kimenő válasz (JSON string)
			$table->integer('status_code');      // HTTP státuszkód (200, 422, 500, stb.)
			$table->timestamp('created_at')->useCurrent(); // Elég csak a létrehozás ideje
		});
	}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
