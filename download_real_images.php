<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Schema;

$imagesDir = public_path('images/products');
if (! is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

function downloadFile($ch, $url, $destination)
{
    if (file_exists($destination) && filesize($destination) > 5000) {
        return true;
    }
    curl_setopt($ch, CURLOPT_URL, $url);
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $size = strlen($data);
    if ($httpCode == 200 && $size > 5000) {
        file_put_contents($destination, $data);

        return true;
    }

    return false;
}

$products = Product::all();
echo 'Found '.$products->count()." products in DB.\n\n";

Schema::disableForeignKeyConstraints();
ProductImage::truncate();
Schema::enableForeignKeyConstraints();

foreach ($products as $product) {
    // Extract set number from SKU or Name
    preg_match('/(\d{4,5})/', $product->sku.' '.$product->name, $matches);
    $setNum = $matches[1] ?? null;

    if (! $setNum) {
        echo "⚠ No set number found for Product #{$product->id}: {$product->name}\n";

        continue;
    }

    echo "Processing Product #{$product->id}: {$product->name} (Set #{$setNum})\n";

    // 1. Download Main Image (Prefer Rebrickable high-res set image, fallback to Bricklink)
    $mainFilename = "lego-{$setNum}.jpg";
    $mainPath = $imagesDir.'/'.$mainFilename;
    $mainUrl = "https://cdn.rebrickable.com/media/sets/{$setNum}-1.jpg";
    $downloaded = downloadFile($ch, $mainUrl, $mainPath);

    if (! $downloaded) {
        $fallbackUrl = "https://img.bricklink.com/ItemImage/SN/0/{$setNum}-1.png";
        $downloaded = downloadFile($ch, $fallbackUrl, $mainPath);
    }

    if ($downloaded) {
        $product->image = '/images/products/'.$mainFilename;
        $product->save();
        echo "  ✓ Main image saved: {$mainFilename} (".number_format(filesize($mainPath))." bytes)\n";
    } else {
        echo "  ✗ Failed to download main image for {$setNum}\n";
    }

    // 2. Download Gallery Images (Box Art & Model Views)
    $galleryFiles = [];

    // Gallery 1: Bricklink Original Box Art
    $boxFilename = "lego-{$setNum}-box.png";
    $boxPath = $imagesDir.'/'.$boxFilename;
    $boxUrl = "https://img.bricklink.com/ItemImage/ON/0/{$setNum}-1.png";
    if (downloadFile($ch, $boxUrl, $boxPath)) {
        $galleryFiles[] = '/images/products/'.$boxFilename;
        echo "  ✓ Box image saved: {$boxFilename} (".number_format(filesize($boxPath))." bytes)\n";
    }

    // Gallery 2: Bricklink Item Set PNG
    $modelFilename = "lego-{$setNum}-model.png";
    $modelPath = $imagesDir.'/'.$modelFilename;
    $modelUrl = "https://img.bricklink.com/ItemImage/SN/0/{$setNum}-1.png";
    if (downloadFile($ch, $modelUrl, $modelPath)) {
        $galleryFiles[] = '/images/products/'.$modelFilename;
        echo "  ✓ Model image saved: {$modelFilename} (".number_format(filesize($modelPath))." bytes)\n";
    }

    // Save gallery images in product_images table
    $sort = 1;
    // Add main image as first gallery image
    ProductImage::create([
        'product_id' => $product->id,
        'image_path' => $product->image,
        'sort_order' => $sort++,
    ]);

    foreach ($galleryFiles as $gPath) {
        if ($gPath !== $product->image) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $gPath,
                'sort_order' => $sort++,
            ]);
        }
    }

    echo '  ✓ Total '.$sort - 1 ." gallery images registered in database.\n\n";
}

curl_close($ch);

echo "All real product images downloaded and database records updated successfully!\n";
