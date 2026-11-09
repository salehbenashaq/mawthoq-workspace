<?php

declare(strict_types=1);

use App\Enums\UserType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 4 + 13.1: unified account table for individuals, shop owners and
     * authority users.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 150);
            $table->string('national_id_or_passport', 32)->nullable()->unique();
            $table->string('email', 190)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            // Chapter 4.2: optional extra protection for sensitive device actions.
            $table->string('secondary_password')->nullable();
            $table->string('phone_number', 32)->nullable();
            $table->enum('user_type', UserType::values())->default(UserType::Individual->value);
            $table->string('id_document_path')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->rememberToken();
            $table->timestamps();

            $table->index('user_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
