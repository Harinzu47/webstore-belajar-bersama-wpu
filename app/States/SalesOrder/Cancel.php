<?php

declare(strict_types=1);

namespace App\States\SalesOrder;

class Cancel extends SalesorderState
{
    public function label() : string
    {
        return 'Dibatalkan';
    }
}