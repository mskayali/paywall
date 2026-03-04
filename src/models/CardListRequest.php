<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $relationalid1
 * @property string|null $relationalid2
 * @property string|null $relationalid3
 * @property bool|null $includedetails
 * @property string|null $partneridentity
 */
class CardListRequest extends Model
{
    public $relationalid1;
    public $relationalid2;
    public $relationalid3;
    public $includedetails;
    public $partneridentity;

    public function rules()
    {
        return [
            [['relationalid1'], 'required'],
            [['relationalid1', 'relationalid2', 'relationalid3', 'partneridentity'], 'string'],
            [['includedetails'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'relationalid1' => 'Relational ID 1',
            'relationalid2' => 'Relational ID 2',
            'relationalid3' => 'Relational ID 3',
            'includedetails' => 'Include card details',
            'partneridentity' => 'Partner account identity',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'relationalid1' => $this->relationalid1,
            'relationalid2' => $this->relationalid2,
            'relationalid3' => $this->relationalid3,
            'includedetails' => $this->includedetails,
            'partneridentity' => $this->partneridentity,
        ], fn($v) => $v !== null);
    }
}
