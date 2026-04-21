<section class="page-intro">
    <div class="container narrow">
        <span class="section-label">My Projects</span>
        <h1>Some of the projects I have worked on as a PHP and web development student.</h1>
        <p>These projects reflect my experience with PHP, responsive design, and building clean, user-friendly websites. Each project helped me improve my coding, design, and problem-solving skills.</p>
    </div>
</section>

<section class="section">
    <div class="container projects-grid">
        <?php foreach ($site['projects'] as $project): ?>
            <article class="project-card">
                <div class="project-top">
                    <h2><?= escape($project['title']) ?></h2>
                    <div class="tag-list compact">
                        <?php foreach ($project['stack'] as $technology): ?>
                            <span><?= escape($technology) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <p><?= escape($project['summary']) ?></p>
                <a class="text-link" href="<?= escape($project['link']) ?>">Project Link</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>