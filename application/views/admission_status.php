<section class="page-shell">
    <div class="page-hero">
        <h2>Admission Status Tracking</h2>
        <p>Use your email to check the latest progress of your admission application.</p>
    </div>

    <div class="card">
        <a class="btn-primary btn-secondary" href="<?php echo site_url('welcome/admission'); ?>">Back to Admission Form</a>
    </div>

    <?php if($this->session->flashdata('message')): ?>
        <div class="alert alert-error"><?php echo $this->session->flashdata('message'); ?></div>
    <?php endif; ?>

    <div class="card">
        <span class="metal-chip">Status Verification</span>
        <h3>Check Status</h3>
        <form method="post" action="<?php echo site_url('welcome/admission_status_req'); ?>">
            <div class="field" style="max-width:520px;">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <br>
            <button type="submit" class="btn-primary">Submit</button>
        </form>
    </div>

    <?php if(isset($admission)): ?>
        <div class="card">
        <?php if($admission === null): ?>
            <div class="alert alert-error">No record found.</div>
        <?php else: ?>
            <h3>Application Summary</h3>
            <div class="grid-2">
                <div class="field"><label>Full Name</label><input type="text" value="<?php echo $admission['fullname'] ?? 'N/A'; ?>" readonly></div>
                <div class="field"><label>Email</label><input type="text" value="<?php echo $admission['email'] ?? 'N/A'; ?>" readonly></div>
            </div>
            <br>
            <p><strong>Status:</strong>
                <?php
                    if ($admission['is_approved'] == 0) echo 'Pending. A lot of students are in the queue. We will work on it as soon as possible. Thank you for your patience!';
                    elseif ($admission['is_approved'] == 2) echo 'Declined. Thank you for choosing EVSU - Dulag Campus!';
                    elseif ($admission['is_approved'] == 1) echo 'Approved. Please create an account with your student id.';
                    elseif ($admission['is_approved'] == 3) echo 'Pending Assessment Score. Please request the assessment form and answer it honestly.';
                    elseif ($admission['is_approved'] == 4) echo 'Still pending. You already submitted your assessment.';
                    else echo 'No record.';
                ?>
            </p>

            <?php if($admission['is_approved'] == 3 && !isset($admission['student_account'])): ?>
                <button type="button" onclick='requestAdmission()' id='buttonScore'>Request Assessment Form</button>
            <?php endif; ?>

            <?php if(isset($questions)): ?>
            <?php 
                shuffle($questions); 
                $questions = array_slice($questions, 0, 10); // ✅ RANDOM + LIMIT 10
            ?>
            <?php endif; ?>

            <div id="assessmentModal">
                <div class="modal-container">
                    <div id="timer">10s</div>
                    
                    <?php if(isset($questions)): ?>
                    <form id="assessmentForm" method="post" action="<?php echo site_url('welcome/submit_assessment'); ?>">
                        <input type="hidden" name="admission_id" value="<?php echo $admission['id']; ?>">

                        <?php foreach($questions as $index => $q): ?>
                            <div class="slide" style="display:none;">
                                <span class="metal-chip">Question <?php echo $index + 1; ?></span>
                                <h2><?php echo $q['question']; ?></h2>

                                <label class="option-label">
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_1']; ?>">
                                    <?php echo $q['choice_1']; ?>
                                </label>

                                <label class="option-label">
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_2']; ?>">
                                    <?php echo $q['choice_2']; ?>
                                </label>

                                <label class="option-label">
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $q['choice_3']; ?>">
                                    <?php echo $q['choice_3']; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </form>

                    <div class="modal-footer">
                        Progress: <span id="slideCounter">1</span> / <?php echo count($questions); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($admission['is_approved'] == 1 && !isset($admission['student_account'])): ?>
                <p>Do you want to check your Student ID?</p>
                <button type="button" onclick="document.getElementById('verifyStudentIdForm').style.display='block';">Check Student ID</button>
                <div id="verifyStudentIdForm" style="display:none; margin-top:10px;">
                    <form method="post" action="<?php echo site_url('welcome/verify_student_id'); ?>">
                        <input type="hidden" name="email" value="<?php echo $admission['email']; ?>">
                        <div class="grid-2">
                            <div class="field"><label>LRN</label><input type="text" name="lrn" required></div>
                            <div class="field"><label>Year Graduated</label><input type="text" name="year_graduated" required></div>
                        </div>
                        <br>
                        <button type="submit" class="btn-primary">Verify</button>
                    </form>
                </div>
            <?php elseif(isset($admission['student_account'])): ?>
                <div class="alert alert-success">Student ID: <?php echo $admission['student_account']; ?></div>
            <?php endif; ?>
        <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<script>
let currentSlide = 0;
let slides = [];
let timer = 10;
let countdownInterval;

function requestAdmission(){
    const modal = document.getElementById('assessmentModal');
    modal.style.display = 'flex';

    document.getElementById('buttonScore').style.display = 'none';

    enterFullscreen();

    slides = document.querySelectorAll('.slide');
    showSlide(0);
}

function showSlide(index){
    clearInterval(countdownInterval);

    if(index >= slides.length){
        document.getElementById('assessmentForm').submit();
        return;
    }

    slides.forEach(s => s.style.display = 'none');

    currentSlide = index;
    slides[index].style.display = 'block';

    // ✅ PROGRESS UPDATE
    document.getElementById('slideCounter').innerText = index + 1;

    timer = 10;
    updateTimer();

    countdownInterval = setInterval(() => {
        timer--;
        updateTimer();

        if(timer <= 0){
            showSlide(currentSlide + 1);
        }
    }, 1000);
}

function updateTimer(){
    document.getElementById('timer').innerText = timer + "s";
}

function enterFullscreen(){
    let elem = document.documentElement;
    if(elem.requestFullscreen){
        elem.requestFullscreen();
    }
}

document.addEventListener("fullscreenchange", function(){
    if(!document.fullscreenElement){
        alert("Assessment stopped (Fullscreen exited)");
        location.reload();
    }
});
</script>