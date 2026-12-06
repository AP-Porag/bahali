<?php

// database/migrations/2026_11_22_000000_create_connect_messages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Bahali Connect: Contact and Report a concern submissions (staff-only records). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('connect_messages', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->index();          // contact | report
            $table->string('topic', 40)->nullable();      // contact topic
            $table->string('category', 120)->nullable();  // report: type of concern
            $table->string('profile', 500)->nullable();   // report: provider name or page link
            $table->text('message');
            $table->boolean('wants_reply')->default(false);
            $table->string('name', 100)->nullable();
            $table->string('email', 254)->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connect_messages');
    }
};
