<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah unique constraint pada nim_nip dan buat email nullable.
     * nim_nip tetap nullable di level DB (admin tidak punya nim_nip),
     * tapi unique index memastikan tidak ada duplikat di antara nilai non-null.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->change();
            $table->unique('nim_nip');
        });
    }

    /**
     * Kembalikan perubahan constraint.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email', 150)->nullable(false)->change();
            $table->dropUnique(['nim_nip']);
        });
    }
};
