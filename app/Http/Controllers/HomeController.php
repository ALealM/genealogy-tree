<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

class HomeController extends Controller
{
  public function tree()
  {
    $file = Storage::disk('public')->get('Daxcsa.json');
    
    $data = collect(json_decode($file, true))->sortBy('parent_id');
    
    $values = [];

    array_walk_recursive($data, function ($value, $key) use (&$values) {
            $values[$key][] = $value;
    });
    //dd($values['distributor_id']);

    $count = array_count_values($values['parent_id']);

    $results = [];
    $i=0;
    foreach($values['parent_id'] as $parentId){
        $results[$i]['parent_id'] = $parentId;
        $results[$i]['distributor_id'] = $values['distributor_id'][$i];
        $results[$i]['num_children'] = $values['num_children'][$i];
        $results[$i]['username'] = $values['username'][$i];
        $results[$i]['full_name'] = $values['full_name'][$i];
        $results[$i]['status'] = $values['status'][$i];
        $results[$i]['product_name'] = $values['product_name'][$i];
        $results[$i]['category_name'] = $values['category_name'][$i];
        $results[$i]['binary_placement'] = $values['binary_placement'][$i];
        $results[$i]['children'] = ($values['num_children'][$i]==0) ? 0 : $count[$values['distributor_id'][$i]];
        $i++;
    }

    $results = collect($results)->sortBy('parent_id');

    $tree = [];

    foreach($results as $res){
        $tree[] = $res;
    }

    //dd($tree);
    return view('tree',['tree' => $results]);
  }
}
