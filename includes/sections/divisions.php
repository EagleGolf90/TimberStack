<section class="band div" id="divisions">
        <div class="wrap">
          <h2>Six divisions, one company</h2>
          <p class="lede">
            TimberStack is organized around the kinds of work our clients need,
            so the company can grow into new areas without changing its name or
            its standards.
          </p>
          <div class="dgrid" id="dgrid">
            <?php foreach ($site['divisions'] as $division): ?>
              <div class="drow">
                <svg viewBox="0 0 64 64" aria-hidden="true">
                  <polygon points="32,4 56,18 56,46 32,60 8,46 8,18" fill="none" stroke="<?= htmlspecialchars($division['color'], ENT_QUOTES, 'UTF-8') ?>" stroke-width="4"></polygon>
                </svg>
                <div>
                  <h3><?= htmlspecialchars($division['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                  <p><?= htmlspecialchars($division['description'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>