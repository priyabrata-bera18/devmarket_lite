<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

$dev = Registration::where('role', 'developer')->first();
$buyer = Registration::where('role', 'buyer')->first();
$conv = Conversation::firstOrCreate([
    'buyer_id' => $buyer->id,
    'developer_id' => $dev->id,
]);

$msg = Message::create([
    'conversation_id' => $conv->id,
    'sender_id' => $buyer->id,
    'recipient_id' => $dev->id,
    'body' => 'Probe broadcast test',
]);

echo "Created test message ID: " . $msg->id . PHP_EOL;

echo "Before broadcast: jobs count = " . DB::table('jobs')->count() . PHP_EOL;

try {
    broadcast(new MessageSent($msg))->toOthers();
    echo "broadcast(new MessageSent(\$msg))->toOthers() succeeded." . PHP_EOL;
} catch (\Throwable $e) {
    echo "broadcast error: " . $e->getMessage() . PHP_EOL;
}

echo "After broadcast: jobs count = " . DB::table('jobs')->count() . PHP_EOL;

$jobs = DB::table('jobs')->get();
foreach ($jobs as $job) {
    echo "Job queue: {$job->queue}, attempts: {$job->attempts}" . PHP_EOL;
    $payload = json_decode($job->payload, true);
    echo "Job displayName: " . ($payload['displayName'] ?? 'N/A') . PHP_EOL;
}

$msg->delete();

