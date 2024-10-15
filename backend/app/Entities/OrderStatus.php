<?php

namespace App\Entities;

/**
 * Class OrderStatus The entity class for the order status.
 * @package App\Entities
 */
enum OrderStatus
{
    /**
     * The order is pending.
     */
    case Pending;
    /**
     * The order is processing.
     */
    case Processing;
    /**
     * The order is completed.
     */
    case Completed;
    /**
     * The order is declined.
     */
    case Declined;
    /**
     * The order is canceled.
     */
    case Canceled;
}
