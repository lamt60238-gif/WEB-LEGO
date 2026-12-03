<?php

use App\Models\Product;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$p = Product::find(6);
if ($p) {
    // Remove previous mangled text if any
    $p->description = preg_replace('/<br><br><h3>M.*?$/', '', $p->description);

    $html = '<br><br><h3>Mô hình sau khi lắp ráp hoàn chỉnh:</h3><img src="/images/products/assembled_city_front.jpg" style="max-width:100%; border-radius:8px; margin-bottom:15px;" alt="Mặt trước"><img src="/images/products/assembled_city_angled.jpg" style="max-width:100%; border-radius:8px;" alt="Góc nhìn từ trên cao">';
    $p->description .= $html;
    $p->save();
}
