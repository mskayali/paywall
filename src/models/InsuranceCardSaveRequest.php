<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $RelationalId1
 * @property string|null $RelationalId2
 * @property string|null $RelationalId3
 * @property InsuranceCard $Card
 * @property bool|null $IncludeDetails
 */
class InsuranceCardSaveRequest extends Model
{
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $Card;
    public $IncludeDetails;

    public function rules()
    {
        return [
            [['RelationalId1', 'Card'], 'required'],
            [['RelationalId1', 'RelationalId2', 'RelationalId3'], 'string'],
            [['IncludeDetails'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'RelationalId1' => 'Relational ID 1',
            'RelationalId2' => 'Relational ID 2',
            'RelationalId3' => 'Relational ID 3',
            'Card' => 'Card information',
            'IncludeDetails' => 'Include card details',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'RelationalId1' => $this->RelationalId1,
            'RelationalId2' => $this->RelationalId2,
            'RelationalId3' => $this->RelationalId3,
            'Card' => $this->Card ? $this->Card->toApiArray() : null,
            'IncludeDetails' => $this->IncludeDetails,
        ], fn($v) => $v !== null);
    }
}
