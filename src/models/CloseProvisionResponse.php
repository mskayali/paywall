<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Close Provision Response Model
 * 
 * @property bool $success
 * @property int $status
 * @property string $message
 * @property array $errorMessages
 * @property array $data
 */
class CloseProvisionResponse extends Model
{
    public $success;
    public $status;
    public $message;
    public $errorMessages;
    public $data;

    public function rules()
    {
        return [
            [['success'], 'boolean'],
            [['status'], 'integer'],
            [['message'], 'string'],
            [['errorMessages', 'data'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'success' => 'Success',
            'status' => 'Status Code',
            'message' => 'Message',
            'errorMessages' => 'Error Messages',
            'data' => 'Response Data',
        ];
    }

    public function getIsSuccessful()
    {
        return $this->success === true;
    }

    public function hasResponseErrors()
    {
        return !empty($this->errorMessages);
    }
}