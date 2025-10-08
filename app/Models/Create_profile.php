<?php

namespace App\Models;

use CodeIgniter\Model;

class Create_profile extends Model
{
    protected $table      = 'create_profile';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = [
        'user_id',
        'matrimony_id',
        'first_name',
        'last_name',
        'physcial_status',
        'age',
        'fathername',
        'mothername',
        'email',
        'mobileno',
        'gender',
        'city',
        'citizenship',
        'dob',
        'education',
        'country',
        'skincolor',
        'address',
        'password',
        'shift',
        'rasi',
        'nachatiram',
        'cast',
        'asset',
        'assetdetail',
        'gowthram',
        'feet',
        'cm',
        'weight',
        'bloodgroup',
        'religion',
        'education_detail',
        'employed_in',
        'number_of_brothers',
        'number_of_sisters',
        'number_of_brothers_married',
        'number_of_sisters_married',
        'occupation',
        'company_business',
        'annual_income',
        'namaz_frequency',
        'church_attendance',
        'upload_jadhagam',
        'upload_navamsam_kattam',
        'upload_secimage',
        'upload_thirdimage',
        'mothertongue',
        'materialstatus',
        'willing',
        'state',
        'languagespeak',
        'languagewrite',
        'fatheroccupation',
        'motheroccupation',
        'image',
        'community',
        'visibility',
        'sub_caste',
        'familytype'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
