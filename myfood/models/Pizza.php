<?php

namespace app\models;

class Pizza extends Food
{
    public function prepare()
    {
        return "Pizza tayyorlanmoqda! 🍕";
    }
}
