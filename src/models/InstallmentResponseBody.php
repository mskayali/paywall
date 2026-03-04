<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Installment Response Body Model
 * 
 * @property string $CardBank
 * @property string $CardBrand
 * @property string $CardFamily
 * @property string $CardKind
 * @property string $CardType
 * @property InstallmentOption[] $Options
 */
class InstallmentResponseBody extends Model
{
    public $CardBank;
    public $CardBrand;
    public $CardFamily;
    public $CardKind;
    public $CardType;
    public $Options = [];

    public function rules()
    {
        return [
            [['CardBank', 'CardBrand', 'CardFamily', 'CardKind', 'CardType'], 'string'],
            [['Options'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CardBank' => 'Card Bank',
            'CardBrand' => 'Card Brand',
            'CardFamily' => 'Card Family',
            'CardKind' => 'Card Kind',
            'CardType' => 'Card Type',
            'Options' => 'Installment Options',
        ];
    }

    public function getInstallmentOptions()
    {
        $options = [];
        if (is_array($this->Options)) {
            foreach ($this->Options as $option) {
                $installmentOption = new InstallmentOption();
                if (is_array($option)) {
                    $installmentOption->setAttributes($option, false);
                }
                $options[] = $installmentOption;
            }
        }
        return $options;
    }

    public function hasInstallmentOptions()
    {
        return !empty($this->Options);
    }

    public function getInstallmentCount()
    {
        return is_array($this->Options) ? count($this->Options) : 0;
    }
}