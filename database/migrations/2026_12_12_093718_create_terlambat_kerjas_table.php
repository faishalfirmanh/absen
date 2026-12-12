<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTerlambatKerjasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('terlambat_kerjas', function (Blueprint $table) {
            $table->id();

            $table->integer('employee_id')->nullable();
            $table->foreign('employee_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');


            $table->date('date');
            $table->decimal('terlambat_jam', 8, 3);

            $table->bigInteger('id_absen')->nullable();
            $table->foreign('id_absen')
                ->references('attendance_id')
                ->on('attendances')
                ->onDelete('cascade');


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
        Schema::dropIfExists('terlambat_kerjas');
    }
}
