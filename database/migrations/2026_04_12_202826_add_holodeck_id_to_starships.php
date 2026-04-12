<?php

// database/migrations/2024_01_01_000001_add_holodeck_id_to_starships.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('starships', function (Blueprint $table) {
            $table->string('holodeck_id')->nullable();
            $table->foreign('holodeck_id')
                ->references('serial_no')
                ->on('holodecks')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('starships', function (Blueprint $table) {
            $table->dropForeign(['holodeck_id']);
            $table->dropColumn('holodeck_id');
        });
    }
};
