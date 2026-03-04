<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ProductReflectionUpdateBody
 *
 * @property boolean $Result
 * @property string|null $Message
 */
class ProductReflectionUpdateBody extends Model
{
    /** @var boolean */
    public $Result;

    /** @var string|null */
    public $Message;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [['Message'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Result' => 'Update Result',
            'Message' => 'Message',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Result' => $this->Result === null ? null : (bool)$this->Result,
            'Message' => $this->Message,
        ], function ($v) {
            return $v !== null;
        });
    }
}
