<?php

use App\Models\Portofolio;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check portfolio data
$portfolio = DB::table('portofolio')->first();

if ($portfolio) {
    echo "✓ Portfolio data exists\n";
    echo "ID: " . $portfolio->id . "\n";
    echo "Title: " . $portfolio->title . "\n";
    echo "Has client_name: " . (!empty($portfolio->client_name) ? "Yes" : "No") . "\n";
    echo "Has overview: " . (!empty($portfolio->overview) ? "Yes" : "No") . "\n";
    echo "Has deliverables: " . (!empty($portfolio->deliverables) ? "Yes" : "No") . "\n";
    echo "\nTotal portfolios: " . DB::table('portofolio')->count() . "\n";
} else {
    echo "✗ No portfolio data found\n";
}
