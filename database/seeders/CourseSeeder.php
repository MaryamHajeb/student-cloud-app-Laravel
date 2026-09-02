<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'name' => 'Cloud Computing',
            'code' => 'CC101',
            'description' => 'Introduction to cloud computing, AWS, EC2, S3, RDS, and cloud application deployment.',
        ]);

        Course::create([
            'name' => 'Web Services Development',
            'code' => 'WSD102',
            'description' => 'Development and deployment of web services using REST APIs and cloud technologies.',
        ]);

        Course::create([
            'name' => 'Database Management',
            'code' => 'DB103',
            'description' => 'Database design, SQL, MySQL, and cloud database management using Amazon RDS.',
        ]);

        Course::create([
            'name' => 'Artificial Intelligence',
            'code' => 'AI104',
            'description' => 'Fundamentals of artificial intelligence, intelligent agents, search algorithms, and machine learning.',
        ]);

        Course::create([
            'name' => 'Machine Learning',
            'code' => 'ML105',
            'description' => 'Introduction to machine learning algorithms, data preparation, training, and evaluation.',
        ]);

        Course::create([
            'name' => 'Programming with Python',
            'code' => 'PY106',
            'description' => 'Python programming fundamentals, data processing, and programming for data science and AI.',
        ]);
    }
}