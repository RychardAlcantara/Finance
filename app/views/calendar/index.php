<?php
$prevMonth = $month - 1; $prevYear = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }
$nextMonth = $month + 1; $nextYear = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }
$weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
?>
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Calendário financeiro</h1>
        <p class="page-subtitle">Receitas, despesas, faturas e vencimentos de <?= monthName($month) ?>/<?= $year ?>.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('calendar?year=' . $prevYear . '&month=' . $prevMonth) ?>" class="btn-icon"><i class="fa-solid fa-chevron-left"></i></a>
        <a href="<?= url('calendar') ?>" class="btn btn-light">Hoje</a>
        <a href="<?= url('calendar?year=' . $nextYear . '&month=' . $nextMonth) ?>" class="btn-icon"><i class="fa-solid fa-chevron-right"></i></a>
    </div>
</div>

<div class="card-surface p-3 mb-3 d-flex flex-wrap gap-3 small">
    <span><span class="color-dot" style="background:#10B981"></span> Receita</span>
    <span><span class="color-dot" style="background:#EF4444"></span> Despesa</span>
    <span><span class="color-dot" style="background:#635BFF"></span> Fatura de cartão</span>
</div>

<div class="card-surface p-3" data-aos="fade-up">
    <div class="row g-0 text-center small fw-bold text-muted mb-2">
        <?php foreach ($weekdays as $w): ?><div class="col"><?= $w ?></div><?php endforeach; ?>
    </div>
    <div class="row g-1">
        <?php for ($i = 0; $i < $startWeekday; $i++): ?>
            <div class="col" style="flex:0 0 calc(100%/7);max-width:calc(100%/7);"><div style="min-height:90px;"></div></div>
        <?php endfor; ?>

        <?php for ($day = 1; $day <= $daysInMonth; $day++):
            $isToday = $isCurrentMonth && $day === $today;
            $events = $days[$day] ?? [];
        ?>
        <div class="col" style="flex:0 0 calc(100%/7);max-width:calc(100%/7);">
            <div class="p-2" style="min-height:90px;border-radius:12px;<?= $isToday ? 'background:var(--primary-soft);' : '' ?>">
                <div class="small fw-<?= $isToday ? 'bold' : 'normal' ?> <?= $isToday ? 'text-primary' : 'text-muted' ?> mb-1"><?= $day ?></div>
                <?php foreach (array_slice($events, 0, 3) as $ev): ?>
                    <div class="small text-truncate mb-1" style="color:<?= e($ev['color']) ?>" title="<?= e($ev['label']) ?> - <?= formatMoney($ev['amount']) ?>">
                        <i class="fa-solid <?= e($ev['icon']) ?> me-1" style="font-size:.65rem;"></i><?= e(mb_strimwidth($ev['label'], 0, 10, '…')) ?>
                    </div>
                <?php endforeach; ?>
                <?php if (count($events) > 3): ?><div class="small text-muted">+<?= count($events) - 3 ?> mais</div><?php endif; ?>
            </div>
        </div>
        <?php endfor; ?>
    </div>
</div>
