<?php
namespace App\Models;

use CodeIgniter\Model;

class GroupMemberModel extends Model
{
    protected $table = 'group_members';
    protected $primaryKey = 'id';
    protected $allowedFields = [
       'group_id',
        'member_name',
        'member_email',
        'member_phone',
        'member_state',          // ✅ Changed from member_state
        'member_address',        // ✅ Added
        'sponsored_by',          // ✅ Added
        'status',
        'member_maturity_date',
        'added_by'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // Get members by group
    public function getMembersByGroup($groupId)
    {
        return $this->where('group_id', $groupId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }
    
    // Count members in group
    public function countGroupMembers($groupId)
    {
        return $this->where('group_id', $groupId)->countAllResults();
    }
}