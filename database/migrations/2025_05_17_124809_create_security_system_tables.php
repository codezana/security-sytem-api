<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateSecuritySystemTables extends Migration
{
    public function up()
    {
        // Locations Table
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('address')->nullable();
            $table->timestamps();
        });

        // Users Table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('email')->unique()->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'user']);
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            $table->rememberToken();
            $table->timestamps();
        });

        DB::table('users')->insert([
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin@admin'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Security Cards Table
        Schema::create('security_cards', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone');

            // Family
            $table->json('uncle_names')->nullable(); // Includes name, phone, age
            $table->json('aunt_names')->nullable();  // Includes name, phone, age

            // Identity Documents (stored as number, not file path)
            $table->string('national_card_number')->nullable();
            $table->string('residence_card_number')->nullable();

            // Photo path (image captured at card creation)
            $table->string('photo_path')->nullable();

            // Personal Questions (JSON for flexible Q&A)
            $table->json('personal_info'); // e.g., work, education, political, tribe, religion...

            // Ethnicity
            $table->string('ethnicity')->nullable(); // Kurdish, Arab, etc.

            // Address Information
            $table->string('region')->nullable();               // e.g., Sulaimani
            $table->string('neighborhood')->nullable();  // e.g., 132
            $table->string('street')->nullable();               // e.g., Street 25
            $table->string('house')->nullable();         // e.g., 12
            $table->string('floor')->nullable();                // e.g., 2nd Floor

            // Unique Security Code
            $table->string('code')->unique();

            // Relationships
            $table->foreignId('location_id')->constrained()->onDelete('cascade'); // Which branch created
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Which user created

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('security_cards');
        Schema::dropIfExists('users');
        Schema::dropIfExists('locations');
    }
}
