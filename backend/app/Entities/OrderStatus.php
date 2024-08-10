<?php

namespace App\Entities;

enum OrderStatus
{
    case Pending;
    case Processing;
    case Completed;
    case Declined;
    case Canceled;
}
