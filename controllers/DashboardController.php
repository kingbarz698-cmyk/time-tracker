<?php

class DashboardController
{
    private ScheduleModel $schedule;
    private TaskModel $task;
    private TimeLogModel $timeLog;

    public function __construct()
    {
        $this->schedule = new ScheduleModel();
        $this->task     = new TaskModel();
        $this->timeLog  = new TimeLogModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId = Auth::id();

        $today          = date('Y-m-d');
        $todaySchedules = $this->schedule->getByDate($userId, $today);
        $pendingTasks   = $this->task->getPending($userId, 6);
        $taskCounts     = $this->task->countByStatus($userId);
        $todayTimeLogs  = $this->timeLog->getTodayTotal($userId);
        $activeTimer    = $this->timeLog->getActive($userId);
        $upcomingScheds = $this->schedule->getUpcoming($userId, 4);
        $categories     = $this->schedule->getCategories(); // untuk modal task

        $totalTaskCount  = array_sum($taskCounts);
        $doneCount       = $taskCounts['done'];
        $productivityPct = $totalTaskCount > 0 ? round(($doneCount / $totalTaskCount) * 100) : 0;

        $todayWorkSeconds  = 0;
        $todayStudySeconds = 0;
        foreach ($todayTimeLogs as $log) {
            if ($log['category_name'] === 'kerja')  $todayWorkSeconds  += (int) $log['total_seconds'];
            if ($log['category_name'] === 'kuliah') $todayStudySeconds += (int) $log['total_seconds'];
        }

        require __DIR__ . '/../views/dashboard/index.php';
    }
}
