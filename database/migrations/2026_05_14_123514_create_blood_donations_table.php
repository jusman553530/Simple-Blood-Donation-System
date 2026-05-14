<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('blood_donations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->string('blood_type'); // A+, A-, B+, B-, AB+, AB-, O+, O-
            $table->integer('quantity_ml')->default(450); // Standard 450ml per bag
            $table->integer('bags')->default(1);
            $table->enum('status', ['available', 'used', 'expired'])->default('available');
            $table->date('donation_date');
            $table->date('expiry_date')->nullable();
            $table->string('hospital')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('blood_donations');
    }
};