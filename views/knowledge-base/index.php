<?php
use yii\helpers\Url;
?>
<div class="container">
    <div class="block block-themes">
        <h3>Тема</h3>
        <?php foreach ($themes as $theme): ?>
            <div class="theme-item <?= $theme->id == $themeId ? 'active' : '' ?>">
                <a href="<?= Url::to(['knowledge-base/index', 'themeId' => $theme->id]) ?>">
                <?= $theme->name ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="block block-subthemes">
        <h3>Подтема</h3>
        <?php foreach ($subthemes as $subtheme): ?>
            <div class="subtheme-item <?= $subtheme->id == $subthemeId ? 'active' : '' ?>">
                <a href="<?= Url::to(['knowledge-base/index', 'themeId' => $themeId, 'subthemeId' => $subtheme->id]) ?>">
                <?= $subtheme->name ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="block block-content">
        <h3>Содержимое</h3>
        <p><?= $content->text ?? 'Нет данных' ?></p>
    </div>
</div>
