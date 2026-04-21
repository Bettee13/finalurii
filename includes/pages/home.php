<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><?= escape($site['hero']['eyebrow']) ?></span>
            <h1><?= escape($site['hero']['headline']) ?></h1>
            <p class="hero-text"><?= escape($site['hero']['description']) ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="<?= escape($site['hero']['primaryCta']['href']) ?>">
                    <?= escape($site['hero']['primaryCta']['label']) ?>
                </a>
                <a class="button button-secondary" href="<?= escape($site['hero']['secondaryCta']['href']) ?>">
                    <?= escape($site['hero']['secondaryCta']['label']) ?>
                </a>
            </div>
        </div>
        <aside class="hero-panel">
            <p class="panel-title">Quick Overview</p>
            <?php foreach ($site['hero']['stats'] as $stat): ?>
                <div class="stat-card">
                    <strong><?= escape($stat['value']) ?></strong>
                    <span><?= escape($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container section-grid">
        <div>
            <span class="section-label">What I Do</span>
            <h2>I create responsive websites with clean design and practical PHP solutions.</h2>
        </div>
        <div class="feature-list">
            <article class="feature-card">
                <h3>PHP Development</h3>
                <p>build dynamic websites using PHP with reusable code and well-structured layouts.</p>
            </article>
            <article class="feature-card">
                <h3>Responsive Design</h3>
                <p>I design pages that work smoothly across desktop, tablet, and mobile devices.</p>
            </article>
            <article class="feature-card">
                <h3>Creative Projects</h3>
                <p>I enjoy turning ideas into modern web projects that are simple, useful, and user-friendly.</p>
            </article>
        </div>
    </div>
</section>