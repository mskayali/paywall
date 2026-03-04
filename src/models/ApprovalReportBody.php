<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property ApprovalReportProduct[] $Approved
 * @property ApprovalReportProduct[] $NotApproved
 */
class ApprovalReportBody extends Model
{
    public $Approved = [];
    public $NotApproved = [];

    public function rules()
    {
        return [
            [['Approved', 'NotApproved'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Approved' => 'Approved Products',
            'NotApproved' => 'Not Approved Products',
        ];
    }

    public function load($data, $formName = null)
    {
        parent::load($data, $formName);

        if (isset($data['Approved']) && is_array($data['Approved'])) {
            $this->Approved = array_map(function ($item) {
                $model = new ApprovalReportProduct();
                $model->load($item, '');
                return $model;
            }, $data['Approved']);
        }

        if (isset($data['NotApproved']) && is_array($data['NotApproved'])) {
            $this->NotApproved = array_map(function ($item) {
                $model = new ApprovalReportProduct();
                $model->load($item, '');
                return $model;
            }, $data['NotApproved']);
        }

        return true;
    }

    public function toApiArray(): array
    {
        return [
            'Approved' => array_map(fn($m) => $m->toApiArray(), $this->Approved),
            'NotApproved' => array_map(fn($m) => $m->toApiArray(), $this->NotApproved),
        ];
    }
}
