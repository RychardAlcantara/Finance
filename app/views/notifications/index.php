<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Notificações</h1>
        <p class="page-subtitle">Avisos importantes sobre suas finanças.</p>
    </div>
    <?php if (!empty($notifications)): ?>
    <form method="POST" action="<?= url('notifications/markAllRead') ?>">
        <?= csrf_field() ?>
        <button class="btn btn-light" type="submit"><i class="fa-solid fa-check-double me-1"></i> Marcar todas como lidas</button>
    </form>
    <?php endif; ?>
</div>

<?php
$typeIcons = [
    'invoice_due_soon' => ['fa-file-invoice-dollar', 'bg-soft-warning'],
    'invoice_overdue'  => ['fa-triangle-exclamation', 'bg-soft-danger'],
    'card_limit'       => ['fa-credit-card', 'bg-soft-danger'],
    'goal_completed'   => ['fa-trophy', 'bg-soft-success'],
    'bill_due'         => ['fa-calendar-days', 'bg-soft-info'],
];
?>

<?php if (empty($notifications)): ?>
    <div class="empty-state"><i class="fa-solid fa-bell"></i><h5>Nenhuma notificação</h5><p class="small">Você está em dia! Novos avisos aparecerão aqui.</p></div>
<?php else: ?>
<div class="card-surface p-2" data-aos="fade-up">
    <?php foreach ($notifications as $n): [$icon, $bg] = $typeIcons[$n['type']] ?? ['fa-bell', 'bg-soft-primary']; ?>
        <div class="d-flex align-items-start gap-3 p-3 <?= !$n['is_read'] ? 'bg-body-tertiary' : '' ?>" style="border-radius:12px;">
            <span class="stat-icon <?= $bg ?>" style="width:40px;height:40px;flex-shrink:0;"><i class="fa-solid <?= $icon ?>"></i></span>
            <div class="flex-grow-1">
                <div class="fw-semibold"><?= e($n['title']) ?> <?php if (!$n['is_read']): ?><span class="color-dot bg-primary"></span><?php endif; ?></div>
                <div class="small text-muted"><?= e($n['message']) ?></div>
                <div class="small text-muted mt-1"><?= formatDate($n['created_at'], 'd/m/Y H:i') ?></div>
            </div>
            <div class="d-flex flex-column gap-1">
                <?php if ($n['link']): ?><a href="<?= e($n['link']) ?>" class="btn-icon" style="width:32px;height:32px;" title="Ver"><i class="fa-solid fa-arrow-right"></i></a><?php endif; ?>
                <?php if (!$n['is_read']): ?>
                    <form method="POST" action="<?= url('notifications/markRead/' . $n['id']) ?>">
                        <?= csrf_field() ?>
                        <button class="btn-icon" style="width:32px;height:32px;" type="submit" title="Marcar como lida"><i class="fa-solid fa-check"></i></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
