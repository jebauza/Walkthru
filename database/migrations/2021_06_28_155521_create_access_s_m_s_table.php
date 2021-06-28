<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccessSMSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('access_sms', function (Blueprint $table) {
            $table->id();

            $table->string('phone',20);
            $table->string('device_uuid')->nullable();
            $table->string('code',6);
            $table->dateTime('expires_at');
            $table->json('server_response')->nullable();
            $table->boolean('used')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('access_sms');
    }
}
