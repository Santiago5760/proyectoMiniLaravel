<?php
require __DIR__ . '/../vendor/autoload.php';
// Bootstrap the app
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;

$cats = Category::all()->toArray();
echo "Categories count: " . count($cats) . PHP_EOL;
foreach ($cats as $c) {
    echo "- [{$c['id']}] {$c['name']}\n";
}
