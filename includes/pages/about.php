<section class="page-intro">
    <div class="container narrow">
        <span class="section-label">About Me</span>
        <h1>Developer, problem solver, and builder of clean web experiences.</h1>
        <p><?= escape($site['about']['intro']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container about-layout">
        <div class="content-card">
            <h2>What I focus on</h2>
            <div class="bullet-list">
                <?php foreach ($site['about']['details'] as $detail): ?>
                    <p><?= escape($detail) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="content-card">
            <h2>Skills</h2>
            <div class="tag-list">
                <?php foreach ($site['about']['skills'] as $skill): ?>
                    <span><?= escape($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <span class="section-label">Experience</span>
        <div class="timeline">
            <?php foreach ($site['about']['experience'] as $item): ?>
                <article class="timeline-item">
                    <p class="timeline-period"><?= escape($item['period']) ?></p>
                    <h3><?= escape($item['title']) ?></h3>
                    <p><?= escape($item['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>