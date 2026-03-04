<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentListRequest model for Paywall API
 *
 * @property int $pageIndex
 * @property int $pageSize
 * @property string|null $startDate
 * @property string|null $endDate
 */
class PaymentListRequest extends Model
{
    public $pageIndex;
    public $pageSize;
    public $startDate;
    public $endDate;

    public function rules()
    {
        return [
            [['pageIndex', 'pageSize'], 'required'],
            [['pageIndex', 'pageSize'], 'integer'],
            [['startDate', 'endDate'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pageIndex' => 'Page Index',
            'pageSize' => 'Page Size',
            'startDate' => 'Start Date',
            'endDate' => 'End Date',
        ];
    }

    public function toApiArray()
    {
        return [
            'pageIndex' => (int)$this->pageIndex,
            'pageSize' => (int)$this->pageSize,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ];
    }
}
