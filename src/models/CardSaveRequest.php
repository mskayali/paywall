<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property bool|null $PartnerBased
 * @property string|null $PartnerIdentity
 * @property string $RelationalId1
 * @property string|null $RelationalId2
 * @property string|null $RelationalId3
 * @property Card $Card
 * @property bool|null $IncludeDetails
 */
class CardSaveRequest extends Model
{
    public $PartnerBased;
    public $PartnerIdentity;
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $Card;
    public $IncludeDetails;

    public function rules()
    {
        return [
            [['RelationalId1', 'Card'], 'required'],
            [['PartnerBased', 'IncludeDetails'], 'boolean'],
            [['PartnerIdentity', 'RelationalId1', 'RelationalId2', 'RelationalId3'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PartnerBased' => 'Partner based storage',
            'PartnerIdentity' => 'Partner account identity',
            'RelationalId1' => 'Relational ID 1',
            'RelationalId2' => 'Relational ID 2',
            'RelationalId3' => 'Relational ID 3',
            'Card' => 'Card information',
            'IncludeDetails' => 'Include card details in response',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PartnerBased' => $this->PartnerBased,
            'PartnerIdentity' => $this->PartnerIdentity,
            'RelationalId1' => $this->RelationalId1,
            'RelationalId2' => $this->RelationalId2,
            'RelationalId3' => $this->RelationalId3,
            'Card' => $this->Card ? $this->Card->toApiArray() : null,
            'IncludeDetails' => $this->IncludeDetails,
        ], fn($v) => $v !== null);
    }
}
