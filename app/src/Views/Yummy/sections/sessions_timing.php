<?php
// Expects $data['sessions'] as array of rows with start_time, end_time, total_seats, available_seats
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
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex flex-column gap-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold"><?php echo date('M j, H:i', strtotime($s['start_time'])); ?></span>
                                    <span class="text-muted small">to <?php echo date('H:i', strtotime($s['end_time'])); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-success fw-semibold">
                                        <?php echo (int)$s['available_seats']; ?> / <?php echo (int)$s['total_seats']; ?> seats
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
