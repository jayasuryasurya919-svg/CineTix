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
        Schema::table('events', function (Blueprint $table) {
            $table->string('ticket_primary_color', 7)->nullable()->default('#2563eb')->after('is_active');
            $table->string('ticket_secondary_color', 7)->nullable()->default('#0ea5e9')->after('ticket_primary_color');
            $table->string('ticket_accent_color', 7)->nullable()->default('#60a5fa')->after('ticket_secondary_color');
            $table->string('ticket_text_color', 7)->nullable()->default('#ffffff')->after('ticket_accent_color');
            $table->string('ticket_template', 20)->nullable()->default('classic')->after('ticket_text_color');
            $table->string('ticket_logo_url')->nullable()->after('ticket_template');
            $table->text('ticket_custom_css')->nullable()->after('ticket_logo_url');
            $table->string('ticket_footer_text')->nullable()->after('ticket_custom_css');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_primary_color',
                'ticket_secondary_color',
                'ticket_accent_color',
                'ticket_text_color',
                'ticket_template',
                'ticket_logo_url',
                'ticket_custom_css',
                'ticket_footer_text',
            ]);
        });
    }
};
