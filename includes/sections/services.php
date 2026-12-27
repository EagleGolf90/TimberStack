<section class="band" id="services">
        <div class="wrap">
          <h2>What we build</h2>
          <p class="lede">
            One partner for the whole stack. Bring a rough idea, an aging system
            or a manual process that eats your week, and we will turn it into
            dependable software.
          </p>
          <div class="svc" id="svc">
            <?php foreach ($site['services'] as $service): ?>
              <article>
                <svg viewBox="0 0 64 64" aria-hidden="true">
                  <use href="#hx" style="color: <?= htmlspecialchars($service['color'], ENT_QUOTES, 'UTF-8') ?>"></use>
                </svg>
                <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <ul>
                  <?php foreach ($service['items'] as $item): ?>
                    <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                  <?php endforeach; ?>
                </ul>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>