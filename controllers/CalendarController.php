<?php

class CalendarController
{
    private ScheduleModel $schedule;

    public function __construct()
    {
        $this->schedule = new ScheduleModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId = Auth::id();
        $year   = (int) ($_GET['year']  ?? date('Y'));
        $month  = (int) ($_GET['month'] ?? date('n'));

        if ($month < 1)  { $month = 12; $year--; }
        if ($month > 12) { $month = 1;  $year++; }

        $schedules = $this->schedule->getByMonth($userId, $year, $month);

        $schedulesMap = [];
        foreach ($schedules as $sched) {
            $day = (int) date('j', strtotime($sched['date']));
            $schedulesMap[$day][] = $sched;
        }

        require __DIR__ . '/../views/calendar/index.php';
    }

    public function getDay(): void
    {
        Auth::require();
        $userId = Auth::id();
        $date   = $_GET['date'] ?? date('Y-m-d');
        $schedules = $this->schedule->getByDate($userId, $date);
        json_response(['success' => true, 'data' => $schedules, 'date' => $date]);
    }
}
