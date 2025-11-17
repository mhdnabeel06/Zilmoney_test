<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Language;
class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $languages = ['English','Spanish','French','German'];
       foreach ($languages as $lang){
        Language::create(['language_name'=>$lang ]);
       }
  }
}
