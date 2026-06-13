<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('assignee_id')->constrained('units')->onDelete('set null');
            $table->foreignId('location_id')->nullable()->after('unit_id')->constrained('locations')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropForeign(['location_id']);
            $table->dropColumn(['unit_id', 'location_id']);
        });
    }
};
