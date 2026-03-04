<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApprovalReportRequest
 *
 * Request model for marketplace approval report.
 *
 * @property string $DateFrom
 * @property string $DateTo
 * @property int $Start
 * @property int $Length
 * @property string|null $SortValue
 */
class ApprovalReportRequest extends Model
{
    /** @var string */
    public $DateFrom;

    /** @var string */
    public $DateTo;

    /** @var int */
    public $Start;

    /** @var int */
    public $Length;

    /** @var string|null */
    public $SortValue;

    public function rules()
    {
        return [
            [['DateFrom', 'DateTo', 'Start', 'Length'], 'required'],
            [['DateFrom', 'DateTo'], 'date', 'format' => 'php:Y-m-d'],
            [['Start', 'Length'], 'integer', 'min' => 0],
            [['SortValue'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'DateFrom'   => 'Start Date (yyyy-MM-dd)',
            'DateTo'     => 'End Date (yyyy-MM-dd)',
            'Start'      => 'Pagination Start',
            'Length'     => 'Pagination Length',
            'SortValue'  => 'Sort Direction (asc/desc)',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'datefrom'   => $this->DateFrom,
            'dateto'     => $this->DateTo,
            'start'      => $this->Start,
            'length'     => $this->Length,
            'sortvalue'  => $this->SortValue,
        ], function ($v) {
            return $v !== null;
        });
    }
}
