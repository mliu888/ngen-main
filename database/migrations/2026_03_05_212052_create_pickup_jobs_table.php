<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_jobs', function (Blueprint $table) {
            $table->id();

            // Customer info (denormalized — may not yet be in the system)
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address')->nullable();

            // Vehicle details (filled by driver at pickup)
            $table->string('vehicle_year', 4)->nullable();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_color')->nullable();
            $table->string('vehicle_vin', 17)->nullable();
            $table->string('vehicle_license_plate')->nullable();
            $table->integer('vehicle_mileage')->nullable();

            // Rim / wheel details (filled by driver at pickup)
            $table->integer('rim_count')->nullable();
            $table->string('rim_size')->nullable();          // e.g. "18x8.5"
            $table->string('rim_bolt_pattern')->nullable();  // e.g. "5x114.3"
            $table->string('rim_offset')->nullable();        // e.g. "+35"
            $table->string('rim_material')->nullable();      // alloy, steel, chrome, etc.
            $table->text('rim_description')->nullable();     // free text: brand, model, finish
            $table->enum('rim_condition', ['unknown', 'good', 'fair', 'damaged', 'severe'])->default('unknown');
            $table->text('rim_damage_notes')->nullable();

            // Service requested
            $table->string('service_type');

            // Status workflow
            $table->enum('status', [
                'pending',      // Created by shop, not yet dispatched
                'dispatched',   // Driver assigned and sent out
                'en_route',     // Driver en route to customer
                'picked_up',    // Driver has the vehicle/rims
                'in_shop',      // Vehicle/rims delivered to shop
                'completed',    // Work done
                'cancelled',
            ])->default('pending');

            // Assignment
            $table->foreignId('assigned_driver_id')->nullable()->constrained('users')->onDelete('set null');

            // Scheduling
            $table->dateTime('scheduled_pickup')->nullable();
            $table->dateTime('actual_pickup_at')->nullable();
            $table->dateTime('in_shop_at')->nullable();

            // Notes
            $table->text('admin_notes')->nullable();
            $table->text('driver_notes')->nullable();     // filled by driver at pickup

            // Photos captured by driver (JSON array of paths)
            $table->json('photos')->nullable();

            // Link to service request if it originated from one
            $table->foreignId('service_request_id')->nullable()->constrained()->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_jobs');
    }
};
