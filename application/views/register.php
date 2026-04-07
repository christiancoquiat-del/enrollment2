<section class="page-shell">
    <div class="page-hero">
        <h2>Create Student Account</h2>
        <p>Verify your student information to proceed with secure account registration.</p>
    </div>

    <div class="public-split">
        <aside class="showcase-panel">
            <span class="metal-chip">Registration</span>
            <h3>Student Identity Check</h3>
            <p>To protect your account, we verify your student ID, full name, and email before password setup.</p>
        </aside>
        <div class="card">
            <h3>Student Verification</h3>
            <?php if(!empty($this->session->flashdata('message'))) { ?>
                <div class="alert alert-error"><?php echo $this->session->flashdata('message'); ?></div>
            <?php } ?>
            <form method="post" action="<?php echo site_url('welcome/registerStudent'); ?>">
                <div class="field">
                    <label for="student_id">Student ID</label>
                    <input id="student_id" type="text" name="id" placeholder="e.g. 2023-00145" pattern="^\d{4}-\d{5}$" title="Use format YYYY-##### (example: 2023-00145)" required>
                </div>
                <br>
                <div class="field">
                    <label for="fullname">Full Name</label>
                    <input id="fullname" type="text" name="fullname" placeholder="Enter full name" required>
                </div>
                <br>
                <div class="field">
                    <label for="reg_email">Email</label>
                    <input id="reg_email" type="email" name="email" placeholder="Enter your official email" required>
                </div>
                <br>
                <button type="submit" class="btn-primary">Next Step</button>
            </form>
        </div>
    </div>
</section>
<div id="registerModal" class="modal-overlay">
    <div class="modal-box">
        <h3>Notice</h3>
        <p>
            FYI: To create a user, make sure that you are an accepted student. 
            Only verified student records can proceed with account registration.
        </p>

        <div class="modal-actions">
            <a href="<?php echo site_url('welcome'); ?>" class="btn-secondary">Back</a>
            <button id="proceedBtn" class="btn-primary">Proceed</button>
        </div>
    </div>
</div>
<script>
    document.getElementById('proceedBtn').addEventListener('click', function() {
        document.getElementById('registerModal').classList.add('hidden');
    });
</script>
<style>
    .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    max-width: 400px;
    text-align: center;
}

.modal-actions {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
}

.modal-overlay.hidden {
    display: none;
}
</style>