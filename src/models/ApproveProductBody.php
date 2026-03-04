<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property ApproveProductItem[] $Success
 * @property ApproveProductFailItem[] $Fail
 */
class ApproveProductBody extends Model
{
    public $Success = [];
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
            'Success' => 'Successful Approvals',
            'Fail' => 'Failed Approvals',
        ];
    }

    public function load($data, $formName = null)
    {
        if (isset($data['Success']) && is_array($data['Success'])) {
            $this->Success = [];
            foreach ($data['Success'] as $item) {
                $model = new ApproveProductItem();
                $model->load($item, '');
                $this->Success[] = $model;
            }
        }
        if (isset($data['Fail']) && is_array($data['Fail'])) {
            $this->Fail = [];
            foreach ($data['Fail'] as $item) {
                $model = new ApproveProductFailItem();
                $model->load($item, '');
                $this->Fail[] = $model;
            }
        }
        return parent::load($data, $formName);
    }

    public function toApiArray()
    {
        return [
            'Success' => array_map(fn($m) => $m->toApiArray(), $this->Success),
            'Fail' => array_map(fn($m) => $m->toApiArray(), $this->Fail),
        ];
    }
}
