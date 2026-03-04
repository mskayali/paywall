<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionListRequest model for Paywall API
 *
 * @property int $pageIndex
 * @property int $pageSize
 */
class ConnectionListRequest extends Model
{
    public $pageIndex;
    public $pageSize;

    public function rules()
    {
        return [
            [['pageIndex', 'pageSize'], 'required'],
            [['pageIndex', 'pageSize'], 'integer', 'min' => 0],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pageIndex' => 'Page Index',
            'pageSize' => 'Page Size',
        ];
    }

    public function toApiArray()
    {
        return [
            'pageIndex' => (int)$this->pageIndex,
            'pageSize' => (int)$this->pageSize,
        ];
    }
}
