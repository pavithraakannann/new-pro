<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;



use Config\Services;
use Closure;
use Generator;
use App\Models\Routes as RouteTable;
use CodeIgniter\Database\RawSql;
use DateTime;


class Recategory extends BaseCommand
{
    protected $group       = 'Jobs';
    protected $name        = 'job:re-categorize';
    protected $description = 'Re populate categoy data to directory';

    public function run(array $params)
    {

        $db = db_connect();

        $Category = new \App\Models\Directory_category();
        $Directory = new \App\Models\Directory();

        $Categories = $Category->select('id,name')->get()->getResult();

        foreach ($Categories as $category) {
            $Directory->where('cat_id', $category->id)->set('cat_name', $category->name)->update();
        }

        $SQL = "SELECT * FROM (SELECT t1.cat_id,t2.id from (SELECT cat_id FROM `directory` GROUP BY cat_id) as t1 
                    LEFT JOIN directory_category as t2 ON t1.cat_id=t2.id) as t3  
                WHERE t3.id IS NULL";

        $emptyCategory = $db->query($SQL)->getResult();

        foreach ($emptyCategory as $cat) {
            $Directory->where('cat_id', $cat->cat_id)->set('cat_name', '')->update();
        }
    }
}
