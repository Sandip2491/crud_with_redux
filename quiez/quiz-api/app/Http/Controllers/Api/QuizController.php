<?php

namespace App\Http\Controllers\Api;
//use App\Http\Controllers\Api\Quiz;
use App\Models\Quiz;   // ✅ Important: import the model

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class QuizController extends Controller
{
    public function index() {
        return Quiz::with('questions.options')->get();
    }
}