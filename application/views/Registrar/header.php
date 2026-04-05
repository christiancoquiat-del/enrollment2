<style>
    .portal-nav {
        background: linear-gradient(135deg, #991b1b 0%, #f97316 50%, #dc2626 100%);
        padding: 16px 0;
        box-shadow: 0 4px 20px rgba(153,27,27,0.3);
        position: sticky; top: 0; z-index: 100;
    }
    .nav-container {
        max-width: 1280px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: center; align-items: center; gap: 0;
    }
    .nav-links {
        display: flex; gap: 0; background: rgba(255,255,255,0.12); backdrop-filter: blur(10px); border-radius: 50px; padding: 8px 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }
    .nav-item {
        padding: 12px 24px; color: white; text-decoration: none; font-weight: 600; font-size: 0.95rem; border-radius: 40px; transition: all 0.3s ease; position: relative; overflow: hidden;
    }
    .nav-item::before {
        content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.5s;
    }
    .nav-item:hover::before { left: 100%; }
    .nav-item:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(249,115,22,0.4); }
    .nav-item.active { background: rgba(255,255,255,0.25); }
    @media (max-width: 768px) { .nav-links { flex-wrap: wrap; padding: 12px; gap: 8px; } .nav-item { padding: 10px 16px; font-size: 0.9rem; } }
</style>

<nav class="portal-nav">
    <div class="nav-container">
        <div class="nav-links">
            <a href="<?= base_url('registrar/dashboard') ?>" class="nav-item active">🏠 Home</a>
            <a href="<?= base_url('registrar/clearance') ?>" class="nav-item">💳 Clearance</a>
            <a href="<?= base_url('registrar/enrollment') ?>" class="nav-item">📚 Enrollment</a>
            <a href="<?= base_url('registrar/admission_check') ?>" class="nav-item">✅ Admissions</a>
            <a href="<?= base_url('registrar/pending_assigned_admissions') ?>" class="nav-item">⏳ Pending Admissions</a>
            <a href="<?= base_url('registrar/logout') ?>" class="nav-item">🚪 Logout</a>
        </div>
    </div>
</nav>
