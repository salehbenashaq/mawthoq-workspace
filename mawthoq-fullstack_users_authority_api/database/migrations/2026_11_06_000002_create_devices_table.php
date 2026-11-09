<?php

declare(strict_types=1);

use App\Enums\DeviceStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 13.2 + 18: every registered device and its current lifecycle
     * state. The owner reference is restricted so a device can never become
     * ownerless through a user deletion.
     */
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table): void {
            $table->id();
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->string('color', 50)->nullable();
            $table->foreignId('current_owner_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->enum('status', DeviceStatus::values())->default(DeviceStatus::Clean->value);
            $table->timestamps();

            $table->index(['current_owner_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
