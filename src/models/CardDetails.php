<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $CardBankId
 * @property string $CardBank
 * @property int $CardBrandId
 * @property string $CardBrand
 * @property int $CardFamilyId
 * @property string $CardFamily
 * @property int $CardKindId
 * @property string $CardKind
 * @property int $CardTypeId
 * @property string $CardType
 */
class CardDetails extends Model
{
    public $CardBankId;
    public $CardBank;
    public $CardBrandId;
    public $CardBrand;
    public $CardFamilyId;
    public $CardFamily;
    public $CardKindId;
    public $CardKind;
    public $CardTypeId;
    public $CardType;

    public function rules()
    {
        return [
            [['CardBank', 'CardBrand', 'CardFamily', 'CardKind', 'CardType'], 'string'],
            [['CardBankId', 'CardBrandId', 'CardFamilyId', 'CardKindId', 'CardTypeId'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CardBankId' => 'Bank ID',
            'CardBank' => 'Bank name',
            'CardBrandId' => 'Brand ID',
            'CardBrand' => 'Brand name',
            'CardFamilyId' => 'Family ID',
            'CardFamily' => 'Family name',
            'CardKindId' => 'Kind ID',
            'CardKind' => 'Card kind',
            'CardTypeId' => 'Card type ID',
            'CardType' => 'Card type',
        ];
    }

    public function toApiArray()
    {
        return [
            'CardBankId' => $this->CardBankId,
            'CardBank' => $this->CardBank,
            'CardBrandId' => $this->CardBrandId,
            'CardBrand' => $this->CardBrand,
            'CardFamilyId' => $this->CardFamilyId,
            'CardFamily' => $this->CardFamily,
            'CardKindId' => $this->CardKindId,
            'CardKind' => $this->CardKind,
            'CardTypeId' => $this->CardTypeId,
            'CardType' => $this->CardType,
        ];
    }
}
