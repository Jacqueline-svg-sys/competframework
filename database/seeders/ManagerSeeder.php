<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        $managers = [
            ['name' => 'Ms Jessica Kesewaa Amponsah', 'email' => 'j.amponsah@lmi-digitalgh.com'],
            ['name' => 'Mr Anthony Kwame Counselor', 'email' => 'a.counselor@lmi-digitalgh.com'],
            ['name' => 'Mr Kwabena Asante', 'email' => 'k.asante@lmi-digitalgh.com'],
            ['name' => 'Mr Ebenezer Ansong Offei', 'email' => 'e.offei@lmi-landinvestments.com'],
            ['name' => 'Mr Alaric Nii Adjetey Okoe', 'email' => 'a.okoe@lmi-landinvestments.com'],
            ['name' => 'Mr Kwabena Addo-Mensah', 'email' => 'K.Addo-Mensah@lmi-landinvestments.com'],
            ['name' => 'Mr Festus Amoo Mensah', 'email' => 'fa.mensah@lmi-landinvestments.com'],
            ['name' => 'Mr Ato Kwamena Arhin', 'email' => 'a.arhin@lmi-landinvestments.com'],
            ['name' => 'Mr Solomon Brown Nartey', 'email' => 'S.Nartey@lmi-landinvestments.com'],
            ['name' => 'Mr Emmanuel Kwakye', 'email' => 'e.kwakye@lmi-landinvestments.com'],
            ['name' => 'Ms Barbara Bedu-Addo', 'email' => 'b.bedu-addo@lmi-landinvestments.com'],
            ['name' => 'Mr Raymond Festus Anderson', 'email' => 'r.anderson@lmi-landinvestments.com'],
            ['name' => 'Mr Andrew Apawudza', 'email' => 'a.apawudza@lmi-landinvestments.com'],
            ['name' => 'Mr James Batong-Hor', 'email' => 'j.batong-hor@lmi-landinvestments.com'],
            ['name' => 'Ms Benedicta Ayaaba Achidago', 'email' => 'b.achidago@lmi-landinvestments.com'],
            ['name' => 'Mr Kojo Botsio Aduhene', 'email' => 'k.aduhene@lmi-ghana.com'],
            ['name' => 'Mr Divine Yao Awudi', 'email' => 'd.awudi@lmi-ghana.com'],
            ['name' => 'Mr Frederick  Darko', 'email' => 'f.darko@lmi-ghana.com'],
            ['name' => 'Ms Annabelle Obeng-Frimpong', 'email' => 'a.obeng-frimpong@lmi-ghana.com'],
            ['name' => 'Mrs Lilly Seyram Kwakwa-Sarpong', 'email' => 'l.kwakwa-sarpong@lmi-ghana.com'],
            ['name' => 'Ms Nana Kadidia Toure', 'email' => 'n.toure@lmi-ghana.com'],
            ['name' => 'Mr Kwadwo Dankwah Amponsah', 'email' => 'k.amponsah@lmi-ghana.com'],
            ['name' => 'Mr Nuhu Mensah', 'email' => 'n.mensah@lmi-landinvestments.com'],
            ['name' => 'Mr Emmanuel Apotae Manu', 'email' => 'e.apotae-manu@lmi-logistics.com'],
            ['name' => 'Mrs Lydia Boakyewaa Adjei', 'email' => 'l.adjei@lmi-logistics.com'],
            ['name' => 'Ms Debora Makafui Adika', 'email' => 'd.adika@lmi-logistics.com'],
            ['name' => 'Mr George Ampomah Banahene', 'email' => 'g.banahene@lmi-logistics.com'],
            ['name' => 'Mr Samuel Yeboah Ofori', 'email' => 's.ofori@lmi-logistics.com'],
            ['name' => 'Mr Emmanuel Kwame Prince Ansah-Albrights', 'email' => 'e.ansah-albrights@lmi-logistics.com'],
            ['name' => 'Mr Emmanuel Kofi Kamassah', 'email' => 'e.kamassah@lmi-shamrock.com'],
            ['name' => 'Miss Sarah Poku', 'email' => 's.poku@lmi-shamrock.com'],
            ['name' => 'Mr Daniel Kobina Abortta', 'email' => 'd.abortta@lmi-shamrock.com'],
            ['name' => 'Mr Kojo Aduhene Jnr', 'email' => 'kojadu@lmi-shamrock.com'],
            ['name' => 'Mr Stephen Essien', 'email' => 's.essien@lmi-shamrock.com'],
            ['name' => 'Mr Emmanuel Awuku', 'email' => 'e.awuku@lmi-shamrock.com'],
            ['name' => 'Mr Emmanuel Kwayisi', 'email' => 'e.kwayisi@lmi-shamrock.com'],
            ['name' => 'Mr Charles Owoahene Junior', 'email' => 'c.owoahene@lmi-shamrock.com'],
            ['name' => 'Mr Daniel Appiah-Korang', 'email' => 'd.appiah-korang@lmi-shamrock.com'],
            ['name' => 'Mr Henry Odum', 'email' => 'h.odum@lmi-shamrock.com'],
            ['name' => 'Mr Manasseh Tetteh', 'email' => 'm.tetteh@lmi-shamrock.com'],
            ['name' => 'Mr Ernest Nyame', 'email' => 'e.nyame@lmi-shamrock.com'],
            ['name' => 'Mr Emmanuel Nana Mensah', 'email' => 'e.mensah@lmi-shamrock.com'],
            ['name' => 'Mr Daniel Kwadwo Ahiakpor', 'email' => 'd.ahiakpor@lmi-shamrock.com'],
            ['name' => 'Mr Emmanuel Attah Duffour', 'email' => 'e.duffour@lmi-shamrock.com'],
            ['name' => 'Mr Philip Agyekum Antwi', 'email' => 'p.antwi@lmi-shamrock.com'],
            ['name' => 'Mr Anthony Aduhene', 'email' => 'a.aduhene@lmi-shamrock.com'],
            ['name' => 'Mr Akwasi Bekoe', 'email' => 'a.bekoe@lmi-shamrock.com'],
            ['name' => 'Ms Jemima Bernice Abochie', 'email' => 'j.abochie@lmi-shamrock.com'],
            ['name' => 'Ms Beatrice Yeboaa', 'email' => 'b.yeboaa@lmi-shamrock.com'],
            ['name' => 'Ms Helena Krah', 'email' => 'h.krah@lmi-digitalgh.com'],
            ['name' => 'Mr Evans Abaadza', 'email' => 'e.abaadza@lmi-digitalgh.com'],
            ['name' => 'Mr Agbesi Wodokpui', 'email' => 'a.wodokpui@lmi-utilities.com'],
            ['name' => 'Mr Jacob Numotsu', 'email' => 'j.numotsu@lmi-utilities.com'],
            ['name' => 'Mr Jesse Dwumah', 'email' => 'j.obeng@lmi-utilities.com'],
            ['name' => 'Mr Victor Mordey', 'email' => 'v.mordey@lmi-utilities.com'],
            ['name' => 'Mr Matthew Akatey', 'email' => 'm.akatey@lmi-utilities.com'],
            ['name' => 'Mr Frank Yirenkyi', 'email' => 'f.yirenkyi@lmi-utilities.com'],
            ['name' => 'Mr Adlai Kofi Opoku-Boamah', 'email' => 'a.opoku-boamah@lmi-utilities.com'],
            ['name' => 'Mr Obed Minkah', 'email' => 'o.minkah@lmi-utilities.com'],
            ['name' => 'Mr Samuel Kofi Kyei-Boateng', 'email' => 's.kyei-boateng@lmi-utilities.com'],
            ['name' => 'Mr Emmanuel Anane', 'email' => 'e.anane@lmi-utilities.com'],
            ['name' => 'Mrs Pearl Afari', 'email' => 'p.afari@lmi-utilities.com'],
            ['name' => 'Mr Albert Aggrey', 'email' => 'a.aggrey@lmi-utilities.com'],
            ['name' => 'Mr Aryaah Aryeequaye', 'email' => 'a.aryeequaye@lmi-utilities.com'],
            ['name' => 'Mr Anthony Arhin', 'email' => 'a.arhin@lmi-utilities.com'],
            ['name' => 'Mr Henry Hlorgbey', 'email' => 'h.hlorgbey@lmi-utilities.com'],
            ['name' => 'Mr Wisdom Tamakloe', 'email' => 'w.tamakloe@lmi-utilities.com'],
            ['name' => 'Mr Dave Dodzi Kwame Hatsu', 'email' => 'd.hatsu@lmi-utilities.com'],
            ['name' => 'Mr Kofi Adabor Ofori-Amanfo', 'email' => 'k.ofori-amanfo@lmi-homes.com'],
            ['name' => 'Mr Emmanuel Anane', 'email' => 'e.anane@lmi-utilities.com'],
            ['name' => 'Mr SUG033 Emmanuel Anane', 'email' => 'e.anane@lmi-utilities.com'],
        ];

        $seeded  = 0;
        $skipped = 0;

        foreach ($managers as $manager) {
            $exists = DB::table('users')->where('email', $manager['email'])->exists();

            if ($exists) {
                $skipped++;
                $this->command->warn("  SKIP  {$manager['email']} (already exists)");
                continue;
            }

            DB::table('users')->insert([
                'name'              => $manager['name'], 
                'email'             => $manager['email'],
                'role'              => 'manager',
                'password'          => Hash::make(Str::random(16)),
                'email_verified_at' => now(),
                'remember_token'    => Str::random(10),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            $seeded++;
            $this->command->info("  OK    {$manager['email']}");
        }

        $this->command->newLine();
        $this->command->info("Managers seeded: {$seeded} | Skipped: {$skipped}");
    }
}
