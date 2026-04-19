<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;//für datum

/**
 * QUELLE FÜR DIE RECHERCHE (Aufgabe 9):
 * Prompt: "Wie lade ich CSV-Daten in die Datenbank ohne die CSV zu verändern
 * bzw. wie kann ich CSV-Daten in PHP komfortabel einlesen?"
 * Beantwortet durch: Gemini AI (Google)
 */

class DevelopmentData extends Seeder
{
    public function run(): void
    {
        // Reihenfolge einhalten wegen Fremdschlüssel Abhängigkeiten!
        $this->importCSV('ab_user', database_path('data/user.csv'));
        $this->importCSV('ab_articlecategory', database_path('data/articlecategory.csv'));
        $this->importCSV('ab_article', database_path('data/articles.csv'));
    }

    private function importCSV($tableName, $filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->error("Datei nicht gefunden: $filePath");
            return;
        }

        DB::table($tableName)->delete();

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file, 0, ';');

        while (($row = fgetcsv($file, 0, ';')) !== FALSE) {
            $combinedData = array_combine($header, $row);
            $finalData = $this->convertData($tableName, $combinedData);

            DB::table($tableName)->insert($finalData);
        }

        fclose($file);
        $this->command->info("Daten für Tabelle $tableName erfolgreich geladen.");
    }

    /**
     * Führt Konvertierungen durch
     */
    private function convertData($tableName, $data)
    {
        foreach ($data as $key => $value) {
            $value = trim($value);

            // WICHTIG: Wenn der Wert leer ist oder das Wort "NULL" drinsteht,
            // machen wir daraus ein PHP null
            if ($value === '' || strtoupper($value) === 'NULL') {
                $data[$key] = null;
                continue;
            }

            // Preis konvertieren
            if ($key === 'ab_price') {
                $tempValue = str_replace(',', '.', $value);
                $data[$key] = (int)(floatval($tempValue) * 100);
            }

            // Datum konvertieren
            if ($key === 'ab_createdate') {
                $data[$key] = Carbon::createFromFormat('d.m.y H:i', $value)->format('Y-m-d H:i:s');
            }
        }

        return $data;
    }
}
