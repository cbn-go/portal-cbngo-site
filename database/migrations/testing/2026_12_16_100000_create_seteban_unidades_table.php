<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Espelho do schema do painel administrativo (cbn-go/portal-cbngo-admin), usado apenas
 * nos ambientes local e testing. Em produção, o portal lê o banco do painel e não migra nada.
 *
 * Origem: database/migrations/2026_12_09_160000_create_seteban_unidades_table.php
 * (sem as FKs para users e para a própria tabela, que o site não lê).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seteban_unidades', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('nome', 150);
            $table->string('tipo', 20)->default('extensao');
            $table->string('vinculada_a', 60)->nullable()->index();
            $table->string('igreja', 150)->nullable();
            $table->string('logradouro', 200);
            $table->string('bairro', 100)->nullable();
            $table->string('cidade', 100);
            $table->char('uf', 2)->default('GO');
            $table->string('cep', 9)->nullable();
            $table->unsignedInteger('ordem')->default(0)->index();
            $table->boolean('ativa')->default(true);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();

            $table->index(['ativa', 'ordem']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seteban_unidades');
    }
};
