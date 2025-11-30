<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [
                'content' => 'What is the capital of Germany?',
                'options' => ['Berlin', 'Paris', 'Rome', 'Madrid'],
                'correct_answer' => 'Berlin',
            ],
            [
                'content' => 'Which planet is known as the Red Planet?',
                'options' => ['Mars', 'Earth', 'Jupiter', 'Venus'],
                'correct_answer' => 'Mars',
            ],
            [
                'content' => 'What is the largest ocean on Earth?',
                'options' => ['Pacific Ocean', 'Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean'],
                'correct_answer' => 'Pacific Ocean',
            ],
            [
                'content' => 'Who wrote "Hamlet"?',
                'options' => ['William Shakespeare', 'Charles Dickens', 'Leo Tolstoy', 'Mark Twain'],
                'correct_answer' => 'William Shakespeare',
            ],
            [
                'content' => 'What is the boiling point of water?',
                'options' => ['100°C', '90°C', '120°C', '80°C'],
                'correct_answer' => '100°C',
            ],
            [
                'content' => 'Which element has the chemical symbol "O"?',
                'options' => ['Oxygen', 'Gold', 'Osmium', 'Iron'],
                'correct_answer' => 'Oxygen',
            ],
            [
                'content' => 'Which country invented pizza?',
                'options' => ['Italy', 'France', 'Greece', 'Spain'],
                'correct_answer' => 'Italy',
            ],
            [
                'content' => 'How many continents are there?',
                'options' => ['7', '5', '6', '8'],
                'correct_answer' => '7',
            ],
            [
                'content' => 'Which company developed the iPhone?',
                'options' => ['Apple', 'Samsung', 'Microsoft', 'Google'],
                'correct_answer' => 'Apple',
            ],
            [
                'content' => 'What gas do plants absorb from the atmosphere?',
                'options' => ['Carbon Dioxide', 'Oxygen', 'Nitrogen', 'Helium'],
                'correct_answer' => 'Carbon Dioxide',
            ],
            [
                'content' => 'What is the largest planet in our solar system?',
                'options' => ['Jupiter', 'Saturn', 'Earth', 'Venus'],
                'correct_answer' => 'Jupiter',
            ],
            [
                'content' => 'Which language is most widely spoken in the world?',
                'options' => ['Mandarin Chinese', 'English', 'Spanish', 'Hindi'],
                'correct_answer' => 'Mandarin Chinese',
            ],
            [
                'content' => 'How many legs does a spider have?',
                'options' => ['8', '6', '10', '12'],
                'correct_answer' => '8',
            ],
            [
                'content' => 'What is the smallest prime number?',
                'options' => ['2', '1', '3', '5'],
                'correct_answer' => '2',
            ],
            [
                'content' => 'Which metal is heavier than iron?',
                'options' => ['Gold', 'Aluminum', 'Zinc', 'Silver'],
                'correct_answer' => 'Gold',
            ],
            [
                'content' => 'What is the hardest natural substance on Earth?',
                'options' => ['Diamond', 'Gold', 'Iron', 'Quartz'],
                'correct_answer' => 'Diamond',
            ],
            [
                'content' => 'In which country is the Great Barrier Reef located?',
                'options' => ['Australia', 'USA', 'Brazil', 'India'],
                'correct_answer' => 'Australia',
            ],
            [
                'content' => 'Who painted the Mona Lisa?',
                'options' => ['Leonardo da Vinci', 'Pablo Picasso', 'Vincent Van Gogh', 'Claude Monet'],
                'correct_answer' => 'Leonardo da Vinci',
            ],
            [
                'content' => 'What is H2O commonly known as?',
                'options' => ['Water', 'Hydrogen Peroxide', 'Oxygen', 'Salt'],
                'correct_answer' => 'Water',
            ],
            [
                'content' => 'Which is the smallest planet in our solar system?',
                'options' => ['Mercury', 'Mars', 'Venus', 'Earth'],
                'correct_answer' => 'Mercury',
            ],
        ];

        foreach ($questions as $q) {
            Question::create([
                'type' => 'mcq',
                'content' => $q['content'],
                'options' => json_encode($q['options']),
                'correct_answer' => $q['correct_answer'],
            ]);
        }
    }
}
