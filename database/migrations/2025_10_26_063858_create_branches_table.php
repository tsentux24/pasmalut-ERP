<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('branch_code',20)->unique()->nullable();
            $table->string('branch_name',100);
            $table->string('address',250);
            $table->char('province_id',2);
            $table->char('regency_id',4);
            $table->string('phone',15);
            $table->string('email',100);
            $table->string('manager_name',100);
            $table->string('manager_contact',15);
            $table->enum('status',['Aktiv','Nonaktiv'])->DEFAULT ('Aktiv');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
