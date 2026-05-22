<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CompetenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure this path matches where you saved the CSV
        $filePath = database_path('seeders/csv/LMI Competency Framework.xlsx - SAMPLE_MATRIX.csv');

        if (!File::exists($filePath)) {
            $this->command->error("CSV file not found at: $filePath");
            return;
        }

        $file = fopen($filePath, 'r');
        
        // Skip the header row
        fgetcsv($file);

        $this->command->info('Starting seed: Mapping framework to "competencies" table...');

        DB::beginTransaction();

        try {
            $order = 1;
            while (($data = fgetcsv($file, 4000, ",")) !== FALSE) {
                // Ensure we have data for the core columns
                if (!empty($data[2])) {
                    DB::table('competencies')->updateOrInsert(
                        ['sub_competency' => $data[2]], // Unique key check
                        [
                            'competency_type'     => $data[0],
                            'broad_competency'    => $data[1],
                            'definition'          => $data[3],
                            'awareness_lmi_1_4'   => $data[4],
                            'knowledge_lmi_5_6'   => $data[5],
                            'skill_lmi_7_9'       => $data[6],
                            'advanced_lmi_10_11'  => $data[7],
                            'expert_lmi_12_15'    => $data[8],
                            'order'               => $order++,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ]
                    );
                }
            }

            DB::commit();
            $this->command->info('Seeding completed! ' . ($order - 1) . ' items processed.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Seeding failed: ' . $e->getMessage());
        }

        fclose($file);
    }
}