<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProducoesTable extends Migration
{
    public function up()
    {
        Schema::create('producoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encomenda_id')->nullable()->constrained('encomendas')->nullOnDelete();
            $table->string('referencia');
            $table->string('estado')->default('Agendada');
            $table->date('data_inicio')->nullable();
            $table->date('data_fim_prevista')->nullable();
            $table->date('data_fim_real')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('producoes');
    }
}
