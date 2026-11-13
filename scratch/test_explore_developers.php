<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Project;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

echo "=== DevMarket Lite Explore Developers Automated Verification ===" . PHP_EOL;

$passCount = 0;
$failCount = 0;

function assertCondition($name, $condition) {
    global $passCount, $failCount;
    if ($condition) {
        echo "[PASS] $name" . PHP_EOL;
        $passCount++;
    } else {
        echo "[FAIL] $name" . PHP_EOL;
        $failCount++;
    }
}

// -------------------------------------------------------------
// 1. Setup Test Users & Categories & Projects
// -------------------------------------------------------------
echo PHP_EOL . "--- 1. Setting Up Test Data ---" . PHP_EOL;

// Find or create test buyer
$testBuyer = Registration::where('email', 'test_exp_buyer@devmarket.test')->first();
if (!$testBuyer) {
    $testBuyer = Registration::create([
        'name' => 'Explore Buyer Test',
        'email' => 'test_exp_buyer@devmarket.test',
        'phone' => '9876543210',
        'password' => Hash::make('password123'),
        'role' => 'buyer',
        'status' => 1,
        'country_code' => 'US',
        'currency_code' => 'USD',
        'email_verified_at' => now(),
    ]);
}

// Find or create test developer 1 (Nexus Dev)
$testDev1 = Registration::where('email', 'test_dev_alex@devmarket.test')->first();
if (!$testDev1) {
    $testDev1 = Registration::create([
        'name' => 'Alex Developer',
        'email' => 'test_dev_alex@devmarket.test',
        'phone' => '9876543211',
        'password' => Hash::make('password123'),
        'role' => 'developer',
        'status' => 1,
        'country_code' => 'IN',
        'currency_code' => 'INR',
        'email_verified_at' => now(),
    ]);
}

// Find or create test developer 2 (Inactive dev - should NOT show)
$testDevInactive = Registration::where('email', 'test_dev_inactive@devmarket.test')->first();
if (!$testDevInactive) {
    $testDevInactive = Registration::create([
        'name' => 'Inactive Developer',
        'email' => 'test_dev_inactive@devmarket.test',
        'phone' => '9876543212',
        'password' => Hash::make('password123'),
        'role' => 'developer',
        'status' => 0, // Inactive
        'country_code' => 'CA',
        'currency_code' => 'CAD',
        'email_verified_at' => now(),
    ]);
}

$categoryLaravel = Category::where('slug', 'laravel')->first();
if (!$categoryLaravel) {
    $categoryLaravel = Category::create([
        'name' => 'Laravel',
        'slug' => 'laravel',
        'description' => 'Laravel PHP framework',
        'status' => 'approved',
    ]);
}

// Create an approved project for developer 1
$testProject = Project::where('slug', 'alex-crm-starter')->first();
if (!$testProject) {
    $testProject = Project::create([
        'developer_id' => $testDev1->id,
        'category_id' => $categoryLaravel->id,
        'title' => 'Alex CRM Starter',
        'slug' => 'alex-crm-starter',
        'description' => 'A clean turnkey CRM dashboard boilerplate.',
        'price' => 49.00,
        'currency' => 'USD',
        'status' => 'approved',
    ]);
}

assertCondition("Test buyer created/verified (#{$testBuyer->id})", $testBuyer && $testBuyer->role === 'buyer');
assertCondition("Test active developer created/verified (#{$testDev1->id})", $testDev1 && $testDev1->role === 'developer');
assertCondition("Test approved project linked (#{$testProject->id})", $testProject && (int) $testProject->developer_id === (int) $testDev1->id);

// -------------------------------------------------------------
// 2. Controller & Listing Tests
// -------------------------------------------------------------
echo PHP_EOL . "--- 2. Directory Controller Index & Filters ---" . PHP_EOL;

$controller = new \App\Http\Controllers\DeveloperDirectoryController();

// A. Test basic index
$req = Request::create('/developers', 'GET');
$view = $controller->index($req);
$devList = $view->getData()['developers'];

$hasDev1 = false;
$hasInactive = false;
foreach ($devList as $d) {
    if ($d->id === $testDev1->id) $hasDev1 = true;
    if ($d->id === $testDevInactive->id) $hasInactive = true;
}

assertCondition("Active developer is in listing", $hasDev1);
assertCondition("Inactive developer (status=0) is excluded", !$hasInactive);

// B. Test Search by Name
$reqSearch = Request::create('/developers', 'GET', ['search' => 'Alex']);
$viewSearch = $controller->index($reqSearch);
$searchList = $viewSearch->getData()['developers'];
assertCondition("Search by name 'Alex' finds developer", $searchList->contains('id', $testDev1->id));

$reqSearchNone = Request::create('/developers', 'GET', ['search' => 'NonExistentZxy123']);
$viewSearchNone = $controller->index($reqSearchNone);
assertCondition("Search for non-existent name returns empty", $viewSearchNone->getData()['developers']->count() === 0);

// C. Test Filter by Technology
$reqTech = Request::create('/developers', 'GET', ['technology' => 'laravel']);
$viewTech = $controller->index($reqTech);
assertCondition("Filter by technology 'laravel' includes Alex (has approved Laravel project)", $viewTech->getData()['developers']->contains('id', $testDev1->id));

// -------------------------------------------------------------
// 3. Developer Profile Show Method & Eager Loading
// -------------------------------------------------------------
echo PHP_EOL . "--- 3. Developer Profile Page Show Method ---" . PHP_EOL;

$viewShow = $controller->show($testDev1->id);
$showData = $viewShow->getData();
assertCondition("Profile view loads correct developer", (int) $showData['developer']->id === (int) $testDev1->id);
assertCondition("Profile view includes developer's approved projects", $showData['projects']->contains('id', $testProject->id));
assertCondition("Profile view extracts technology tags correctly", $showData['developerTechnologies']->contains('slug', 'laravel'));

// Test showing inactive developer throws 404
$inactiveFailed = false;
try {
    $controller->show($testDevInactive->id);
} catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
    $inactiveFailed = true;
}
assertCondition("Accessing inactive developer profile aborts with 404", $inactiveFailed);

// -------------------------------------------------------------
// 4. Contact Developer Messaging Integration
// -------------------------------------------------------------
echo PHP_EOL . "--- 4. Contact Developer Messaging Integration ---" . PHP_EOL;

$msgController = new \App\Http\Controllers\MessageController();

// A. Buyer contacts developer from Directory Card (General message, no project)
Auth::guard('test')->setUser($testBuyer);

$startReq = Request::create('/messages/start', 'POST', [
    'developer_id' => $testDev1->id,
    'body' => 'Hello Alex, I want to discuss custom software development for my company.',
]);
$startReq->headers->set('Accept', 'application/json');

$response = $msgController->start($startReq);
$resData = json_decode($response->getContent(), true);

assertCondition("Buyer can initiate conversation via messages.start", $resData && !empty($resData['success']) && !empty($resData['conversation_id']));

$convId = $resData['conversation_id'] ?? null;
$createdConv = Conversation::find($convId);
assertCondition("Conversation created with correct buyer and developer IDs", $createdConv && (int) $createdConv->buyer_id === (int) $testBuyer->id && (int) $createdConv->developer_id === (int) $testDev1->id);

// B. Duplicate conversation prevention
$startReq2 = Request::create('/messages/start', 'POST', [
    'developer_id' => $testDev1->id,
    'body' => 'Second message from buyer.',
]);
$startReq2->headers->set('Accept', 'application/json');
$response2 = $msgController->start($startReq2);
$resData2 = json_decode($response2->getContent(), true);
assertCondition("Duplicate conversation prevention returns existing conversation ID", $resData2 && $resData2['conversation_id'] === $convId);

// C. Contact Developer with Project Context
$startReqProject = Request::create('/messages/start', 'POST', [
    'developer_id' => $testDev1->id,
    'project_id' => $testProject->id,
    'body' => 'Inquiring specifically about Alex CRM Starter.',
]);
$startReqProject->headers->set('Accept', 'application/json');
$resProj = $msgController->start($startReqProject);
$resProjData = json_decode($resProj->getContent(), true);
$projConv = Conversation::find($resProjData['conversation_id'] ?? 0);
assertCondition("Project-scoped conversation preserves project_id correctly", $projConv && (int) $projConv->project_id === (int) $testProject->id);

// D. Self-messaging prevention
Auth::guard('test')->setUser($testDev1);
$selfReq = Request::create('/messages/start', 'POST', [
    'developer_id' => $testDev1->id,
    'body' => 'Cannot message myself',
]);
$selfReq->headers->set('Accept', 'application/json');
$selfRes = $msgController->start($selfReq);
assertCondition("Self-messaging is blocked with 422", $selfRes->getStatusCode() === 422);

// -------------------------------------------------------------
// 5. Cleanup Test Data
// -------------------------------------------------------------
echo PHP_EOL . "--- 5. Cleanup ---" . PHP_EOL;

if ($convId) {
    Message::where('conversation_id', $convId)->delete();
    Conversation::where('id', $convId)->delete();
}
if (!empty($resProjData['conversation_id'])) {
    Message::where('conversation_id', $resProjData['conversation_id'])->delete();
    Conversation::where('id', $resProjData['conversation_id'])->delete();
}
$testProject->delete();
$testBuyer->delete();
$testDev1->delete();
$testDevInactive->delete();

echo "[DONE] Test data cleaned." . PHP_EOL;

echo PHP_EOL . ">>> RESULTS: {$passCount} Passed, {$failCount} Failed <<<" . PHP_EOL;
