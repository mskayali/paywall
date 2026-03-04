<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class ReconciliationListRequest extends Model
{
    public $datefrom;
    public $dateto;
    public $start;
    public $length;
    public $sortvalue;

    public function rules()
    {
        return [
            [['datefrom', 'dateto', 'start', 'length'], 'required'],
            [['datefrom', 'dateto'], 'date', 'format' => 'php:Y-m-d'],
            [['start', 'length'], 'integer'],
            [['sortvalue'], 'in', 'range' => ['asc', 'desc']],
        ];
    }

    public function toQueryParams(): array
    {
        return [
            'datefrom'   => $this->datefrom,
            'dateto'     => $this->dateto,
            'start'      => $this->start,
            'length'     => $this->length,
            'sortvalue'  => $this->sortvalue,
        ];
    }
}
