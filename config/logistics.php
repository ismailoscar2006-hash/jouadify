<?php

return [
    'low_stock_threshold' => env('LOGISTICS_LOW_STOCK', 100),
    'overstock_threshold' => env('LOGISTICS_OVERSTOCK', 5000),
];
