<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagListRequest model for Paywall API
 *
 * @property int $pageIndex
 * @property int $pageSize
 * @property string $terminalId
 */
class TerminalTagListRequest extends Model
{
    public $pageIndex;
    public $pageSize;
    public $terminalId;

    public function rules()
    {
        return [
            [['pageIndex', 'pageSize', 'terminalId'], 'required'],
            [['pageIndex', 'pageSize'], 'integer', 'min' => 0],
            [['terminalId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pageIndex' => 'Page Index',
            'pageSize' => 'Page Size',
            'terminalId' => 'Terminal ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'pageIndex' => (int)$this->pageIndex,
            'pageSize' => (int)$this->pageSize,
            'terminalId' => (string)$this->terminalId,
        ];
    }
}
