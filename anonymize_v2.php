<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use App\Models\YogaClass;
use App\Models\Plan;
use Illuminate\Support\Str;

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting v2 data anonymization...\n";

// 1. Force Phone numbers to be fixed and ensure it saves
$users = User::all();
foreach ($users as $user) {
    if ($user->email === 'csenerds@gmail.com') continue;
    
    // Explicitly set phone to a masked version
    $user->phone = '+9199999' . rand(10000, 99999);
    $user->save();
}
echo "User phones updated.\n";

// 2. Anonymize actual YogaClass model
if (class_exists(YogaClass::class)) {
    $classes = YogaClass::all();
    $classNames = ['Hatha Yoga Focus', 'Vinyasa Flow Series', 'Restorative Evening Yoga', 'Morning Power Yoga'];
    foreach ($classes as $idx => $class) {
        $name = $classNames[$idx % count($classNames)] . " #" . rand(10, 99);
        $class->update([
            'name' => $name,
            'description' => 'A structured and relaxing session suitable for practitioners of all levels.'
        ]);
    }
    echo "Yoga Classes anonymized.\n";
}

// 3. Anonymize Plans structure
$plans = Plan::all();
$planData = [
    ['name' => 'Demo Basic Plan', 'validity_days' => 15, 'price' => 999],
    ['name' => 'Demo Pro Plan', 'validity_days' => 30, 'price' => 2999],
    ['name' => 'Demo Premium Plan', 'validity_days' => 90, 'price' => 5999],
    ['name' => 'Demo Elite Plan', 'validity_days' => 180, 'price' => 9999],
];

foreach ($plans as $idx => $plan) {
    $data = $planData[$idx % count($planData)];
    $plan->update([
         'name' => $data['name'],
         'validity_days' => $data['validity_days'],
         'price' => $data['price'],
    ]);
}
echo "Plans anonymized.\n";

echo "Done.\n";
