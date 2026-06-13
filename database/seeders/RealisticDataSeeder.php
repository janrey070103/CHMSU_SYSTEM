<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use App\Models\Location;
use App\Models\ServiceRequest;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RealisticDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requesters = User::whereHas('role', function ($q) {
            $q->where('name', 'Requester');
        })->get();

        $adminsStaff = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['Admin', 'Staff']);
        })->get();

        $units = Unit::all();
        $locations = Location::all();

        if ($requesters->isEmpty() || $adminsStaff->isEmpty() || $units->isEmpty() || $locations->isEmpty()) {
            $this->command->warn('Prerequisite data missing (Users/Units/Locations). Ensure DatabaseSeeder is run first.');
            return;
        }

        $types = ['Hardware Issue', 'Software Issue', 'Network/Internet', 'Account Access', 'Equipment Setup'];
        $priorities = ['Low', 'Medium', 'High', 'Urgent'];

        // Generate requests for the past 45 days
        $startDate = Carbon::now()->subDays(45);
        $endDate = Carbon::now();

        $totalRequestsToGenerate = 80;

        $this->command->info("Generating {$totalRequestsToGenerate} realistic service requests and tasks over the last 45 days...");

        for ($i = 0; $i < $totalRequestsToGenerate; $i++) {
            // Random timestamp between startDate and endDate
            $createdAt = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));

            $requester = $requesters->random();
            $unit = $units->random();
            $location = $locations->random();

            $isCompleted = $createdAt->copy()->addDays(rand(1, 10))->isPast(); // Some older ones are closed
            $status = $isCompleted ? 'Closed' : (rand(0, 1) ? 'In Progress' : 'Submitted');
            $priority = $priorities[array_rand($priorities)];

            $req = ServiceRequest::create([
                'requester_id' => $requester->id,
                'unit_id' => $unit->id,
                'location_id' => $location->id,
                'type' => $types[array_rand($types)],
                'title' => 'Issue with ' . Str::random(5) . ' setup',
                'description' => 'Automatically generated realistic test data.',
                'priority' => $priority,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $isCompleted ? $createdAt->copy()->addDays(rand(1, 5)) : $createdAt,
            ]);

            // If it's closed or in progress, it should have a task
            if ($status !== 'Submitted') {
                $taskCreatedAt = $createdAt->copy()->addHours(rand(1, 24));
                $taskStatus = $status === 'Closed' ? 'Completed' : (rand(0, 1) ? 'In Progress' : 'Pending');

                $task = Task::create([
                    'service_request_id' => $req->id,
                    'assignee_id' => $adminsStaff->random()->id,
                    'title' => 'Fix ' . $req->title,
                    'description' => 'Fixing issue reported by unit.',
                    'priority' => $priority,
                    'status' => $taskStatus,
                    'due_datetime' => $taskCreatedAt->copy()->addDays(rand(1, 7)),
                    'created_at' => $taskCreatedAt,
                    'updated_at' => $taskStatus === 'Completed' ? $taskCreatedAt->copy()->addDays(rand(1, 5)) : $taskCreatedAt,
                ]);

                // Also attach to task_user pivot for the multi-assign functionality handled in modern app
                $shuffledAssignees = $adminsStaff->shuffle();
                $randomAssignees = $shuffledAssignees->take(rand(1, min(2, $adminsStaff->count())));
                foreach ($randomAssignees as $admin) {
                    $task->assignees()->attach($admin->id);
                }
            }
        }

        $this->command->info('Realistic data successfully seeded!');
    }
}
