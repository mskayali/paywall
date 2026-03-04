<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property bool $Result
 * @property string $ResultMessage
 */
class ManualTriggerInquiryResult extends Model
{
    public $Result;
    public $ResultMessage;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [['ResultMessage'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Result'        => 'Result',
            'ResultMessage' => 'Result Message',
        ];
    }
}
