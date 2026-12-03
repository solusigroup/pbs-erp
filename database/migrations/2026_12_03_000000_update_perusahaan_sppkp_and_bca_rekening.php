<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Update identitas perpajakan (NPWP 16-digit & SPPKP) serta rekening resmi BCA PT PBS.
     */
    public function up(): void
    {
        Schema::table('perusahaan', function (Blueprint $table) {
            if (!Schema::hasColumn('perusahaan', 'nomor_sppkp')) {
                $table->string('nomor_sppkp', 100)->nullable()->after('npwp');
            }
            if (!Schema::hasColumn('perusahaan', 'tanggal_sppkp')) {
                $table->date('tanggal_sppkp')->nullable()->after('nomor_sppkp');
            }
        });

        if (DB::table('perusahaan')->exists()) {
            DB::table('perusahaan')->update([
                'npwp' => '0436882328602000',
                'nomor_sppkp' => 'DN26179550606496167356113',
                'tanggal_sppkp' => '2026-11-24',
                'bank_nama' => 'BCA',
                'bank_rekening' => '0502535411',
                'bank_atas_nama' => 'PINASTIKA BHAKTI SEME PT',
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('perusahaan')->exists()) {
            DB::table('perusahaan')->update([
                'npwp' => '43.688.232.8-602.000',
                'bank_nama' => 'Bank Mandiri',
                'bank_rekening' => '142-00-1234567-8',
                'bank_atas_nama' => 'PT Pinastika Bhakti Semesta',
                'updated_at' => now(),
            ]);
        }

        Schema::table('perusahaan', function (Blueprint $table) {
            if (Schema::hasColumn('perusahaan', 'tanggal_sppkp')) {
                $table->dropColumn('tanggal_sppkp');
            }
            if (Schema::hasColumn('perusahaan', 'nomor_sppkp')) {
                $table->dropColumn('nomor_sppkp');
            }
        });
    }
};
