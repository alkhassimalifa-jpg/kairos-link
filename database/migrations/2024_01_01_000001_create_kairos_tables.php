<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── users ──────────────────────────────────────────────────────────────
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'student'])->default('student');
            $table->rememberToken();
            $table->timestamps();
        });

        // ── password_reset_tokens ──────────────────────────────────────────────
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // ── student_profiles ───────────────────────────────────────────────────
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('filiere')->nullable();
            $table->string('niveau')->nullable();
            $table->text('bio')->nullable();
            $table->string('phone')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('portfolio')->nullable();
            $table->json('competences')->nullable();
            $table->json('projets')->nullable();
            $table->decimal('score', 5, 2)->default(0);
            $table->string('avatar')->nullable();
            $table->timestamps();
        });

        // ── offers ─────────────────────────────────────────────────────────────
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('entreprise');
            $table->string('logo')->nullable();
            $table->enum('type', ['stage', 'emploi', 'alternance', 'freelance']);
            $table->string('localisation');
            $table->text('description');
            $table->json('competences_requises')->nullable();
            $table->string('filiere_ciblee')->nullable();
            $table->string('niveau_cible')->nullable();
            $table->string('duree')->nullable();
            $table->string('remuneration')->nullable();
            $table->date('date_limite')->nullable();
            $table->enum('statut', ['active', 'fermee', 'archivee'])->default('active');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        // ── applications ───────────────────────────────────────────────────────
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->text('lettre_motivation')->nullable();
            $table->enum('statut', ['en_attente', 'vue', 'retenue', 'refusee', 'acceptee'])
                  ->default('en_attente');
            $table->text('commentaire_admin')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'offer_id']); // one application per offer
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
