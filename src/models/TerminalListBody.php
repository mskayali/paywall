<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalListBody model for Paywall API
 *
 * @property TerminalItem[] $Items
 * @property TerminalPagination $Pagination
 */
class TerminalListBody extends Model
{
    public $Items = [];
    public $Pagination;

    public function rules()
    {
        return [
            [['Items', 'Pagination'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Items' => 'Items',
            'Pagination' => 'Pagination',
        ];
    }

    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);

        if (isset($data['Items']) && is_array($data['Items'])) {
            $this->Items = [];
            foreach ($data['Items'] as $itemData) {
                $item = new TerminalItem();
                $item->load($itemData, '');
                $this->Items[] = $item;
            }
        }

        if (isset($data['Pagination']) && is_array($data['Pagination'])) {
            $this->Pagination = new TerminalPagination();
            $this->Pagination->load($data['Pagination'], '');
        }

        return $result;
    }

    public function toApiArray()
    {
        return [
            'Items' => array_map(fn($item) => $item instanceof TerminalItem ? $item->toApiArray() : $item, $this->Items),
            'Pagination' => $this->Pagination instanceof TerminalPagination ? $this->Pagination->toApiArray() : null,
        ];
    }
}
