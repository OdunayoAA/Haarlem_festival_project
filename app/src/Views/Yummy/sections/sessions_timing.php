<?php
// Expects $data['sessions'] as Session[] or associative arrays.
$sessions = $data['sessions'] ?? [];
?>

<section id="sessions" class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Sessions</h2>
            <span class="text-muted small">Available / Total</span>
        </div>

        <?php if (empty($sessions)): ?>
            <p class="text-muted">No sessions scheduled yet.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($sessions as $s): ?>
                    <?php
                        $start = $s instanceof \App\Models\Session ? $s->startTime      : ($s['start_time']      ?? '');
                        $end   = $s instanceof \App\Models\Session ? $s->endTime        : ($s['end_time']        ?? '');
                        $avail = $s instanceof \App\Models\Session ? $s->availableSeats : ($s['available_seats'] ?? 0);
                        $total = $s instanceof \App\Models\Session ? $s->totalSeats     : ($s['total_seats']     ?? 0);
                    ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold"><?php echo date('M j, H:i', strtotime($start)); ?></span>
                                    <span class="text-muted small">to <?php echo date('H:i', strtotime($end)); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-success fw-semibold">
                                        <?php echo (int)$avail; ?> / <?php echo (int)$total; ?> seats
                                    </span>
                                    <button class="btn btn-brand btn-sm">Book</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
