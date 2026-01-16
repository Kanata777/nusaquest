<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizCategory extends Model
{
    protected $table = 'quiz_categories';

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'quiz_category_id');
    }
}
