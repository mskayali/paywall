<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property GetDebtByProductItem[] $items
 */
class GetDebtByProductBody extends Model
{
    public $items = [];

    public function load($data, $formName = null)
    {
        if (is_array($data)) {
            $this->items = [];
            foreach ($data as $row) {
                $item = new GetDebtByProductItem();
                $item->load($row, '');
                $this->items[] = $item;
            }
        }
        return true;
    }

    public function toApiArray(): array
    {
        return array_map(fn($item) => $item->toApiArray(), $this->items);
    }
}
