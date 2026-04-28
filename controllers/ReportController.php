<?php

class ReportController
{
    private TimeLogModel $timeLog;
    private TaskModel $task;

    public function __construct()
    {
        $this->timeLog = new TimeLogModel();
        $this->task    = new TaskModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId = Auth::id();
        $year   = (int) ($_GET['year']  ?? date('Y'));
        $month  = (int) ($_GET['month'] ?? date('n'));

        $weeklyStats  = $this->timeLog->getWeeklyStats($userId);
        $monthlyStats = $this->timeLog->getMonthlyStats($userId, $year, $month);
        $taskCounts   = $this->task->countByStatus($userId);

        require __DIR__ . '/../views/reports/index.php';
    }
}
