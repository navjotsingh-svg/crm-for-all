<?php $__env->startSection('title', $appName . ' — Real Estate CRM'); ?>

<?php $__env->startSection('content'); ?>
<style>
    :root{
        --crm-primary:#1e3a5f;
        --crm-accent:#c9a227;
        --crm-cream:#faf6ee;
        --crm-soft:#f5f7fb;
        --crm-border:#e7edf5;
        --crm-text:#0f172a;
        --crm-muted:#64748b;
        --crm-radius:18px;
    }

    .home-hero{
        position:relative;
        padding: 4.25rem 0 2.25rem;
        background:
            radial-gradient(900px 420px at 20% 20%, rgba(201,162,39,0.20), transparent 55%),
            radial-gradient(700px 380px at 85% 15%, rgba(45,90,135,0.18), transparent 60%),
            linear-gradient(180deg, #ffffff 0%, var(--crm-cream) 100%);
        overflow:hidden;
        border-bottom: 1px solid #f0e7d2;
    }
    .home-hero::before{
        content:'';
        position:absolute;
        inset:auto -60px -120px auto;
        width: 520px;
        height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(30,58,95,0.10), transparent 60%);
        filter: blur(0px);
        pointer-events:none;
    }
    .hero-title{
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--crm-text);
    }
    .hero-sub{
        color: var(--crm-muted);
        max-width: 58ch;
        margin: 0 auto;
    }
    .hero-form{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: var(--crm-radius);
        padding: 1.15rem;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.06);
        max-width: 840px;
        margin: 1.25rem auto 0;
    }
    .hero-form .form-control{
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        padding: 0.85rem 0.95rem;
        font-weight: 600;
    }
    .hero-form .btn{
        border-radius: 14px;
        padding: 0.9rem 1rem;
        font-weight: 800;
    }
    .hero-badges{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: var(--crm-radius);
        padding: 0.85rem 1.1rem;
        max-width: 840px;
        margin: 1rem auto 0;
        display:flex;
        flex-wrap:wrap;
        gap:0.75rem 1.25rem;
        align-items:center;
        justify-content:center;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }
    .hero-badge{
        display:flex; align-items:center; gap:0.5rem;
        font-weight: 700;
        font-size: 0.9rem;
        color:#0f172a;
        padding: 0.35rem 0.55rem;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #edf2f7;
    }
    .hero-badge i{ color: var(--crm-primary); opacity:0.9; }

    .section{
        padding: 4rem 0;
    }
    .section-title{
        font-weight: 900;
        color: var(--crm-text);
        letter-spacing: -0.01em;
    }
    .section-sub{
        color: var(--crm-muted);
        max-width: 70ch;
        margin: 0 auto;
    }

    .circle-wrap{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: 24px;
        padding: 2rem 1.5rem;
        box-shadow: 0 14px 44px rgba(15, 23, 42, 0.06);
    }
    .circle-diagram{
        position:relative;
        width: 260px;
        height: 260px;
        margin: 0 auto;
    }
    .circle-center{
        position:absolute;
        inset: 50% auto auto 50%;
        transform: translate(-50%, -50%);
        width: 126px;
        height: 126px;
        border-radius: 999px;
        background: radial-gradient(circle at 30% 30%, rgba(201,162,39,0.35), transparent 60%),
                    linear-gradient(145deg, #1e3a5f, #2d5a87);
        box-shadow: 0 18px 45px rgba(30, 58, 95, 0.28);
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        text-align:center;
        font-weight: 900;
        padding: 0.75rem;
        line-height: 1.2;
    }
    .orbit-pill{
        position:absolute;
        width: 92px;
        height: 92px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #e8eef6;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:0.25rem;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.07);
        font-weight: 800;
        font-size: 0.78rem;
        color: #0f172a;
    }
    .orbit-pill i{
        font-size: 1.1rem;
        color: var(--crm-accent);
    }
    .orbit-1{ top: 0; left: 50%; transform: translate(-50%, -10%); }
    .orbit-2{ top: 22%; right: -4%; }
    .orbit-3{ bottom: 10%; right: 10%; }
    .orbit-4{ bottom: 10%; left: 10%; }
    .orbit-5{ top: 22%; left: -4%; }

    .compare-card{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: 20px;
        padding: 1.5rem 1.25rem;
        box-shadow: 0 12px 38px rgba(15, 23, 42, 0.06);
        height: 100%;
    }
    .compare-head{
        display:flex; align-items:center; justify-content:space-between;
        margin-bottom: 0.9rem;
    }
    .compare-head .tag{
        font-size: 0.72rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 0.25rem 0.55rem;
        border-radius: 999px;
    }
    .compare-list{
        display:flex;
        flex-direction:column;
        gap: 0.55rem;
        margin: 0;
        padding: 0;
        list-style: none;
        color: var(--crm-text);
        font-weight: 700;
        font-size: 0.92rem;
    }
    .compare-list li{
        display:flex;
        gap:0.6rem;
        align-items:flex-start;
    }
    .compare-list i{ margin-top: 0.2rem; }

    .feature-grid-card{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: 18px;
        padding: 1.2rem 1.1rem;
        height: 100%;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
        transition: transform .2s, box-shadow .2s;
    }
    .feature-grid-card:hover{
        transform: translateY(-4px);
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
    }
    .feature-grid-icon{
        width: 44px; height: 44px;
        border-radius: 14px;
        display:flex; align-items:center; justify-content:center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 1.15rem;
        margin-bottom: 0.75rem;
    }
    .feature-grid-title{ font-weight: 900; margin-bottom: 0.25rem; }
    .feature-grid-desc{ color: var(--crm-muted); font-size: 0.9rem; margin-bottom: 0; }

    .cta-strip{
        background: linear-gradient(145deg, rgba(201,162,39,0.18), rgba(30,58,95,0.06));
        border: 1px solid rgba(201,162,39,0.28);
        border-radius: 20px;
        padding: 1.75rem 1.5rem;
        display:flex;
        flex-wrap:wrap;
        gap: 1rem;
        align-items:center;
        justify-content:space-between;
    }

    .testimonial-card{
        background:#fff;
        border:1px solid var(--crm-border);
        border-radius: 18px;
        padding: 1.25rem 1.2rem;
        box-shadow: 0 12px 36px rgba(15, 23, 42, 0.06);
        height: 100%;
    }
    .testimonial-top{
        display:flex; align-items:center; gap:0.75rem;
        margin-bottom: 0.75rem;
    }
    .avatar{
        width: 42px; height: 42px; border-radius: 999px;
        background: #e2e8f0;
        display:flex; align-items:center; justify-content:center;
        font-weight: 900;
        color: #334155;
    }
</style>

<section class="home-hero">
    <div class="container text-center">
        <div class="mb-3">
            <span class="badge text-bg-light border" style="border-radius:999px;font-weight:800;">
                <i class="fas fa-shield-alt me-1 text-primary"></i> Built for real estate teams
            </span>
        </div>
        <h1 class="hero-title display-5 mb-2">Turn Real Estate Leads Into Revenue Faster</h1>
        <p class="hero-sub lead mb-0"><?php echo e($tagline); ?></p>

        <div class="hero-form text-start">
            <div class="row g-2 align-items-stretch">
                <div class="col-md-4">
                    <input class="form-control" placeholder="Your name" aria-label="Your name">
                </div>
                <div class="col-md-4">
                    <input class="form-control" placeholder="Email address" aria-label="Email">
                </div>
                <div class="col-md-4 d-grid">
                    <a href="<?php echo e(route('tenant.register')); ?>" class="btn btn-gold">
                        Start <?php echo e(config('saas.trial_days')); ?>-day free trial
                    </a>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 small text-muted">
                <span><i class="fas fa-check-circle text-success me-1"></i>No credit card required</span>
                <span><i class="fas fa-bolt text-warning me-1"></i>Setup in 2 minutes</span>
                <span><i class="fas fa-lock text-primary me-1"></i>Secure workspace per agency</span>
            </div>
        </div>

        <div class="hero-badges">
            <span class="hero-badge"><i class="fab fa-facebook"></i> Meta</span>
            <span class="hero-badge"><i class="fas fa-building"></i> 99acres</span>
            <span class="hero-badge"><i class="fas fa-home"></i> MagicBricks</span>
            <span class="hero-badge"><i class="fab fa-google"></i> Google Ads</span>
            <span class="hero-badge"><i class="fab fa-whatsapp"></i> WhatsApp</span>
        </div>
    </div>
</section>

<section class="section" style="background: var(--crm-soft);">
    <div class="container">
        <div class="text-center mb-4">
            <div class="text-uppercase small fw-bold" style="letter-spacing:.14em;color:#b8921f;">Everything your sales team needs</div>
            <h2 class="section-title mt-2 mb-2">One CRM. One powerful action plan.</h2>
            <p class="section-sub mb-0">Capture leads from every source, assign instantly, follow-up on time, and convert more site visits to bookings.</p>
        </div>

        <div class="circle-wrap">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <h4 class="fw-bold mb-3">From enquiry to booking — fully tracked</h4>
                    <div class="d-grid gap-3">
                        <div class="d-flex gap-3">
                            <div class="feature-grid-icon" style="background:#ecfeff;color:#0e7490;"><i class="fas fa-inbox"></i></div>
                            <div>
                                <div class="fw-bold">Omnichannel lead capture</div>
                                <div class="text-muted small">Meta ads, portals, website, WhatsApp, walk-ins &amp; referrals.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="feature-grid-icon" style="background:#f0fdf4;color:#166534;"><i class="fas fa-user-check"></i></div>
                            <div>
                                <div class="fw-bold">Smart assignment</div>
                                <div class="text-muted small">Managers assign leads to the right staff in one click.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="feature-grid-icon" style="background:#fff7ed;color:#c2410c;"><i class="fas fa-calendar-check"></i></div>
                            <div>
                                <div class="fw-bold">Follow-up &amp; activity timeline</div>
                                <div class="text-muted small">Calls, WhatsApp, site visits and notes in one place.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="feature-grid-icon" style="background:#eef2ff;color:#4338ca;"><i class="fas fa-chart-line"></i></div>
                            <div>
                                <div class="fw-bold">Reports that matter</div>
                                <div class="text-muted small">Source-wise, executive-wise, project-wise conversion.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="circle-diagram">
                        <div class="circle-center">
                            One CRM<br>Complete Control
                        </div>
                        <div class="orbit-pill orbit-1"><i class="fas fa-user-plus"></i><div>Leads</div></div>
                        <div class="orbit-pill orbit-2"><i class="fas fa-sitemap"></i><div>Pipeline</div></div>
                        <div class="orbit-pill orbit-3"><i class="fas fa-calendar-alt"></i><div>Visits</div></div>
                        <div class="orbit-pill orbit-4"><i class="fas fa-rupee-sign"></i><div>Bookings</div></div>
                        <div class="orbit-pill orbit-5"><i class="fas fa-users-cog"></i><div>Team</div></div>
                    </div>
                    <p class="text-center text-muted small mt-3 mb-0">Designed specifically for Indian real estate agencies and builders.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title mb-2">Built specially for real estate</h2>
            <p class="section-sub mb-0">Not a generic CRM. Everything is tuned for property sales workflows.</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="compare-card">
                    <div class="compare-head">
                        <div class="fw-bold"><i class="fas fa-layer-group text-primary me-2"></i><?php echo e($appName); ?> CRM</div>
                        <span class="tag">Real estate ready</span>
                    </div>
                    <ul class="compare-list">
                        <li><i class="fas fa-check-circle text-success"></i><span>Lead assignment, bulk assign &amp; senior/manager permissions</span></li>
                        <li><i class="fas fa-check-circle text-success"></i><span>Follow-up reminders + calls/WhatsApp/visits activity timeline</span></li>
                        <li><i class="fas fa-check-circle text-success"></i><span>Import from Excel / paste + Meta lead ads sync</span></li>
                        <li><i class="fas fa-check-circle text-success"></i><span>Project-wise pipeline, reports and performance dashboards</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="compare-card" style="background: linear-gradient(180deg, #ffffff 0%, #fbfbff 100%);">
                    <div class="compare-head">
                        <div class="fw-bold"><i class="fas fa-box-open text-secondary me-2"></i>Generic CRM</div>
                        <span class="tag">Needs customization</span>
                    </div>
                    <ul class="compare-list">
                        <li><i class="fas fa-times-circle text-danger"></i><span>Complex setup for real estate lead sources &amp; assignment</span></li>
                        <li><i class="fas fa-times-circle text-danger"></i><span>Requires extra modules for visits, booking stages and reports</span></li>
                        <li><i class="fas fa-times-circle text-danger"></i><span>Multiple tools for WhatsApp, follow-ups and staff activity</span></li>
                        <li><i class="fas fa-times-circle text-danger"></i><span>Hard to track project-wise funnels without custom work</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--crm-cream); border-top: 1px solid #f0e7d2; border-bottom: 1px solid #f0e7d2;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title mb-2">One platform. Complete sales control.</h2>
            <p class="section-sub mb-0">Everything your team needs, arranged into simple modules.</p>
        </div>

        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="feature-grid-card">
                    <div class="feature-grid-icon"><i class="fas fa-user-plus"></i></div>
                    <div class="feature-grid-title">Lead Management</div>
                    <p class="feature-grid-desc">Capture, assign, stage, follow-up and close.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-grid-card">
                    <div class="feature-grid-icon" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-building"></i></div>
                    <div class="feature-grid-title">Projects</div>
                    <p class="feature-grid-desc">Project-wise filters, reports, pipeline views.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-grid-card">
                    <div class="feature-grid-icon" style="background:#fff7ed;color:#c2410c;"><i class="fas fa-file-import"></i></div>
                    <div class="feature-grid-title">Import &amp; Sources</div>
                    <p class="feature-grid-desc">Excel, paste import and Meta lead ads sync.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="feature-grid-card">
                    <div class="feature-grid-icon" style="background:#eef2ff;color:#4338ca;"><i class="fas fa-user-shield"></i></div>
                    <div class="feature-grid-title">Roles</div>
                    <p class="feature-grid-desc">Admin, manager, senior, staff controls.</p>
                </div>
            </div>
        </div>

        <div class="cta-strip mt-4">
            <div>
                <div class="fw-bold">Ready to transform your real estate sales operations?</div>
                <div class="text-muted small">Start your free trial and set up your team in minutes.</div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?php echo e(route('tenant.register')); ?>" class="btn btn-gold"><i class="fas fa-rocket me-1"></i> Start free trial</a>
                <a href="<?php echo e(route('pricing')); ?>" class="btn btn-outline-secondary"><i class="fas fa-tags me-1"></i> View pricing</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title mb-2">Built to help your team sell better</h2>
            <p class="section-sub mb-0">Simple screens. Fast workflows. Powerful results.</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-top">
                        <div class="avatar">A</div>
                        <div>
                            <div class="fw-bold">Agency Owner</div>
                            <div class="text-muted small">Mumbai</div>
                        </div>
                    </div>
                    <div class="text-muted">“Assignments and follow-ups became very clear. Team performance improved within a week.”</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-top">
                        <div class="avatar">S</div>
                        <div>
                            <div class="fw-bold">Sales Manager</div>
                            <div class="text-muted small">Pune</div>
                        </div>
                    </div>
                    <div class="text-muted">“We can track calls, WhatsApp and visits. No more missing hot leads.”</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-top">
                        <div class="avatar">R</div>
                        <div>
                            <div class="fw-bold">Channel Partner</div>
                            <div class="text-muted small">Delhi NCR</div>
                        </div>
                    </div>
                    <div class="text-muted">“Project-wise lead tracking is clean, and importing from portals is quick.”</div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo e(route('tenant.register')); ?>" class="btn btn-gold btn-lg px-4">
                Get started with <?php echo e($appName); ?>

            </a>
            <div class="small text-muted mt-2">Free trial · Cancel anytime</div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--crm-soft);">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title mb-2">Plans</h2>
            <p class="section-sub mb-0">Simple pricing that scales with your team.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="plan-card p-4 h-100 <?php echo e($plan->is_featured ? 'plan-featured' : ''); ?>">
                    <?php if($plan->is_featured): ?><span class="badge bg-warning text-dark mb-2">Popular</span><?php endif; ?>
                    <h4 class="fw-bold"><?php echo e($plan->name); ?></h4>
                    <p class="text-muted small"><?php echo e($plan->description); ?></p>
                    <h3 class="text-primary"><?php echo e(inr($plan->price_monthly)); ?><small class="fs-6 text-muted">/mo</small></h3>
                    <ul class="list-unstyled small text-start mt-3 mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo e($plan->max_users); ?> users</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo e(number_format($plan->max_leads)); ?> leads</li>
                        <li><i class="fas fa-check text-success me-2"></i><?php echo e($plan->max_projects); ?> projects</li>
                    </ul>
                    <a href="<?php echo e(route('tenant.register', ['plan' => $plan->slug])); ?>" class="btn btn-outline-primary w-100 mt-3">Get started</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/landing/index.blade.php ENDPATH**/ ?>