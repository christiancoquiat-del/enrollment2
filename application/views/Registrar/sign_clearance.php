<div class="clearance-container">
    <?php if (isset($message)): ?>
        <p class="sy-notice"><strong><?= $message ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($assignment_notice)): ?>
        <p class="warning"><?= htmlspecialchars($assignment_notice) ?></p>
    <?php endif; ?>

    <?php if (!empty($students_grouped)): ?>
        <div class="students-grid">
            <?php foreach ($students_grouped as $group): ?>
                <div class="student-card">
                    <h4><?= htmlspecialchars($group['fullname']) ?></h4>
                    <div class="progress-bars">
                        <div class="progress-row">
                            <label>Faculty: <?= $group['faculty_complete'] ?>/<?= $group['total_enrollments'] ?></label>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?= ($group['faculty_complete'] / $group['total_enrollments'] * 100) ?>%"></div>
                            </div>
                        </div>
                        <div class="progress-row">
                            <label>Cashier: <?= $group['cashier_complete'] ?>/<?= $group['total_enrollments'] ?></label>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?= ($group['cashier_complete'] / $group['total_enrollments'] * 100) ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="action-row">
                        <?php $isSigned = isset($signed[$group['fullname']]) ?>
                        <input type="checkbox" 
                               class="clearance-toggle big-toggle" 
                               data-id="<?= key($group) ?>" 
                               id="toggle-<?= key($group) ?>"
                               <?= $isSigned ? 'checked' : '' ?>>
                        <label for="toggle-<?= key($group) ?>" class="toggle-label <?= $isSigned ? 'signed' : '' ?>">
                            <?= $isSigned ? 'SIGNED' : 'Sign Registrar Clearance' ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-data">No students eligible for clearance signing.</p>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('.clearance-toggle').on('change', function () {
    let student_id = $(this).data('id');
    let is_checked = $(this).is(':checked') ? 1 : 0;
    let $toggleLabel = $(this).siblings('.toggle-label');
    let $card = $(this).closest('.student-card');

    $.ajax({
        url: "<?= base_url('registrar/toggle_clearance') ?>",
        type: "POST",
        data: {
            student_id: student_id,
            status: is_checked
        },
        success: function (response) {
            try {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    if (is_checked) {
                        $toggleLabel.text('SIGNED').addClass('signed');
                        $card.addClass('completed');
                    } else {
                        $toggleLabel.text('Sign Registrar Clearance').removeClass('signed');
                        $card.removeClass('completed');
                    }
                } else {
                    alert(res.message || 'Unable to update clearance');
                    $(this).prop('checked', !is_checked);
                }
            } catch (e) {
                console.error('AJAX response:', response);
                alert('Server error. Please refresh.');
            }
        },
        error: function () {
            alert('Connection error. Please try again.');
            $(this).prop('checked', !is_checked);
        }
    });
});
</script>

<style>
.clearance-container { max-width: 1200px; margin: 20px auto; padding: 0 20px; font-family: Arial, sans-serif; }
.sy-notice { background: #fef3c7; padding: 12px 20px; border-radius: 8px; border-left: 4px solid #f59e0b; margin-bottom: 20px; }
.warning { background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
.students-grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); }
.student-card { 
    background: #fff; 
    border: 1px solid #e5e7eb; 
    border-radius: 12px; 
    padding: 24px; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
    transition: all 0.3s ease; 
}
.student-card h4 { margin: 0 0 20px 0; color: #111827; font-size: 1.2rem; }
.progress-bars { margin-bottom: 24px; }
.progress-row { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
.progress-row label { min-width: 120px; font-weight: 600; color: #374151; font-size: 0.95rem; }
.progress { flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden; }
.progress-bar { height: 100%; background: linear-gradient(90deg, #10b981, #059669); transition: width 0.3s ease; }
.action-row { display: flex; align-items: center; gap: 12px; }
.big-toggle { width: 24px; height: 24px; accent-color: #3b82f6; }
.toggle-label { 
    cursor: pointer; 
    padding: 12px 20px; 
    border-radius: 8px; 
    background: #f3f4f6; 
    transition: all 0.3s ease; 
    font-weight: 600; 
    flex: 1; 
    text-align: center;
}
.toggle-label:hover { background: #e5e7eb; }
.toggle-label.signed { 
    background: linear-gradient(135deg, #10b981, #059669); 
    color: white; 
}
.student-card.completed { border-color: #10b981; box-shadow: 0 8px 25px rgba(16,185,129,0.2); }
.no-data { text-align: center; padding: 60px; color: #6b7280; font-size: 1.1rem; background: #f9fafb; border-radius: 12px; }
@media (max-width: 768px) { .students-grid { grid-template-columns: 1fr; } .progress-row { flex-direction: column; align-items: flex-start; gap: 6px; } }
</style>
