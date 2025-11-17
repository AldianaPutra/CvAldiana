<?php namespace App\Models;
use CodeIgniter\Model;

class ProfileModel extends Model {
    protected $table = 'profile';
    protected $primaryKey = 'id';
    protected $allowedFields = ['full_name', 'job_title', 'email', 'phone', 'address', 'summary', 'photo_url'];
}