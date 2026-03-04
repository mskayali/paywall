<?php

namespace mskayali\paywall\models;

use yii\base\Model;
use yii\base\DynamicModel;

/**
 * BaseResponse model for Paywall API
 * @property int $ErrorCode
 * @property int $ErrorCodeType
 * @property bool $Result
 * @property string $Message
 * @property string $ErrorMessage
 * @property mixed $Body
 */
class BaseResponse extends Model
{
    public $ErrorCode;
    public $ErrorCodeType;
    public $Result;
    public $Message;
    public $ErrorMessage;
    public $Body;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // Required fields
            [['ErrorCode', 'Result', 'Message', 'Body'], 'required'],

            // Integer validation
            [['ErrorCode', 'ErrorCodeType'], 'integer'],

            // Boolean validation
            [['Result'], 'boolean'],

            // String validations
            [['Message', 'ErrorMessage'], 'string'],

            [['Body'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'ErrorCode' => 'Error Code',
            'Result' => 'Result',
            'Message' => 'Message',
            'Body' => 'Body',
            'ErrorMessage' => 'Error Message',
            'ErrorCodeType' => 'Error Code Type',
        ];
    }

    /**
     * Convert model to API format
     * @return array
     */
    public function toApiArray()
    {
        return [
            'ErrorCode' => (int)$this->ErrorCode,
            'Result' => (bool)$this->Result,
            'Message' => (string)$this->Message,
            'Body' => $this->Body,
            'ErrorCodeType' => $this->ErrorCodeType,
            'ErrorMessage' => $this->ErrorMessage,
        ];
    }
    protected function has_string_keys(?array $arr): bool
    {
        if ($arr === null) return false;
        return count(array_filter(array_keys($arr), 'is_string')) > 0;
    }
    protected function is_assoc(?array $arr): bool
    {
        if ($arr === null) return false;

        // Returns false for empty array (treat empty array as a list)
        if ($arr === []) return false;

        // If all keys are consecutive integers starting from 0, it is a list
        return array_keys($arr) !== range(0, count($arr) - 1);
    }
    protected function handle_array($input, $class)
    {
        if(is_array($input) === false) return $input;
        if ($input === null) return null;
        if ($input === []) return [];

        if($this->has_string_keys($input) || $this->is_assoc($input)){
            return new $class($input);
        }else{
            return array_map(function ($item) use ($class) {
                return new $class($item);
            }, $input);
        }
    }

    public function toResponse($class= null)
    {
        
        if($class==null){
            $class= DynamicModel::class;
        }
        if($this->toApiArray()['Result']){
            return new DynamicModel([
                'success' => (bool)$this->Result,
                'data' => $this->handle_array($this->Body, $class)
            ]);
        }else{
            return  new DynamicModel([
                'success' => (bool)$this->Result,
                'error' => array_filter([
                    'type' => (int)$this->ErrorCodeType,
                    'code' => (int)$this->ErrorCode,
                    'message' => implode(', ', array_filter([(string)$this->Message, (string)$this->ErrorMessage])),
                    'data' => $this->Body
                ])
            ]);
        }
    }
}
