<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION delete_old_seances()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM seances WHERE date_heure < (NOW() - INTERVAL '7 days');
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_delete_old_seances ON seances;
CREATE TRIGGER trigger_delete_old_seances
AFTER INSERT OR UPDATE ON seances
FOR EACH STATEMENT
EXECUTE FUNCTION delete_old_seances();
SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP TRIGGER IF EXISTS trigger_delete_old_seances ON seances;
DROP FUNCTION IF EXISTS delete_old_seances();
SQL);
    }
};
