<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Container\Attributes\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as FacadesDB;

class LanguageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $languages = [ 'English', 'Spanish', 'French', 'German'];
        foreach ($languages as $key => $value) {
           FacadesDB::table('languages')->insert([
            'language_name' =>  $value 
           ]);
        }   
    }
}
