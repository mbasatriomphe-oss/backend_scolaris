<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Vérifie que la cote saisie ≤ barème max pour (affectation, période)
        DB::unprepared("
            CREATE TRIGGER trg_cote_check_bareme
            BEFORE INSERT ON cotes
            FOR EACH ROW
            BEGIN
                SELECT CASE
                    WHEN NEW.valeur > (
                        SELECT bareme_max FROM baremes
                        WHERE id_affectation = NEW.id_affectation
                          AND id_periode = NEW.id_periode
                        LIMIT 1
                    )
                    THEN RAISE(ABORT, 'Cote superieure au bareme maximal autorise')
                END;
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_cote_check_bareme_update
            BEFORE UPDATE ON cotes
            FOR EACH ROW
            BEGIN
                SELECT CASE
                    WHEN NEW.valeur > (
                        SELECT bareme_max FROM baremes
                        WHERE id_affectation = NEW.id_affectation
                          AND id_periode = NEW.id_periode
                        LIMIT 1
                    )
                    THEN RAISE(ABORT, 'Cote superieure au bareme maximal autorise')
                END;
            END;
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_cote_check_bareme');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_cote_check_bareme_update');
    }
};