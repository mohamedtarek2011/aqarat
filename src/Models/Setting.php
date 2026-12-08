<?php

namespace App\Models;

use App\Core\Database;

/**
 * Setting model for site configuration
 */
class Setting
{
    private Database $db;
    private string $table = 'settings';

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Get all settings as key-value array
     */
    public function getAll(): array
    {
        $results = $this->db->fetchAll("SELECT setting_key, setting_value FROM {$this->table}");
        if (!is_array($results)) {
            return [];
        }
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * Get a single setting by key
     */
    public function get(string $key, $default = null): mixed
    {
        $result = $this->db->fetch(
            "SELECT setting_value FROM {$this->table} WHERE setting_key = :key",
            ['key' => $key]
        );
        return $result ? $result['setting_value'] : $default;
    }

    /**
     * Set a setting value
     */
    public function set(string $key, string $value): bool
    {
        $existing = $this->db->fetch(
            "SELECT id FROM {$this->table} WHERE setting_key = :key",
            ['key' => $key]
        );

        if ($existing) {
            return $this->db->update($this->table, ['setting_value' => $value], 'setting_key = :key', ['key' => $key]) > 0;
        } else {
            return $this->db->insert($this->table, ['setting_key' => $key, 'setting_value' => $value]) > 0;
        }
    }

    /**
     * Set multiple settings at once
     */
    public function setMultiple(array $settings): int
    {
        $count = 0;
        foreach ($settings as $key => $value) {
            if ($this->set($key, $value)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Delete a setting
     */
    public function delete(string $key): bool
    {
        return $this->db->delete($this->table, 'setting_key = :key', ['key' => $key]) > 0;
    }

    /**
     * Get settings grouped by category (for admin panel)
     */
    public function getGrouped(): array
    {
        $settings = $this->getAll();
        $groups = [
            'general' => [
                'office_name' => __('Office Name'),
                'office_phone' => __('Office Phone'),
                'office_email' => __('Office Email'),
                'office_address' => __('Office Address'),
                'whatsapp_number' => __('WhatsApp Number'),
            ],
            'appearance' => [
                'primary_color' => __('Primary Color'),
                'secondary_color' => __('Secondary Color'),
                'logo' => __('Logo'),
                'favicon' => __('Favicon'),
            ],
            'localization' => [
                'currency' => __('Currency Code'),
                'currency_symbol' => __('Currency Symbol'),
                'default_locale' => __('Default Language'),
            ],
            'seo' => [
                'meta_title' => __('Meta Title'),
                'meta_description' => __('Meta Description'),
                'meta_keywords' => __('Meta Keywords'),
            ],
        ];

        $result = [];
        foreach ($groups as $groupKey => $fields) {
            $result[$groupKey] = [];
            foreach ($fields as $fieldKey => $label) {
                $result[$groupKey][$fieldKey] = [
                    'label' => $label,
                    'value' => $settings[$fieldKey] ?? '',
                ];
            }
        }

        return $result;
    }

    /**
     * Get property types from settings
     */
    public function getPropertyTypes(): array
    {
        $types = $this->get('property_types', 'شقة,فيلا,أرض,محل,شاليه');
        return array_map('trim', explode(',', $types));
    }

    /**
     * Get cities from settings
     */
    public function getCities(): array
    {
        $cities = $this->get('cities', 'القاهرة,الجيزة,الإسكندرية,الساحل الشمالي,العاصمة الإدارية');
        return array_map('trim', explode(',', $cities));
    }

    /**
     * Get transaction types from settings
     */
    public function getTransactionTypes(): array
    {
        $types = $this->get('transaction_types', 'بيع,إيجار');
        return array_map('trim', explode(',', $types));
    }

    /**
     * Get finishing types from settings
     */
    public function getFinishingTypes(): array
    {
        $types = $this->get('finishing_types', 'تشطيب كامل,نصف تشطيب,بدون تشطيب,سوبر لوكس');
        return array_map('trim', explode(',', $types));
    }
}