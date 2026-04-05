<h2>Pending Assigned Admissions</h2>
<p><a href="<?php echo base_url('registrar/admission_check'); ?>">← Back to All Admissions</a> | 
<a href="<?php echo base_url('registrar/dashboard'); ?>">Dashboard</a></p>

<?php if (empty($pending_admissions)): ?>
    <p>No pending admissions assigned to you (check your alpha range assignments).</p>
<?php else: ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>School Year</th>
                <th>Applied</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pending_admissions as $admission): ?>
            <tr>
                <td><?php echo htmlspecialchars($admission['id']); ?></td>
                <td><?php echo htmlspecialchars($admission['fullname']); ?></td>
                <td><?php echo htmlspecialchars($admission['email']); ?></td>
                <td><?php echo htmlspecialchars($admission['start_year'] . ' - ' . $admission['end_year'] . ' (' . $admission['semester'] . ')'); ?></td>
                <td><?php echo htmlspecialchars($admission['created_at'] ?? 'N/A'); ?></td>
                <td>
                    <a href="<?php echo base_url('registrar/check_admission/' . $admission['id']); ?>">Review & Process</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
