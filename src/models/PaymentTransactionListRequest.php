<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PaymentTransactionListRequest extends Model
{
    public $page;
    public $pageSize;
    public $date;

    public function rules()
    {
        return [
            [['page', 'pageSize', 'date'], 'required'],
            [['page', 'pageSize'], 'integer'],
            [['date'], 'safe'],
        ];
    }

    public function toQuery(): array
    {
        return [
            'page' => $this->page,
            'pageSize' => $this->pageSize,
            'date' => $this->date,
        ];
    }
}
