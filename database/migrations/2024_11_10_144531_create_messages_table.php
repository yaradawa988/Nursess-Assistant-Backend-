<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nurse_id')->constrained()->onDelete('cascade'); // معرف الممرض
            $table->foreignId('patient_id')->constrained()->onDelete('cascade'); // معرف المريض
            $table->foreignId('reminder_id')->constrained()->onDelete('cascade'); // معرف التذكير
            $table->text('message'); 
            $table->boolean('is_read')->default(false);
            $table->timestamps(); // تاريخ الإنشاء والتحديث
        });}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('nurses');
        Schema::dropIfExists('reminders');
    }
}
