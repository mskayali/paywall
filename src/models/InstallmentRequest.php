<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Installment Request Model
 * 
 * @property int $currencyid
 * @property float $amount
 * @property string $binnumber
 * @property bool $distinctduplicates
 * @property int $endoftheday
 * @property int $posid
 */
class InstallmentRequest extends Model
{
    public $currencyid;
    public $amount;
    public $binnumber;
    public $distinctduplicates;
    public $endoftheday;
    public $posid;

    public function rules()
    {
        return [
            [['currencyid', 'amount', 'distinctduplicates'], 'required'],
            [['currencyid', 'endoftheday', 'posid'], 'integer'],
            [['amount'], 'number'],
            [['distinctduplicates'], 'boolean'],
            [['binnumber'], 'string', 'max' => 8],
            [['binnumber'], 'match', 'pattern' => '/^[0-9]{6,8}$/', 'message' => 'Bin number must be 6-8 digits'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'currencyid' => 'Currency ID',
            'amount' => 'Payment Amount',
            'binnumber' => 'Bin Number (First 6-8 digits)',
            'distinctduplicates' => 'Distinct Duplicates',
            'endoftheday' => 'End of Day',
            'posid' => 'POS ID',
        ];
    }

    public function toApiArray()
    {
        $data = [
            'currencyid' => (int)$this->currencyid,
            'amount' => (float)$this->amount,
            'distinctduplicates' => (bool)$this->distinctduplicates,
        ];

        if (!empty($this->binnumber)) {
            $data['binnumber'] = (string)$this->binnumber;
        }

        if ($this->endoftheday !== null) {
            $data['endoftheday'] = (int)$this->endoftheday;
        }

        if ($this->posid !== null) {
            $data['posid'] = (int)$this->posid;
        }

        return $data;
    }
}