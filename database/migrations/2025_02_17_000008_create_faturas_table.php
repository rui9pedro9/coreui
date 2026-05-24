<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFaturasTable extends Migration
{
    public function up()
    {
        Schema::create('faturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encomenda_id')->nullable()->constrained('encomendas')->nullOnDelete();
            $table->string('numero');
            $table->date('data_emissao')->nullable();
            $table->date('data_vencimento')->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->string('estado')->default('Pendente');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('faturas');
    }
}
