<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Answer;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            'Which command is used to create a new Laravel project?' => [
                ['php artisan new project',false],
                ['laravel new project',true],
                ['composer init laravel',false],
                ['php artisan create project',false],
            ],
            'Which file stores Laravel routes for web requests?' => [
                ['routes/api.php',false],
                ['routes/web.php',true],
                ['app/Http/Controllers/routes.php',false],
                ['config/routes.php',false],
            ],
            'Which ORM is used by Laravel for database operations?' => [
                ['Doctrine',false],
                ['Eloquent',true],
                ['Propel',false],
                ['RedBean',false],
            ],
            'What is the default templating engine used in Laravel?' => [
                ['Twig',false],
                ['Blade',true],
                ['Smarty',false],
                ['Handlebars',false],
            ],
            'Which artisan command is used to run database migrations?' => [
                ['php artisan migrate',true],
                ['php artisan db:run',false],
                ['php artisan migrate:run',false],
                ['php artisan database:migrate',false],
            ],
        ];

        foreach ($questions as $title => $answers) {
            $question = Question::create(['title' => $title]);

            foreach ($answers as [$answer, $isCorrect]) {
                Answer::create([
                    'question_id' => $question->id,
                    'answer' => $answer,
                    'is_correct' => $isCorrect,
                ]);
            }
        }
    }
}
