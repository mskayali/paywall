<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $JobId
 * @property string $DateFrom
 * @property string $DateTo
 * @property float $Earning
 * @property int $Count
 * @property bool $AnySuccess
 * @property ManualTriggerInquiryResult[] $Results
 */
class ManualTriggerInquiryBody extends Model
{
    public $JobId;
    public $DateFrom;
    public $DateTo;
    public $Earning;
    public $Count;
    public $AnySuccess;
    public $Results = [];

    public function rules()
    {
        return [
            [['JobId'], 'string'],
            [['DateFrom', 'DateTo'], 'safe'],
            [['Earning'], 'number'],
            [['Count'], 'integer'],
            [['AnySuccess'], 'boolean'],
            [['Results'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'JobId'      => 'Job Id',
            'DateFrom'   => 'Date From',
            'DateTo'     => 'Date To',
            'Earning'    => 'Earning',
            'Count'      => 'Count',
            'AnySuccess' => 'Any Success',
            'Results'    => 'Results',
        ];
    }

    public function load($data, $formName = null)
    {
        parent::load($data, $formName);

        if (isset($data['Results']) && is_array($data['Results'])) {
            $this->Results = array_map(function ($item) {
                $m = new ManualTriggerInquiryResult();
                $m->load($item, '');
                return $m;
            }, $data['Results']);
        }

        return true;
    }
}
