<section class="band" id="process">
        <div class="wrap">
          <h2>How a project comes together</h2>
          <p class="lede">
            A clear path from first conversation to working software, with you
            able to see progress at every step.
          </p>
          <div class="steps" id="steps">
            <?php foreach ($site['process'] as $step): ?>
              <div class="step">
                <h3><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($step['description'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>