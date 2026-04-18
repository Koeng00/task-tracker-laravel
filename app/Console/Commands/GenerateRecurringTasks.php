<?php

namespace App\Console\Commands;

use App\Enums\TaskFrequency;
use App\Models\RecurringTask;
use App\Models\Task;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Str;

#[Signature('app:generate-recurring-tasks')]
#[Description('Generate recurring tasks')]
class GenerateRecurringTasks extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {

        // 1. Determine which date we`re generating the tasks for (default it to today)
        $targetDate = today();

        // 2. Find all recurring tasks that are with their date range and are not marked as soft deleted
        $recurringTaskQuery = RecurringTask::query()
            ->where(fn ($query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
            ->where(fn ($query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
            ->whereDoesntHave('tasks', fn ($q) => $q->whereDate('task_date', $targetDate)); // 4. Verify we have not already generate this task to prevent duplicates
        $totalRecurringTasks = $recurringTaskQuery->count();
        if (! $totalRecurringTasks) {
            $this->info('No active recurring tasks found.');

            return self::FAILURE;
        }
        $this->info('Processing '.$totalRecurringTasks.' recurring task templates...');

        $created = 0;
        $skipped = 0;
        $recurringTaskQuery->chunkById(
            250,
            function (Collection $recurringTasks) use ($targetDate, &$skipped, &$created) {
                try {
                    $insertTaskBatch = [];

                    foreach ($recurringTasks as $recurringTask) {
                        try {
                            // 3. For each recurring template, check if we should generate a task for this date based on frequency rules
                            if (! $this->isRecurringTaskDue($recurringTask, $targetDate)) {
                                $skipped++;

                                continue;
                            }

                            $now = new DateTime;
                            // 5. Create the task instance
                            $insertTaskBatch[] = [
                                'uuid' => (string) Str::uuid7(),
                                'user_id' => $recurringTask->user_id,
                                'category_id' => $recurringTask->category_id,
                                'title' => $recurringTask->title,
                                'description' => $recurringTask->description,
                                'recurring_task_id' => $recurringTask->id,
                                'task_date' => $targetDate,
                                'created_at' => $now,
                                'updated_at' => $now,

                            ];
                        } catch (Exception $e) {
                            report($e);
                        }
                    }

                    if ($insertTaskBatch) {
                        Task::insert($insertTaskBatch);
                        $created += count($insertTaskBatch);
                    }
                } catch (Exception $e) {
                    report($e);
                }
            });

        // 7. Output feedback so we know what happend
        $this->info('Created '.$created.' recurring tasks.');

        if ($skipped > 0) {
            $this->warn('Skipped '.$skipped.' recurring tasks.');
        }

        $this->newLine();

        return self::SUCCESS;
    }

    private function isRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate)
    {
        return match ($recurringTask->frequency) {
            TaskFrequency::Daily => true,
            TaskFrequency::Weekdays => $targetDate->isWeekend(),
            TaskFrequency::Weekly => $this->isWeeklyRecurringTaskDue($recurringTask, $targetDate),
            TaskFrequency::Monthly => $this->isMonthlyRecurringTaskDue($recurringTask, $targetDate),
            default => false
        };
    }

    private function isWeeklyRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate): bool
    {
        $config = $recurringTask->frequency_config;
        if (! $config || ! isset($config['days']) || ! is_array($config['days'])) {
            return false;
        }

        return in_array(strtolower($targetDate->englishDayOfWeek), $config['days']);
    }

    private function isMonthlyRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate)
    {
        $config = $recurringTask->frequency_config;
        if (! $config || ! isset($config['day'])) {
            return false;
        }

        $dayOfMonth = min($config['day'], $targetDate->daysInMonth());

        return $targetDate->day === $dayOfMonth;
    }
}
