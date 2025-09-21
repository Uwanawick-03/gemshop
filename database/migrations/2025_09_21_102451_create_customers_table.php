<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 20)->unique();
            $table->enum('title', ['Mr', 'Mrs', 'Ms', 'Dr'])->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique()->nullable();
            $table->string('phone', 20);
            $table->string('whatsapp', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('anniversary_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('nationality', 50)->nullable();
            $table->string('passport_no', 50)->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('country', 100)->default('Sri Lanka');
            $table->enum('customer_type', ['individual', 'corporate', 'vip', 'wholesale'])->default('individual');
            $table->decimal('credit_limit', 15, 2)->default(0.00);
            $table->integer('loyalty_points')->default(0);
            $table->string('referral_source', 100)->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['customer_type', 'status']);
            $table->index('phone');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
