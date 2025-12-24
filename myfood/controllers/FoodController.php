<?php

namespace app\controllers;

use yii\rest\Controller;
use app\models\Pizza;
use app\models\Salad;

class FoodController extends Controller
{
    // GET /food/index
    public function actionIndex()
    {
        $pizza = new Pizza();
        $salad = new Salad();

        return [
            'pizza' => $pizza->prepare(),
            'salad' => $salad->prepare(),
        ]; // JSON formatda qaytaradi
    }
}
