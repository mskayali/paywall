<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagListBody model for Paywall API
 *
 * @property TerminalTagItem[] $Items
 * @property TerminalTagPagination $Pagination
 */
class TerminalTagListBody extends Model
{
    public $Items = [];
    public $Pagination;

    public function rules()
    {
        return [
            [['Items', 'Pagination'], 'safe'],
        ];
    }

    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);

        if (isset($data['Items']) && is_array($data['Items'])) {
            $this->Items = [];
            foreach ($data['Items'] as $itemData) {
                $item = new TerminalTagItem();
                $item->load($itemData, '');
                $this->Items[] = $item;
            }
        }

        if (isset($data['Pagination']) && is_array($data['Pagination'])) {
            $this->Pagination = new TerminalTagPagination();
            $this->Pagination->load($data['Pagination'], '');
        }

        return $result;
    }

    public function toApiArray()
    {
        return [
            'Items' => array_map(fn($item) => $item instanceof TerminalTagItem ? $item->toApiArray() : $item, $this->Items),
            'Pagination' => $this->Pagination instanceof TerminalTagPagination ? $this->Pagination->toApiArray() : null,
        ];
    }
}
