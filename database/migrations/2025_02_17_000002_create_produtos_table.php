<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdutosTable extends Migration
{
    public function up()
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('sku')->nullable();
            $table->string('categoria')->nullable();
            $table->string('cor')->nullable();
            $table->unsignedInteger('largura_cm')->nullable();
            $table->unsignedInteger('gramagem_gsm')->nullable();
            $table->decimal('preco_unitario', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produtos');
    }
}
