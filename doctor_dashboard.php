

<?php
// Doctor dashboard

require_once 'includes/language.php';

// Escape function
if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

$page_title = t('doctor_dashboard');
require 'includes/header.php';
?>

<h2 class="mb-3"><?= e(t('appointments_booked_with_me')) ?></h2>

<div class="row g-4">

    <!-- Sample appointment 1 -->
    <div class="col-md-6 col-lg-4">

        <div class="card h-100 shadow-sm">

            <div class="card-header d-flex justify-content-between">

                <strong>2026-11-25 &middot; 10:00</strong>

                <span class="badge bg-warning">
                    <?= e(t('pending')) ?>
                </span>

            </div>

            <div class="card-body">

                <h5 class="card-title">Ali Hassan</h5>

                <p class="mb-1">
                    <small class="text-muted">
                        <?= e(t('male')) ?> &middot;
                        <?= e(t('born')) ?> 1998-04-12 &middot;
                        &#128222; 0500000004
                    </small>
                </p>

                <p>
                    <strong><?= e(t('reason')) ?>:</strong>
                    Chest pain when running
                </p>

                <form method="POST" action="doctor_dashboard.php">

                    <input type="hidden" name="appointment_id" value="1">

                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="status">
                            <option value="pending" selected><?= e(t('pending')) ?></option>
                            <option value="confirmed"><?= e(t('confirmed')) ?></option>
                            <option value="completed"><?= e(t('completed')) ?></option>
                            <option value="cancelled"><?= e(t('cancelled')) ?></option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <textarea
                            class="form-control form-control-sm"
                            name="doctor_notes"
                            rows="2"
                            placeholder="<?= e(t('notes_for_patient')) ?>"
                        ></textarea>
                    </div>

                    <button class="btn btn-sm btn-primary w-100" type="submit">
                        <?= e(t('save')) ?>
                    </button>

                </form>

            </div>
        </div>
    </div>

    <!-- Sample appointment 2 -->
    <div class="col-md-6 col-lg-4">

        <div class="card h-100 shadow-sm">

            <div class="card-header d-flex justify-content-between">

                <strong>2026-11-27 &middot; 11:30</strong>

                <span class="badge bg-primary">
                    <?= e(t('confirmed')) ?>
                </span>

            </div>

            <div class="card-body">

                <h5 class="card-title">Mona Saleh</h5>

                <p class="mb-1">
                    <small class="text-muted">
                        <?= e(t('female')) ?> &middot;
                        <?= e(t('born')) ?> 1985-09-03 &middot;
                        &#128222; 0500000005
                    </small>
                </p>

                <p>
                    <strong><?= e(t('reason')) ?>:</strong>
                    Follow-up on blood pressure
                </p>

                <form method="POST" action="doctor_dashboard.php">

                    <input type="hidden" name="appointment_id" value="2">

                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="status">
                            <option value="pending"><?= e(t('pending')) ?></option>
                            <option value="confirmed" selected><?= e(t('confirmed')) ?></option>
                            <option value="completed"><?= e(t('completed')) ?></option>
                            <option value="cancelled"><?= e(t('cancelled')) ?></option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <textarea
                            class="form-control form-control-sm"
                            name="doctor_notes"
                            rows="2"
                            placeholder="<?= e(t('notes_for_patient')) ?>"
                        >Bring your last test results.</textarea>
                    </div>

                    <button class="btn btn-sm btn-primary w-100" type="submit">
                        <?= e(t('save')) ?>
                    </button>

                </form>

            </div>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>
