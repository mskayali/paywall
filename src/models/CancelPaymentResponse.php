<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Cancel Payment Response Model
 * 
 * @property int $ErrorCode
 * @property bool $Result
 * @property string $Message
 * @property mixed $Body
 */
class CancelPaymentResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    public $Body;

    public function rules()
    {
        return [
            [['ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['Message'], 'string'],
            [['Body'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ErrorCode' => 'Error Code',
            'Result' => 'Result',
            'Message' => 'Message',
            'Body' => 'Response Body',
        ];
    }

    public function getIsSuccessful()
    {
        return $this->Result === true && $this->ErrorCode === 0;
    }

    public function hasError()
    {
        return $this->ErrorCode !== 0 || $this->Result !== true;
    }

    public function getErrorMessage()
    {
        return $this->hasError() ? $this->Message : null;
    }
}