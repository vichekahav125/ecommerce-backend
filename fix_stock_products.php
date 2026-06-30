<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$seeded = [
  'Fresh Spinach Bunch' => 45,
  'Organic Veggie Box' => 30,
  'Carrot Bundle' => 60,
  'Bell Pepper Pack' => 40,
  'Tomato Basket' => 50,
  'Herb Mix Fresh' => 25,
  'Broccoli Crowns' => 35,
  'Lettuce Head' => 55,
  'Cucumber Pack' => 40,
];

foreach ($seeded as $name => $stock) {
  Product::where('name', $name)->update(['stock' => $stock]);
}
echo "Updated " . count($seeded) . " products\n";
