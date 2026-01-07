<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::insert([
            ['name' => 'نجيب محفوظ'],
            ['name' => 'غسان كنفاني'],
            ['name' => 'أحلام مستغانمي'],
            ['name' => 'محمود درويش'],
            ['name' => 'جبران خليل جبران'],
        ]);
    }
}
