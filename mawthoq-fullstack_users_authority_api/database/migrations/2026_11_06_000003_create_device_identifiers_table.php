<?php

declare(strict_types=1);

use App\Enums\DeviceIdentifierType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 13.3 + 16.2: identifiers (IMEI1/IMEI2) are unique across the
     * whole registry, so the same IMEI can never be claimed twice.
     */
    public function up(): void
    {
        Schema::create('device_identifiers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->enum('identifier_type', DeviceIdentifierType::values())
                ->default(DeviceIdentifierType::Imei1->value);
            $table->string('identifier_value', 20);
            $table->timestamps();

            $table->unique('identifier_value');
            $table->unique(['device_id', 'identifier_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_identifiers');
    }
};
