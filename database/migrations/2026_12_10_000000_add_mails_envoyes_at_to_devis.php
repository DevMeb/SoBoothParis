<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Date d'envoi des mails d'un devis : garantit qu'ils ne partent qu'une seule fois.
 *
 * Sans risque pour les données existantes : colonne ajoutée, nullable, sans valeur par
 * défaut (les devis existants restent à NULL, rien n'est réécrit). Réversible : down()
 * supprime les colonnes. L'ancien code ignore la colonne, la migration peut donc être
 * jouée avant la mise en ligne du nouveau code.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis_pro', function (Blueprint $table) {
            $table->timestamp('mails_envoyes_at')->nullable();
        });

        Schema::table('devis_particuliers', function (Blueprint $table) {
            $table->timestamp('mails_envoyes_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('devis_pro', function (Blueprint $table) {
            $table->dropColumn('mails_envoyes_at');
        });

        Schema::table('devis_particuliers', function (Blueprint $table) {
            $table->dropColumn('mails_envoyes_at');
        });
    }
};
