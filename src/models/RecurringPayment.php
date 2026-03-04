<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringPayment extends Model
{
    public $Id;
    public $CardOwnerName;
    public $CardNumber;
    public $CurrencyId;
    public $InstallmentId;
    public $Amount;
    public $Activities = [];

    public function rules()
    {
        return [
            [['Id', 'CurrencyId', 'InstallmentId'], 'integer'],
            [['CardOwnerName', 'CardNumber'], 'string'],
            [['Amount'], 'number'],
            [['Activities'], 'safe'],
        ];
    }

    public static function fromArray(array $data): self
    {
        $model = new self();
        $model->setAttributes($data, false);

        if (isset($data['Activities'])) {
            foreach ($data['Activities'] as $activity) {
                $activityModel = new RecurringPaymentActivity();
                $activityModel->setAttributes($activity, false);
                $model->Activities[] = $activityModel;
            }
        }

        return $model;
    }
}
