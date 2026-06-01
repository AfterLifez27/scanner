<?php

namespace App\Enums;

enum UserLogStatus: string
{
    case ARRIVED = 'прийшов';
    case LEFT = 'пішов';
}
