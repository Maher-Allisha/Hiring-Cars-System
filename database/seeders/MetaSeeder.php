<?php

namespace Database\Seeders;

use App\Models\Meta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MetaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Meta::query()->create([
            'header_logo'=>'images/metas/65e76021b8e951709662241.webp',
            'footer_logo'=>'images/metas/65e76022487e11709662242.webp',
            'icon'=>'images/metas/65e76022263531709662242.webp',
            'og_image'=>'images/metas/65e744dcee36c1709655260.webp',
            'link'=>'https://www.zynyjekevifelus.cc',
            'web_color'=>'red',
            'title:ar' => 'تأجير مركبات',
            'title:en' => 'title_en',
            'description:ar' => 'description_ar',
            'description:en' => 'description_en',
            'og_title:ar' => 'title_ar',
            'og_title:en' => 'title_en',
            'keywords:ar' => 'button_name_ar',
            'keywords:en' => 'button_name_en',
            'footer:ar' => 'button_name_ar',
            'footer:en' => 'button_name_en',
            'web_name:ar' => 'Jenna Clements',
            'web_name:en' => 'Jenna Clements',
            'rights:ar' => 'Voluptatum perspicia',
            'rights:en' => 'Voluptatum perspicia',
            'location:ar' => 'Alias reiciendis qui',
            'location:en' => 'Alias reiciendis qui',
        ]);
    }
}
