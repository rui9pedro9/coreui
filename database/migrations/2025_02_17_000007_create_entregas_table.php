<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntregasTable extends Migration
{
    public function up()
    {
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encomenda_id')->nullable()->constrained('encomendas')->nullOnDelete();
            $table->string('transportadora')->nullable();
            $table->string('tracking')->nullable();
            $table->string('estado')->default('A preparar');
            $table->date('data_envio')->nullable();
            $table->date('data_entrega_prevista')->nullable();
            $table->date('data_entrega')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('entregas');
    }
}
