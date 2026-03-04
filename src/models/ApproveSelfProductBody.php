<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfProductBody
 *
 * @property ApproveSelfProductSuccess[] $Success
 * @property ApproveSelfProductFail[] $Fail
 */
class ApproveSelfProductBody extends Model
{
    /** @var ApproveSelfProductSuccess[] */
    public array $Success = [];

    /** @var ApproveSelfProductFail[] */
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
                $model = new ApproveSelfProductSuccess();
                $model->load($item, '');
                return $model;
            }, $data['Success']);
        }

        if (isset($data['Fail']) && is_array($data['Fail'])) {
            $this->Fail = array_map(function ($item) {
                $model = new ApproveSelfProductFail();
                $model->load($item, '');
                return $model;
            }, $data['Fail']);
        }

        return parent::load($data, $formName);
    }

    public function toApiArray(): array
    {
        return [
            'Success' => array_map(fn($s) => $s->toApiArray(), $this->Success),
            'Fail' => array_map(fn($f) => $f->toApiArray(), $this->Fail),
        ];
    }
}
