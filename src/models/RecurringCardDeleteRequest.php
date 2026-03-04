<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCardDeleteRequest extends Model
{
    /** @var int Kart Id (RecurringCard list servisinden gelen) */
    public $Id;

    public function rules()
    {
        return [
            [['Id'], 'required'],
            [['Id'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Id' => $this->Id,
        ];
    }
}
