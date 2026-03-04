<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentProductsBody model for Paywall API
 *
 * @property PaymentProductItem[] $Items
 * @property Pagination $Pagination
 */
class PaymentProductsBody extends Model
{
    public $Items = [];
    public $Pagination;

    public function rules()
    {
        return [
            [['Items'], 'safe'],
            [['Pagination'], 'safe'],
        ];
    }

    public function __construct($config = [])
    {
        parent::__construct($config);

        if (isset($config['Items'])) {
            $this->Items = array_map(fn($item) => new PaymentProductItem($item), $config['Items']);
        }

        if (isset($config['Pagination'])) {
            $this->Pagination = new Pagination($config['Pagination']);
        }
    }
}
