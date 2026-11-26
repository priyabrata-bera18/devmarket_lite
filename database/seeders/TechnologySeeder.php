<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologies = [
            // Backend & Languages
            ['name' => 'PHP', 'category' => 'Backend', 'icon' => 'fa-brands fa-php', 'description' => 'Server-side scripting language designed for web development.'],
            ['name' => 'Laravel', 'category' => 'Framework', 'icon' => 'fa-brands fa-laravel', 'description' => 'The PHP Framework for Web Artisans.'],
            ['name' => 'Python', 'category' => 'Backend', 'icon' => 'fa-brands fa-python', 'description' => 'Versatile programming language for web apps, automation, and AI.'],
            ['name' => 'Django', 'category' => 'Framework', 'icon' => 'fa-solid fa-code', 'description' => 'High-level Python web framework that encourages rapid development.'],
            ['name' => 'Node.js', 'category' => 'Backend', 'icon' => 'fa-brands fa-node-js', 'description' => 'JavaScript runtime built on Chrome\'s V8 JavaScript engine.'],
            ['name' => 'Java', 'category' => 'Backend', 'icon' => 'fa-brands fa-java', 'description' => 'Class-based, object-oriented enterprise programming language.'],
            ['name' => 'Go', 'category' => 'Backend', 'icon' => 'fa-brands fa-golang', 'description' => 'Open source programming language designed by Google for scalable software.'],
            
            // Frontend
            ['name' => 'JavaScript', 'category' => 'Frontend', 'icon' => 'fa-brands fa-js', 'description' => 'Lightweight, interpreted programming language for dynamic web pages.'],
            ['name' => 'TypeScript', 'category' => 'Frontend', 'icon' => 'fa-solid fa-code', 'description' => 'Typed superset of JavaScript that compiles to plain JavaScript.'],
            ['name' => 'React', 'category' => 'Frontend', 'icon' => 'fa-brands fa-react', 'description' => 'The library for web and native user interfaces.'],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'icon' => 'fa-brands fa-vuejs', 'description' => 'The Progressive JavaScript Framework.'],
            ['name' => 'HTML5', 'category' => 'Frontend', 'icon' => 'fa-brands fa-html5', 'description' => 'Standard markup language for web documents.'],
            ['name' => 'CSS3', 'category' => 'Frontend', 'icon' => 'fa-brands fa-css3-alt', 'description' => 'Style sheet language used for describing the presentation of documents.'],
            ['name' => 'Bootstrap', 'category' => 'Frontend', 'icon' => 'fa-brands fa-bootstrap', 'description' => 'Powerful, extensible, and feature-packed frontend toolkit.'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'icon' => 'fa-solid fa-wind', 'description' => 'A utility-first CSS framework for rapid UI development.'],

            // Databases
            ['name' => 'MySQL', 'category' => 'Database', 'icon' => 'fa-solid fa-database', 'description' => 'The world\'s most popular open-source relational database system.'],
            ['name' => 'PostgreSQL', 'category' => 'Database', 'icon' => 'fa-solid fa-database', 'description' => 'Powerful, open-source object-relational database system.'],
            ['name' => 'MongoDB', 'category' => 'Database', 'icon' => 'fa-solid fa-leaf', 'description' => 'Document-based distributed database designed for modern applications.'],
            ['name' => 'SQLite', 'category' => 'Database', 'icon' => 'fa-solid fa-database', 'description' => 'C-language library that implements a small, fast SQL database engine.'],
            ['name' => 'Redis', 'category' => 'Database', 'icon' => 'fa-solid fa-server', 'description' => 'In-memory data structure store used as a database, cache, and broker.'],

            // Mobile & Tools
            ['name' => 'Flutter', 'category' => 'Mobile', 'icon' => 'fa-solid fa-mobile-screen', 'description' => 'Google framework for building multi-platform applications from a single codebase.'],
            ['name' => 'Git', 'category' => 'Tool', 'icon' => 'fa-brands fa-git-alt', 'description' => 'Distributed version control system to track changes in source code.'],
            ['name' => 'Docker', 'category' => 'Tool', 'icon' => 'fa-brands fa-docker', 'description' => 'Set of platform-as-a-service products using OS-level virtualization.'],
        ];

        foreach ($technologies as $tech) {
            Technology::firstOrCreate(
                ['slug' => Str::slug($tech['name'])],
                [
                    'name' => $tech['name'],
                    'category' => $tech['category'],
                    'icon' => $tech['icon'],
                    'description' => $tech['description'],
                    'status' => 'active',
                ]
            );
        }
    }
}
