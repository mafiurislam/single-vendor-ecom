<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('shipping_address', 500)->nullable()->after('phone');
            $table->string('city', 100)->nullable()->after('shipping_address');
            $table->string('state', 100)->nullable()->after('city');
            $table->string('pincode', 20)->nullable()->after('state');
            $table->string('country', 100)->default('India')->after('pincode');
            $table->string('role', 30)->default('customer')->after('country');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'phone',
                'shipping_address',
                'city',
                'state',
                'pincode',
                'country',
                'role',
            ]);
        });
    }
};
