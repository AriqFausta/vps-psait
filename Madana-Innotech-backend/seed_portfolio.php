<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$db = $app->make('Illuminate\Database\DatabaseManager');

// Clear portofolio table
$db->table('portofolio')->truncate();
echo "✓ Portofolio table cleared\n";

// Seed data
$seeder = $app->make('Database\Seeders\PortofolioSeeder');
$seeder->run();
echo "✓ Portofolio data seeded\n";
