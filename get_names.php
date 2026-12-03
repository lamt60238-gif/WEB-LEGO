<?php

use App\Models\Product;

$products = Product::whereIn('id', [12, 13, 14, 15, 16, 17, 18, 19, 20, 21])->get();
foreach ($products as $p) {
    echo $p->id.'|'.$p->name."\n";
}
