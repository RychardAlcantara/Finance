<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Models\Invoice;
use App\Models\Transaction;
use DateTime;

class CalendarController extends Controller
{
    public function __construct()
    {
        AuthMiddleware::handle();
    }

    public function index()
    {
        $userId = $this->userId();

        $year = (int) ($this->input('year') ?: date('Y'));
        $month = (int) ($this->input('month') ?: date('n'));

        if ($month < 1) { $month = 12; $year--; }
        if ($month > 12) { $month = 1; $year++; }

        $transactions = (new Transaction())->forCalendar($userId, $year, $month);
        $invoices = (new Invoice())->forCalendar($userId, $year, $month);

        $days = [];
        foreach ($transactions as $t) {
            $day = (int) date('j', strtotime($t['date']));
            $days[$day][] = [
                'type'  => $t['type'],
                'label' => $t['description'],
                'amount'=> $t['amount'],
                'color' => $t['type'] === 'receita' ? '#10B981' : '#EF4444',
                'icon'  => $t['type'] === 'receita' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down',
            ];
        }
        foreach ($invoices as $inv) {
            $day = (int) date('j', strtotime($inv['due_date']));
            $days[$day][] = [
                'type'  => 'fatura',
                'label' => 'Fatura ' . $inv['card_name'],
                'amount'=> $inv['total_amount'] - $inv['paid_amount'],
                'color' => $inv['card_color'],
                'icon'  => 'fa-credit-card',
            ];
        }

        $firstDay = new DateTime("$year-$month-01");
        $daysInMonth = (int) $firstDay->format('t');
        $startWeekday = (int) $firstDay->format('w'); // 0 = domingo

        $this->view('calendar/index', [
            'pageTitle'     => 'Calendário financeiro',
            'year'          => $year,
            'month'         => $month,
            'daysInMonth'   => $daysInMonth,
            'startWeekday'  => $startWeekday,
            'days'          => $days,
            'today'         => (int) date('j'),
            'isCurrentMonth'=> (int) date('Y') === $year && (int) date('n') === $month,
        ]);
    }
}
