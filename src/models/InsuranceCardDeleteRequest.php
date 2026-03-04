<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $RelationalId1
 * @property string|null $RelationalId2
 * @property string|null $RelationalId3
 * @property string $UniqueCode
 */
class InsuranceCardDeleteRequest extends Model
{
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $UniqueCode;

    public function rules()
    {
        return [
            [['RelationalId1', 'UniqueCode'], 'required'],
            [['RelationalId1', 'RelationalId2', 'RelationalId3', 'UniqueCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'RelationalId1' => 'Relational ID 1',
            'RelationalId2' => 'Relational ID 2',
            'RelationalId3' => 'Relational ID 3',
            'UniqueCode' => 'Unique card code',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'RelationalId1' => $this->RelationalId1,
            'RelationalId2' => $this->RelationalId2,
            'RelationalId3' => $this->RelationalId3,
            'UniqueCode' => $this->UniqueCode,
        ], fn($v) => $v !== null);
    }
}
