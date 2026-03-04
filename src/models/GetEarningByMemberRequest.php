<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $memberid
 * @property integer $start
 * @property integer $length
 * @property string $sortvalue
 * @property string $sortcolumn
 * @property string|null $datefrom
 * @property string|null $dateto
 */
class GetEarningByMemberRequest extends Model
{
    public $memberid;
    public $start;
    public $length;
    public $sortvalue;
    public $sortcolumn;
    public $datefrom;
    public $dateto;

    public function rules()
    {
        return [
            [['memberid', 'start', 'length', 'sortvalue', 'sortcolumn'], 'required'],
            [['memberid', 'start', 'length'], 'integer'],
            [['sortvalue'], 'in', 'range' => ['asc', 'desc']],
            [['sortcolumn'], 'in', 'range' => ['Id']],
            [['datefrom', 'dateto'], 'datetime', 'format' => 'php:Y-m-d\TH:i:s', 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'memberid' => 'Member Id',
            'start' => 'Start',
            'length' => 'Length',
            'sortvalue' => 'Sort Value',
            'sortcolumn' => 'Sort Column',
            'datefrom' => 'Date From',
            'dateto' => 'Date To',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'memberid' => (int)$this->memberid,
            'start' => (int)$this->start,
            'length' => (int)$this->length,
            'sortvalue' => (string)$this->sortvalue,
            'sortcolumn' => (string)$this->sortcolumn,
            'datefrom' => $this->datefrom ? (string)$this->datefrom : null,
            'dateto' => $this->dateto ? (string)$this->dateto : null,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
