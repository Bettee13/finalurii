<section class="page-intro">
    <div class="container narrow">
        <span class="section-label">Contact</span>
        <h1><?= escape($site['contact']['heading']) ?></h1>
        <p><?= escape($site['contact']['description']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container contact-layout">
        <div class="content-card">
            <h2>Contact Details</h2>
            <p>Email: <a href="mailto:<?= escape($site['email']) ?>"><?= escape($site['email']) ?></a></p>
            <p>Phone: <a href="tel:<?= escape($site['phone']) ?>"><?= escape($site['phone']) ?></a></p>
            <p>Location: <?= escape($site['location']) ?></p>
            <a class="button button-secondary full-width-mobile" href="download-resume.php">
                <?= escape($site['resume']['label']) ?>
            </a>
        </div>
        <div class="content-card">
            <h2>Send a Message</h2>

            <?php if ($contactSuccess !== null): ?>
                <div class="alert success"><?= escape($contactSuccess) ?></div>
            <?php endif; ?>

            <?php if ($contactErrors !== []): ?>
                <div class="alert error">
                    <?php foreach ($contactErrors as $error): ?>
                        <p><?= escape($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="?page=contact" class="contact-form">
                <input type="hidden" name="form_type" value="contact">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="<?= escape($oldInput['name']) ?>" required>

                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= escape($oldInput['email']) ?>" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?= escape($oldInput['message']) ?></textarea>

                <button class="button button-primary" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>