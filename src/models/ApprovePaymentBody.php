<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApprovePaymentBody
 *
 * Response body for ApprovePayment service.
 *
 * @property ApprovePaymentResult[] $Success
 * @property ApprovePaymentResult[] $Fail
 */
class ApprovePaymentBody extends Model
{
    /** @var ApprovePaymentResult[] */
    public $Success = [];

    /** @var ApprovePaymentResult[] */
    public $Fail = [];

    public function rules()
    {
        return [
            [['Success', 'Fail'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Success' => 'Approved Products',
            'Fail' => 'Failed Products',
        ];
    }

    public function load($data, $formName = null)
    {
        if (isset($data['Success']) && is_array($data['Success'])) {
            foreach ($data['Success'] as $item) {
                $model = new ApprovePaymentResult();
                $model->load($item, '');
                $this->Success[] = $model;
            }
        }
        if (isset($data['Fail']) && is_array($data['Fail'])) {
            foreach ($data['Fail'] as $item) {
                $model = new ApprovePaymentResult();
                $model->load($item, '');
                $this->Fail[] = $model;
            }
        }
        return parent::load($data, $formName);
    }

    public function toApiArray(): array
    {
        return [
            'Success' => array_map(static fn($m) => $m->toApiArray(), $this->Success),
            'Fail' => array_map(static fn($m) => $m->toApiArray(), $this->Fail),
        ];
    }
}
