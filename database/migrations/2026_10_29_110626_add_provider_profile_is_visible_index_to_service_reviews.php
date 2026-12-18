<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_reviews', function (Blueprint $table) {
            // Add the composite index first: on MySQL the provider_profile_id
            // foreign key must always be covered by an index starting with
            // that column, so the single-column index can only go afterwards.
            $table->index(['provider_profile_id', 'is_visible']);

            // Drop the now-redundant single-column index
            $table->dropIndex(['provider_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::table('service_reviews', function (Blueprint $table) {
            // Restore the original single-column index first, for the same
            // foreign key reason as in up()
            $table->index('provider_profile_id');

            // Drop the composite index
            $table->dropIndex(['provider_profile_id', 'is_visible']);
        });
    }
};
