<section class="page-shell">
    <div class="page-hero">
        <h2>University Admission Portal</h2>
        <p>Complete your admission profile accurately. You can track your status anytime.</p>
    </div>

    <div class="card">
        <a class="btn-primary btn-secondary" href="<?php echo site_url('welcome/admission_status'); ?>">Check Admission Status</a>
    </div>

    <?php if(isset($open_sy) && $open_sy): ?>
    <div class="card">
        <span class="metal-chip">Active Admission</span>
        <h3>
            Admission Open for SY:
            <?php echo $open_sy->start_year . '-' . $open_sy->end_year . ' (' . $open_sy->semester . ' semester)'; ?>
        </h3>
        <form method="post" action="<?php echo site_url('welcome/admission'); ?>" enctype="multipart/form-data">
            <div class="grid-2">
                <div class="field"><label>Full Name</label><input type="text" name="fullname" placeholder="Full Name" required></div>
                <div class="field"><label>Birthdate</label><input type="date" name="birthdate" required></div>
                <div class="field">
                    <label>Contact Number</label>
                    <div style="display:flex;">
                        <span style="padding:8px; background:#eee; border:1px solid #ccc;">+639</span>
                        <input 
                            type="text" 
                            name="contact_number" 
                            pattern="[0-9]{9}" 
                            maxlength="9" 
                            placeholder="XXXXXXXXX" 
                            required
                        >
                    </div>
                </div>
                <div class="field">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="field"><label>Email</label><input type="email" name="email" required></div>
                <div class="field"><label>Address</label><input type="text" name="address" required></div>
                <div class="field">
                    <label>Religion</label>
                    <select name="religion">
                        <option value="">Select Religion</option>

                        <!-- Christianity -->
                        <option value="Roman Catholic">Roman Catholic</option>
                        <option value="Protestant">Protestant</option>
                        <option value="Evangelical">Evangelical</option>
                        <option value="Born Again Christian">Born Again Christian</option>
                        <option value="Iglesia ni Cristo">Iglesia ni Cristo</option>
                        <option value="Aglipayan (Philippine Independent Church)">Aglipayan (Philippine Independent Church)</option>
                        <option value="Seventh-day Adventist">Seventh-day Adventist</option>
                        <option value="Jehovah's Witness">Jehovah's Witness</option>
                        <option value="Orthodox">Orthodox</option>
                        <option value="Other Christian">Other Christian</option>

                        <!-- Islam -->
                        <option value="Islam">Islam</option>

                        <!-- Eastern Religions -->
                        <option value="Buddhism">Buddhism</option>
                        <option value="Hinduism">Hinduism</option>
                        <option value="Taoism">Taoism</option>
                        <option value="Confucianism">Confucianism</option>
                        <option value="Shinto">Shinto</option>
                        <option value="Sikhism">Sikhism</option>

                        <!-- Indigenous / Traditional -->
                        <option value="Indigenous Beliefs">Indigenous Beliefs</option>
                        <option value="Animism">Animism</option>

                        <!-- Others -->
                        <option value="Judaism">Judaism</option>
                        <option value="Baháʼí Faith">Baháʼí Faith</option>
                        <option value="Atheism">Atheism</option>
                        <option value="Agnosticism">Agnosticism</option>
                        <option value="None">None</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="field">
                    <label>Indigenous Identity</label>
                    <select name="indigenous_identity">
                        <option value="">Select Identity</option>

                        <!-- Luzon -->
                        <option value="Aeta">Aeta</option>
                        <option value="Agta">Agta</option>
                        <option value="Dumagat">Dumagat</option>
                        <option value="Ibaloi">Ibaloi</option>
                        <option value="Ifugao">Ifugao</option>
                        <option value="Isneg">Isneg</option>
                        <option value="Kalinga">Kalinga</option>
                        <option value="Kankanaey">Kankanaey</option>
                        <option value="Tingguian">Tingguian</option>
                        <option value="Ivatan">Ivatan</option>

                        <!-- Visayas -->
                        <option value="Ati">Ati</option>
                        <option value="Sulodnon">Sulodnon</option>
                        <option value="Magahat">Magahat</option>

                        <!-- Mindanao -->
                        <option value="Lumad">Lumad</option>
                        <option value="Bagobo">Bagobo</option>
                        <option value="Banwaon">Banwaon</option>
                        <option value="Blaan">Blaan</option>
                        <option value="Bukidnon">Bukidnon</option>
                        <option value="Higaonon">Higaonon</option>
                        <option value="Mamanwa">Mamanwa</option>
                        <option value="Mandaya">Mandaya</option>
                        <option value="Manobo">Manobo</option>
                        <option value="Subanen">Subanen</option>
                        <option value="T'boli">T'boli</option>
                        <option value="Talaandig">Talaandig</option>
                        <option value="Teduray">Teduray</option>

                        <!-- Mangyan groups -->
                        <option value="Mangyan">Mangyan</option>
                        <option value="Alangan">Alangan</option>
                        <option value="Buhid">Buhid</option>
                        <option value="Hanunoo">Hanunoo</option>
                        <option value="Iraya">Iraya</option>
                        <option value="Tadyawan">Tadyawan</option>

                        <!-- General / Other -->
                        <option value="Igorot">Igorot</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="field"><label>LRN</label><input type="text" name="lrn" required></div>
                <div class="field">
                    <label>School Graduated</label>
                    <input type="text" name="school_graduated" list="schools">
                    
                    <datalist id="schools">
                        <option value="University of the Philippines">
                        <option value="Ateneo de Manila University">
                        <option value="De La Salle University">
                        <option value="University of Santo Tomas">
                        <option value="Polytechnic University of the Philippines">
                        <option value="Leyte National High School">
                        <option value="Ormoc City Senior High School">
                        <option value="Maasin City National High School">
                    </datalist>
                </div>
                <div class="field">
                    <label>Year Graduated</label>
                    <select name="year_graduated">
                        <option value="">Select Year</option>
                        <?php for($year=2010; $year<=date('Y'); $year++): ?>
                            <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Senior High GWA</label>
                    <select name="sh_gwa">
                        <option value="">Select GWA</option>
                        <?php for($i=750; $i<=1000; $i++):
                            $gwa = $i/10; ?>
                            <option value="<?php echo $gwa; ?>"><?php echo $gwa; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="field"><label>Mother's Maiden Full Name</label><input type="text" name="mother_name"></div>
                <div class="field"><label>Father's Full Name</label><input type="text" name="father_name"></div>
            </div>
            <br>
            <button type="submit" class="btn-primary">Submit Admission</button>
        </form>
        <div id="confirmModal" style="display:none;" class="modal">
    <div class="modal-content">
        <h3>Confirm Information</h3>
        <div id="confirmData"></div>

        <button type="button" onclick="closeModal()">Back</button>
        <button type="button" onclick="proceedUpload()">Proceed</button>
    </div>
</div><div id="uploadModal" style="display:none;" class="modal">
    <div class="modal-content">

        <!-- Step 1 -->
        <div id="step1">
            <h3>Upload Good Moral</h3>
            <input type="file" id="good_moral" accept="image/*,application/pdf">
            <button onclick="validateGoodMoral()">Next</button>
        </div>

        <!-- Step 2 -->
        <div id="step2" style="display:none;">
            <h3>Upload Valid ID</h3>
            <input type="file" id="valid_id" accept="image/*,application/pdf">
            <button onclick="submitFinal()">Submit</button>
        </div>

    </div>
</div>
    </div>
    <?php else: ?>
    <div class="card">
        <h3>
            Admission ended for SY:
            <?php echo $last_sy->start_year . '-' . $last_sy->end_year . ' (' . $last_sy->semester . ')'; ?>
        </h3>
        <p class="muted">Please wait for the next active school year announcement.</p>
    </div>
    <?php endif; ?>
</section>
<script>
const form = document.querySelector("form");

form.addEventListener("submit", function(e){
    e.preventDefault();

    const data = new FormData(form);
    let preview = "";

    data.forEach((value, key) => {
        preview += `<p><b>${key}:</b> ${value}</p>`;
    });

    document.getElementById("confirmData").innerHTML = preview;
    document.getElementById("confirmModal").style.display = "block";
});

function closeModal(){
    document.getElementById("confirmModal").style.display = "none";
}

function proceedUpload(){
    document.getElementById("confirmModal").style.display = "none";
    document.getElementById("uploadModal").style.display = "block";
}
</script>
<script>
function validateGoodMoral(){
    const file = document.getElementById("good_moral").files[0];

    if(!file){
        alert("Upload Good Moral");
        return;
    }

    const allowed = ["image/jpeg","image/png","application/pdf"];
    if(!allowed.includes(file.type)){
        alert("Invalid file type");
        return;
    }

    if(file.size > 2 * 1024 * 1024){
        alert("Max file size is 2MB");
        return;
    }

    // ⚠️ Real OCR not implemented (needs backend API)
    alert("Good Moral uploaded. (Manual validation assumed)");

    document.getElementById("step1").style.display = "none";
    document.getElementById("step2").style.display = "block";
}
</script>
<script>
function submitFinal(){
    const idFile = document.getElementById("valid_id").files[0];

    if(!idFile){
        alert("Upload Valid ID");
        return;
    }

    const formData = new FormData(document.querySelector("form"));
    formData.append("good_moral", document.getElementById("good_moral").files[0]);
    formData.append("valid_id", idFile);

    fetch(form.action, {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(() => {
        alert("Submitted successfully");
        window.location.reload();
    });
}
</script>