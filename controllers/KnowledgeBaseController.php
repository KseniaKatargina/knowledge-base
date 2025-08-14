<?php

namespace app\controllers;

use app\models\Content;
use app\models\Subtheme;
use app\models\Theme;
use yii\web\Controller;

class KnowledgeBaseController extends Controller
{
    public function actionIndex($themeId = 1, $subthemeId = null)
    {
        $themes = Theme::find()->all();

                if ($subthemeId === null) {
            $firstSubtheme = Subtheme::find()->where(['theme_id' => $themeId])->orderBy('id')->one();
            $subthemeId = $firstSubtheme->id ?? null;
        }

        $subthemes = Subtheme::find()->where(['theme_id' => $themeId])->all();
        $content = Content::find()->where(['subtheme_id' => $subthemeId])->one();

        return $this->render('index', [
            'themes' => $themes,
            'subthemes' => $subthemes,
            'content' => $content,
            'themeId' => $themeId,
            'subthemeId' => $subthemeId
        ]);
    }

}