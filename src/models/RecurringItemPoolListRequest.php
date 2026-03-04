<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringItemPoolListRequest extends Model
{
    public $start;
    public $length;
    public $sortvalue;
    public $sortcolumn;
    public $datefrom;
    public $dateto;
    public $itemtype;
    public $itemname;
    public $amount;

    public function rules()
    {
        return [
            [['start', 'length', 'sortvalue', 'sortcolumn'], 'required'],
            [['start', 'length', 'itemtype'], 'integer'],
            [['amount'], 'number'],
            [['datefrom', 'dateto'], 'safe'],
            [['sortvalue'], 'in', 'range' => ['asc', 'desc']],
            [['sortcolumn'], 'in', 'range' => ['Id']],
            [['itemname'], 'string', 'max' => 255],
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'start'      => $this->start,
            'length'     => $this->length,
            'sortvalue'  => $this->sortvalue,
            'sortcolumn' => $this->sortcolumn,
            'datefrom'   => $this->datefrom,
            'dateto'     => $this->dateto,
            'itemtype'   => $this->itemtype,
            'itemname'   => $this->itemname,
            'amount'     => $this->amount,
        ], fn($v) => $v !== null);
    }
}
