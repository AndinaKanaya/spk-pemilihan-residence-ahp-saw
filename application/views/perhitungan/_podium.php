<div class="podium">
<?php foreach ($top as $t): ?>
    <div class="podium-item <?= $t->rank == 1 ? 'first' : '' ?>">
        <div class="podium-rank">#<?= $t->rank ?></div>
        <div class="podium-name"><?= html_escape($t->nama) ?></div>
        <div class="podium-score"><?= number_format($t->nilai, 4) ?> <small>nilai preferensi</small></div>
        <ul class="meta-list">
            <?php foreach ($t->detail as $row): ?>
                <li><span class="muted"><?= html_escape($row['kriteria']) ?></span><span><?= html_escape($row['label']) ?></span></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endforeach ?>
</div>
