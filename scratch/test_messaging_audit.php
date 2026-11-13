<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

echo "=== DevMarket Lite Messaging Real-Time & Presence Audit Verification ===" . PHP_EOL;

$pass = 0;
$fail = 0;

function check($title, $condition) {
    global $pass, $fail;
    if ($condition) {
        echo "[PASS] {$title}" . PHP_EOL;
        $pass++;
    } else {
        echo "[FAIL] {$title}" . PHP_EOL;
        $fail++;
    }
}

// 1. Verify MessageSent implements ShouldBroadcastNow (Zero-delay delivery)
$reflection = new ReflectionClass(MessageSent::class);
$implementsNow = $reflection->implementsInterface(\Illuminate\Contracts\Broadcasting\ShouldBroadcastNow::class);
check("MessageSent implements ShouldBroadcastNow (Zero delay, no queue worker bottleneck)", $implementsNow);

// 2. Setup Test Users
$buyer = Registration::where('email', 'audit_buyer@devmarket.test')->first();
if (!$buyer) {
    $buyer = Registration::create([
        'name' => 'Audit Buyer',
        'email' => 'audit_buyer@devmarket.test',
        'phone' => '9998887771',
        'password' => Hash::make('secret123'),
        'role' => 'buyer',
        'status' => 1,
        'country_code' => 'US',
        'currency_code' => 'USD',
        'email_verified_at' => now(),
    ]);
}

$dev = Registration::where('email', 'audit_dev@devmarket.test')->first();
if (!$dev) {
    $dev = Registration::create([
        'name' => 'Audit Developer',
        'email' => 'audit_dev@devmarket.test',
        'phone' => '9998887772',
        'password' => Hash::make('secret123'),
        'role' => 'developer',
        'status' => 1,
        'country_code' => 'IN',
        'currency_code' => 'INR',
        'email_verified_at' => now(),
    ]);
}

$unrelated = Registration::where('email', 'audit_unrelated@devmarket.test')->first();
if (!$unrelated) {
    $unrelated = Registration::create([
        'name' => 'Audit Unrelated',
        'email' => 'audit_unrelated@devmarket.test',
        'phone' => '9998887773',
        'password' => Hash::make('secret123'),
        'role' => 'buyer',
        'status' => 1,
        'country_code' => 'GB',
        'currency_code' => 'GBP',
        'email_verified_at' => now(),
    ]);
}

// 3. Conversation & Channel Authorization Tests
$conv = Conversation::create([
    'buyer_id' => $buyer->id,
    'developer_id' => $dev->id,
    'last_message_at' => now(),
]);

check("Conversation created (#{$conv->id})", $conv && $conv->id > 0);

// Authorize buyer on private channel
Auth::guard('test')->setUser($buyer);
$authReqBuyer = Request::create('/broadcasting/auth', 'POST', [
    'channel_name' => 'private-conversation.' . $conv->id,
    'socket_id' => '1234.5678',
]);
$authResBuyer = app()->handle($authReqBuyer);
check("Buyer (#{$buyer->id}) authorized for private channel private-conversation.{$conv->id}", $authResBuyer->getStatusCode() === 200);

// Authorize developer on private channel
Auth::guard('test')->setUser($dev);
$authReqDev = Request::create('/broadcasting/auth', 'POST', [
    'channel_name' => 'private-conversation.' . $conv->id,
    'socket_id' => '1234.5679',
]);
$authResDev = app()->handle($authReqDev);
check("Developer (#{$dev->id}) authorized for private channel private-conversation.{$conv->id}", $authResDev->getStatusCode() === 200);

// Reject unrelated user on private channel
Auth::guard('test')->setUser($unrelated);
$authReqUnrelated = Request::create('/broadcasting/auth', 'POST', [
    'channel_name' => 'private-conversation.' . $conv->id,
    'socket_id' => '1234.5680',
]);
$authResUnrelated = app()->handle($authReqUnrelated);
check("Unrelated user (#{$unrelated->id}) rejected on private channel with 403", $authResUnrelated->getStatusCode() === 403);

// 4. Presence Channel Authorization Tests
Auth::guard('test')->setUser($buyer);
$authReqPresence = Request::create('/broadcasting/auth', 'POST', [
    'channel_name' => 'presence-online',
    'socket_id' => '1234.5681',
]);
$authResPresence = app()->handle($authReqPresence);
check("Buyer (#{$buyer->id}) authorized for presence-online channel", $authResPresence->getStatusCode() === 200);

$presenceData = json_decode($authResPresence->getContent(), true);
$channelData = json_decode($presenceData['channel_data'] ?? '{}', true);
$userInfo = $channelData['user_info'] ?? [];

check("Presence payload exposes user id and name", isset($userInfo['id']) && $userInfo['id'] === $buyer->id && $userInfo['name'] === $buyer->name);
check("Presence payload protects private data (no email)", !isset($userInfo['email']));
check("Presence payload protects private data (no phone)", !isset($userInfo['phone']));
check("Presence payload protects private data (no password)", !isset($userInfo['password']));

// 5. Immediate Broadcast Execution Test
$msgController = new \App\Http\Controllers\MessageController();
Auth::guard('test')->setUser($buyer);

$startJobCount = DB::table('jobs')->count();

$replyReq = Request::create("/messages/{$conv->id}", 'POST', [
    'body' => 'Real-time test message without refresh',
]);
$replyReq->headers->set('Accept', 'application/json');

$replyRes = $msgController->reply($replyReq, $conv->id);
$replyData = json_decode($replyRes->getContent(), true);

check("Message saved and reply returned 200 JSON", $replyRes->getStatusCode() === 200 && !empty($replyData['success']));

$endJobCount = DB::table('jobs')->count();
check("No queued jobs left in queue (immediate broadcast via ShouldBroadcastNow)", $endJobCount === $startJobCount);

$savedMsg = Message::where('conversation_id', $conv->id)->latest()->first();
check("Message persisted in database with correct conversation ID", $savedMsg && $savedMsg->body === 'Real-time test message without refresh');

// 6. Cleanup
Message::where('conversation_id', $conv->id)->delete();
$conv->delete();
$buyer->delete();
$dev->delete();
$unrelated->delete();

echo PHP_EOL . ">>> FINAL RESULTS: {$pass} Passed, {$fail} Failed <<<" . PHP_EOL;

