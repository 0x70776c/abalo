<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DevelopmentData extends Seeder
{
    public function run(): void
    {
        $this->command->info("Leere alte Datenbank-Einträge...");
        DB::table('ab_article_has_articlecategory')->delete();
        DB::table('ab_article')->delete();
        DB::table('ab_articlecategory')->delete();
        DB::table('ab_user')->delete();

        $this->importCSV('ab_user', database_path('data/user.csv'));
        $this->importCSV('ab_articlecategory', database_path('data/articlecategory.csv'));
        $this->importCSV('ab_article', database_path('data/articles.csv'));

        $this->importPivotCSV(database_path('data/article_has_articlecategory.csv'));
    }

    private function importCSV($tableName, $filePath)
    {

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

    private function importPivotCSV($filePath)
    {
        $file = fopen($filePath, 'r');
        $isFirstRow = true;

        while (($data = fgetcsv($file, 0, ';')) !== FALSE) {
            if ($isFirstRow) {
                $isFirstRow = false;
                continue;
            }

            $articleExists = DB::table('ab_article')->where('id', $data[0])->exists();
            $categoryExists = DB::table('ab_articlecategory')->where('id', $data[1])->exists();

            if ($articleExists && $categoryExists) {
                DB::table('ab_article_has_articlecategory')->insert([
                    'ab_article_id'         => $data[0],
                    'ab_articlecategory_id' => $data[1]
                ]);
            }
        }

        fclose($file);
        $this->command->info("Beziehungen (Pivot-Tabelle) erfolgreich geladen.");
    }

    private function convertData($tableName, $data)
    {
        foreach ($data as $key => $value) {
            $value = trim($value);

            if ($value === '' || strtoupper($value) === 'NULL') {
                $data[$key] = null;
                continue;
            }

            if ($key === 'ab_price') {
                $tempValue = str_replace(',', '.', $value);
                $data[$key] = (int)(floatval($tempValue) * 100);
            }

            if ($key === 'ab_createdate') {
                $data[$key] = Carbon::createFromFormat('d.m.y H:i', $value)->format('Y-m-d H:i:s');
            }
        }

        return $data;
    }
}
