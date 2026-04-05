<style>
    .landing-wrap {
        max-width: 1280px;
        margin: 10px auto 0;
        padding: 0;
    }

    .portal-layout {
        display: grid;
        grid-template-columns: 42% 58%;
        min-height: calc(100vh - 90px);
        border-radius: 0 0 14px 14px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.16);
    }

    .left-hero {
        position: relative;
        color: #fff;
        padding: 40px 42px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        background:
            linear-gradient(180deg, rgba(14,23,42,0.2) 0%, rgba(127,29,29,0.78) 65%, rgba(9,9,11,0.9) 100%),
            url('<?php echo base_url("assets/images/oneevsu.jpg"); ?>') center/cover no-repeat;
    }

    .hero-badge {
        font-size: 1.9rem;
        font-weight: 800;
        margin: 4px 0 10px;
        letter-spacing: 0.01em;
    }

    .hero-sub {
        max-width: 520px;
        line-height: 1.45;
        color: rgba(255,255,255,0.92);
        font-size: 1.03rem;
    }

    .contact-row {
        margin-top: 24px;
        display: grid;
        gap: 8px;
        font-weight: 600;
        color: rgba(255,255,255,0.95);
    }

    .right-board {
        background: #f7f7f8;
        padding: 36px 42px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 14px 0 22px;
    }

    .kpi {
        background: linear-gradient(145deg, #f8fafc 0%, #dfe5ec 45%, #f8fafc 100%);
        border: 1px solid #bec6d1;
        border-radius: 12px;
        padding: 14px 16px;
        box-shadow: inset 0 1px 3px rgba(255,255,255,.75), 0 8px 16px rgba(0,0,0,0.16);
    }

    .kpi .label { font-size: 0.78rem; color: #b42318; text-transform: uppercase; font-weight: 800; letter-spacing: .04em; }
    .kpi .value { font-size: 1.7rem; font-weight: 900; color: #111827; margin-top: 4px; }
    .kpi .value a { color: #dc2626; text-decoration: none; }

    .updates-panel {
        background: #efeff1;
        border: 1px solid #d6dae2;
        border-radius: 14px;
        padding: 20px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 8px 18px rgba(0,0,0,.08);
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 16px;
    }

    .btn-action { 
        display: flex; 
        align-items: center; 
        padding: 18px 24px; 
        border-radius: 12px; 
        text-decoration: none; 
        color: #111827; 
        background: linear-gradient(145deg, #f8fafc 0%, #e2e8f0 100%); 
        border: 1px solid #cbd5e1; 
        transition: all 0.25s ease; 
        font-weight: 600; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
    }
    .btn-action:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 8px 25px rgba(0,0,0,0.15); 
        background: linear-gradient(145deg, #fff 0%, #f1f5f9 100%); 
    }
    .btn-action.primary { 
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); 
        color: white; 
        border-color: #2563eb; 
    }
    .btn-action.primary:hover { 
        box-shadow: 0 8px 25px rgba(59,130,246,0.4); 
    }

    @media (max-width: 950px) {
        .portal-layout { grid-template-columns: 1fr; }
        .left-hero { min-height: 320px; }
        .kpi-grid { grid-template-columns: 1fr; }
        .right-board { padding: 20px; }
    }
</style>

<section class="landing-wrap">
    <div class="portal-layout">
        <div class="left-hero">
            <div style="font-size:1.9rem;">REGISTRAR DASHBOARD</div>
            <div class="hero-badge">
                <?php echo htmlspecialchars($this->session->userdata('username') ?: 'User'); ?>
            </div>
            <p class="hero-sub">
                Manage student clearances, enrollments, admissions, and your assigned alpha range.
            </p>
            <div class="contact-row">
                <div>Active SY: 2026-2027 (2nd Sem)</div>
                <div>Your Range: N-R | Total Assigned Students: 12</div>
            </div>
        </div>

        <div class="right-board">
            <h2 style="margin:0; color:#111827;">Dashboard Overview</h2>
            <div class="kpi-grid">
                <div class="kpi">
                    <div class="label">Assigned Students</div>
                    <div class="value">12</div>
                </div>
                <div class="kpi">
                    <div class="label">Pending Admissions</div>
                    <div class="value"><a href="<?php echo base_url('registrar/pending_assigned_admissions'); ?>">3</a></div>
                </div>
                <div class="kpi">
                    <div class="label">Enrollments Ready</div>
                    <div class="value">8</div>
                </div>
            </div>

            <h2 style="margin:0 0 12px; color:#111827;">Quick Actions</h2>
            <div class="updates-panel">
                <div class="quick-grid">
                    <a href="<?= base_url('registrar/clearance') ?>" class="btn-action">
                        <span>💳 Sign Clearances</span>
                    </a>
                    <a href="<?= base_url('registrar/enrollment') ?>" class="btn-action">
                        <span>📚 Manage Enrollments</span>
                    </a>
                    <a href="<?= base_url('registrar/admission_check') ?>" class="btn-action">
                        <span>✅ Check Admissions</span>
                    </a>
                    <a href="<?= base_url('registrar/pending_assigned_admissions') ?>" class="btn-action primary">
                        <span>⏳ Pending Assigned Admissions</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
