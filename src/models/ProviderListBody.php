<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ProviderListBody model for Paywall API
 *
 * @property Provider[] $Providers
 * @property Brand[] $Brands
 * @property Region[] $Regions
 */
class ProviderListBody extends Model
{
    public $Providers = [];
    public $Brands = [];
    public $Regions = [];

    public function rules()
    {
        return [
            [['Providers', 'Brands', 'Regions'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Providers' => 'Providers',
            'Brands' => 'Brands',
            'Regions' => 'Regions',
        ];
    }

    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);

        if (isset($data['Providers']) && is_array($data['Providers'])) {
            $this->Providers = [];
            foreach ($data['Providers'] as $providerData) {
                $provider = new Provider();
                $provider->load($providerData, '');
                $this->Providers[] = $provider;
            }
        }

        if (isset($data['Brands']) && is_array($data['Brands'])) {
            $this->Brands = [];
            foreach ($data['Brands'] as $brandData) {
                $brand = new Brand();
                $brand->load($brandData, '');
                $this->Brands[] = $brand;
            }
        }

        if (isset($data['Regions']) && is_array($data['Regions'])) {
            $this->Regions = [];
            foreach ($data['Regions'] as $regionData) {
                $region = new Region();
                $region->load($regionData, '');
                $this->Regions[] = $region;
            }
        }

        return $result;
    }

    public function toApiArray()
    {
        return [
            'Providers' => array_map(fn($provider) => $provider instanceof Provider ? $provider->toApiArray() : $provider, $this->Providers),
            'Brands' => array_map(fn($brand) => $brand instanceof Brand ? $brand->toApiArray() : $brand, $this->Brands),
            'Regions' => array_map(fn($region) => $region instanceof Region ? $region->toApiArray() : $region, $this->Regions),
        ];
    }
}
