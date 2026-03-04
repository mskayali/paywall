<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property CardListItem[] $items
 */
class CardListBody extends Model
{
    /** @var CardListItem[] */
    public $items = [];

    public function rules()
    {
        return [
            ['items', 'safe'],
        ];
    }

    public function load($data, $formName = null)
    {
        if (is_array($data)) {
            $this->items = [];
            foreach ($data as $row) {
                $item = new CardListItem();
                $item->load($row, '');
                $this->items[] = $item;
            }
            return true;
        }
        return false;
    }

    public function toApiArray()
    {
        return array_map(fn($item) => $item->toApiArray(), $this->items);
    }
}
