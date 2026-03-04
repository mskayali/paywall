<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionPagination model for Paywall API
 *
 * @property int $CurrentPage
 * @property int $PageCount
 * @property int $PageSize
 * @property int $TotalCount
 */
class ConnectionPagination extends Model
{
    public $CurrentPage;
    public $PageCount;
    public $PageSize;
    public $TotalCount;

    public function rules()
    {
        return [
            [['CurrentPage', 'PageCount', 'PageSize', 'TotalCount'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CurrentPage' => 'Current Page',
            'PageCount' => 'Page Count',
            'PageSize' => 'Page Size',
            'TotalCount' => 'Total Count',
        ];
    }

    public function toApiArray()
    {
        return [
            'CurrentPage' => (int)$this->CurrentPage,
            'PageCount' => (int)$this->PageCount,
            'PageSize' => (int)$this->PageSize,
            'TotalCount' => (int)$this->TotalCount,
        ];
    }
}
