<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "content".
 *
 * @property int $id
 * @property int $subtheme_id
 * @property string $text
 *
 * @property Subtheme $subtheme
 */
class Content extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'content';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subtheme_id', 'text'], 'required'],
            [['subtheme_id'], 'default', 'value' => null],
            [['subtheme_id'], 'integer'],
            [['text'], 'string'],
            [['subtheme_id'], 'exist', 'skipOnError' => true, 'targetClass' => Subtheme::class, 'targetAttribute' => ['subtheme_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subtheme_id' => 'Subtheme ID',
            'text' => 'Text',
        ];
    }

    /**
     * Gets query for [[Subtheme]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubtheme()
    {
        return $this->hasOne(Subtheme::class, ['id' => 'subtheme_id']);
    }

}
