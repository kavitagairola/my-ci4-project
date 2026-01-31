<?php
namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['setting_key', 'setting_value'];
    protected $useTimestamps = true;

    // Helper to get specific setting
    public function get_value($key)
    {
        $row = $this->where('setting_key', $key)->first();
        return $row ? $row['setting_value'] : null;
    }

    // Helper to update specific setting
    public function update_value($key, $value)
    {
        $exists = $this->where('setting_key', $key)->first();
        if ($exists) {
            return $this->where('setting_key', $key)->set(['setting_value' => $value])->update();
        } else {
            return $this->insert(['setting_key' => $key, 'setting_value' => $value]);
        }
    }
}