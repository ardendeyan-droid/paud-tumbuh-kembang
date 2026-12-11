<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('murids', 'total_penilaian')) {
            Schema::table('murids', function (Blueprint $table) {
                $table->unsignedInteger('total_penilaian')->default(0)->after('kelas');
            });
        }

        // Sinkronisasi awal jumlah penilaian yang sudah ada
        DB::statement('
            UPDATE murids
            SET total_penilaian = (
                SELECT COUNT(*)
                FROM penilaian_harians
                WHERE penilaian_harians.murid_id = murids.id
            )
        ');

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_delete');

            DB::unprepared('
                CREATE TRIGGER trg_penilaian_after_insert
                AFTER INSERT ON penilaian_harians
                FOR EACH ROW
                BEGIN
                    UPDATE murids
                    SET total_penilaian = total_penilaian + 1
                    WHERE id = NEW.murid_id;
                END
            ');

            DB::unprepared('
                CREATE TRIGGER trg_penilaian_after_delete
                AFTER DELETE ON penilaian_harians
                FOR EACH ROW
                BEGIN
                    UPDATE murids
                    SET total_penilaian = GREATEST(0, total_penilaian - 1)
                    WHERE id = OLD.murid_id;
                END
            ');
        } elseif ($driver === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_delete');

            DB::unprepared('
                CREATE TRIGGER trg_penilaian_after_insert
                AFTER INSERT ON penilaian_harians
                FOR EACH ROW
                BEGIN
                    UPDATE murids
                    SET total_penilaian = total_penilaian + 1
                    WHERE id = NEW.murid_id;
                END;
            ');

            DB::unprepared('
                CREATE TRIGGER trg_penilaian_after_delete
                AFTER DELETE ON penilaian_harians
                FOR EACH ROW
                BEGIN
                    UPDATE murids
                    SET total_penilaian = MAX(0, total_penilaian - 1)
                    WHERE id = OLD.murid_id;
                END;
            ');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_penilaian_after_delete');

        if (Schema::hasColumn('murids', 'total_penilaian')) {
            Schema::table('murids', function (Blueprint $table) {
                $table->dropColumn('total_penilaian');
            });
        }
    }
};
