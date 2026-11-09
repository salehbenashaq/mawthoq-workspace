<?php

declare(strict_types=1);

use App\Enums\ShopVerificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chapter 4.3 + 12.8: commercial details of a shop-owned account. A shop
     * profile stays pending until an authority user approves it.
     */
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('shop_name', 150);
            $table->string('owner_name', 150);
            $table->string('commercial_register_number', 64)->unique();
            $table->string('phone', 32);
            $table->string('email', 190);
            $table->string('commercial_register_path')->nullable();
            $table->enum('verification_status', ShopVerificationStatus::values())
                ->default(ShopVerificationStatus::Pending->value);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index('verification_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
