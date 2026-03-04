<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfPaymentBody
 *
 * @property ApproveSelfPaymentSuccess[] $Success
 * @property ApproveSelfPaymentFail[] $Fail
 */
class ApproveSelfPaymentBody extends Model
{
    /** @var ApproveSelfPaymentSuccess[] */
    public array $Success = [];

    /** @var ApproveSelfPaymentFail[] */
    public array $Fail = [];

    public function rules(): array
    {
        return [
            [['Success', 'Fail'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'Success' => 'Successfully approved products',
            'Fail' => 'Failed products',
        ];
    }

    public function load($data, $formName = null): bool
    {
        if (isset($data['Success']) && is_array($data['Success'])) {
            $this->Success = array_map(function ($item) {
                $model = new ApproveSelfPaymentSuccess();
                $model->load($item, '');
                return $model;
            }, $data['Success']);
        }

        if (isset($data['Fail']) && is_array($data['Fail'])) {
            $this->Fail = array_map(function ($item) {
                $model = new ApproveSelfPaymentFail();
                $model->load($item, '');
                return $model;
            }, $data['Fail']);
        }

        return true;
    }

    public function toApiArray(): array
    {
        return [
            'Success' => array_map(fn($m) => $m->toApiArray(), $this->Success),
            'Fail' => array_map(fn($m) => $m->toApiArray(), $this->Fail),
        ];
    }
}
