<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'siswa'])->default('siswa')->after('email');
            $table->enum('sub_role', ['ketua_kelas', 'wali_kelas'])->nullable()->after('role');
            $table->string('kelas')->nullable()->after('sub_role');
            $table->string('no_absen')->nullable()->after('kelas');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'sub_role', 'kelas', 'no_absen']);
        });
    }
};