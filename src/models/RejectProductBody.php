<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property RejectProductSuccess[] $Success
 * @property RejectProductFail[] $Fail
 */
class RejectProductBody extends Model
{
    /** @var RejectProductSuccess[] */
    public array $Success = [];

    /** @var RejectProductFail[] */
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
            'Success' => 'Successful Products',
            'Fail' => 'Failed Products',
        ];
    }

    public function load($data, $formName = null): bool
    {
        if (isset($data['Success']) && is_array($data['Success'])) {
            $this->Success = array_map(function ($item) {
                $model = new RejectProductSuccess();
                $model->load($item, '');
                return $model;
            }, $data['Success']);
        }

        if (isset($data['Fail']) && is_array($data['Fail'])) {
            $this->Fail = array_map(function ($item) {
                $model = new RejectProductFail();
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
