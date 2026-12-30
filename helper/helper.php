<?php

use App\Models\User as ModelsUser;
use App\Models\User_role_access;
use App\Models\User_access;
use App\Models\Role_access;
use App\Models\Role_common_access;
use App\Models\Page_placeholder;
use Illuminate\Support\Facades\Schema;

function change_date_format($date){
    $date_array = explode('/', $date);

    return $date_array[2]."-".$date_array[1]."-".$date_array[0];
}

function custome_money_format_bk($num) {
    $num = round($num);
    $explrestunits = "" ;
    if(strlen($num)>3){
        $lastthree = substr($num, strlen($num)-3, strlen($num));
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i < sizeof($expunit);  $i++){
            // creates each of the 2's group and adds a comma to the end
            if($i==0)
            {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            }else{
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash;
}

function custome_money_format($num) {
    $num = round($num);
    $negative = 0;

    if ($num < 0)
    {
        $negative = 1;
        $num = ltrim($num, '-');
    }

    $explrestunits = "" ;
    if(strlen($num)>3){
        $lastthree = substr($num, strlen($num)-3, strlen($num));
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i < sizeof($expunit);  $i++){
            // creates each of the 2's group and adds a comma to the end
            if($i==0)
            {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            }else{
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }

    if($negative==1){
        $thecash = '-'.$thecash;
    }

    return $thecash;
}

function num2word($num) {
    $words = ['One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten'];
    return $words[$num - 1] ?? $num;
}

if(!function_exists('isUserPermitted')){
    function isUserPermitted($type, $action){

        if (session()->has('pmz_user_id')) {

            if(session()->get('pmz_user_type') == 'user'){
                $user = ModelsUser::find(session()->get('pmz_user_id'));
                // dd($user->role_id);

                if($user->is_update == 1 && $user->is_verified == 1){
                    if($action == "menu"){
                        

                        $user_access = User_access::where('type',$type)->first();
                        if(!$user_access){
                            return false;
                        }
                        
                        $permission = User_role_access::select(['user_role_accesses.*','user_accesses.type'])
                            ->leftJoin('user_accesses', 'user_role_accesses.user_access_id', '=', 'user_accesses.id')
                            ->where('user_accesses.parent_id', $user_access->id)
                            ->where('user_role_accesses.is_list', 1)
                            ->where('user_role_accesses.user_role_id', $user->role_id)
                            ->first();

                        // dd($permission);

                        if (!$permission) {
                            return false;
                        }
                        if ($action == 'menu' && $permission) {
                            return true;
                        }
                    }else{
                        $permission = User_role_access::select(['user_role_accesses.*','user_accesses.type'])
                            ->leftJoin('user_accesses', 'user_role_accesses.user_access_id', '=', 'user_accesses.id')
                            ->where('user_role_accesses.user_role_id', $user->role_id)
                            ->where('user_accesses.type', $type)
                            ->first();

                        if (!$permission) {
                            return false;
                        }
                        if ($action == 'menu' && $permission) {
                            return true;
                        }
                        if ($permission->{'is_'.$action} == 1) {
                            return true;
                        }
                    }
                }else{
                    return false;
                }
                    
            }else if(session()->get('pmz_user_type') == 'super_admin'){
                return false;
            }else if(session()->get('pmz_user_type') == 'company'){
                if(session()->get('pmz_user_is_update') == 1){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
            
        }

        return false;
    }

}




if(!function_exists('isUserProjectPermitted')){
    function isUserProjectPermitted($type, $role_id,$action){

        if (session()->has('pmz_user_id')) {

            if(session()->get('pmz_user_type') == 'user'){
                $permission = Role_access::select(['role_accesses.*','role_common_accesses.type'])
                            ->leftJoin('role_common_accesses', 'role_accesses.role_common_access_id', '=', 'role_common_accesses.id')
                            ->where('role_accesses.role_id', $role_id)
                            ->where('role_common_accesses.type', $type)
                            ->first();

                if($permission){
                    if ($permission->{'is_'.$action} == 1) {
                        return true;
                    }else{
                        return false;
                    }
                }else{
                    return false;
                }
                    
            }else if(session()->get('pmz_user_type') == 'super_admin'){
                return true;
            }else if(session()->get('pmz_user_type') == 'company'){
                if(session()->get('pmz_user_is_update') == 1){
                    return true;
                }else{
                    return false;
                }
            }else{
                return false;
            }
            
        }

        return false;
    }

}

if (!function_exists('normalize_placeholder_page_url')) {
    function normalize_placeholder_page_url(?string $url = null): string
    {
        return Page_placeholder::normalizePageUrl($url);
    }
}

if (!function_exists('get_page_placeholders')) {
    function get_page_placeholders(?string $pageUrl = null): array
    {
        try {
            if (!Schema::hasTable('page_placeholders')) {
                return [];
            }

            $currentPath = $pageUrl !== null
                ? $pageUrl
                : (app()->bound('request') ? request()->path() : '/');
            $normalizedPage = Page_placeholder::normalizePageUrl($currentPath);

            $candidates = array_values(array_unique([$normalizedPage, '*']));
            $rows = Page_placeholder::where('status', 1)
                ->where(function ($q) use ($candidates) {
                    $q->whereIn('page_url', $candidates)
                      ->orWhere('page_url', 'like', '%{%');
                })
                ->get(['page_url', 'field_key', 'placeholder_text', 'id'])
                ->filter(function ($row) use ($normalizedPage) {
                    if ($row->page_url === '*' || $row->page_url === $normalizedPage) {
                        return true;
                    }
                    if (!str_contains($row->page_url, '{')) {
                        return false;
                    }
                    $pattern = preg_replace('/\\\\\{[^}]+\\\\\}/', '[^/]+', preg_quote($row->page_url, '#'));
                    return (bool) preg_match('#^' . $pattern . '$#', $normalizedPage);
                });

            if ($rows->isEmpty()) {
                return [];
            }

            $sorted = $rows->sortBy(function ($row) {
                return ($row->page_url === '*' ? 0 : 1) * 1000000000 + (int) $row->id;
            });

            $map = [];
            foreach ($sorted as $row) {
                $key = trim((string) $row->field_key);
                if ($key !== '') {
                    $map[$key] = (string) $row->placeholder_text;
                }
            }

            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('page_placeholder')) {
    function page_placeholder(string $fieldKey, string $default = '', ?string $pageUrl = null): string
    {
        $map = get_page_placeholders($pageUrl);
        return array_key_exists($fieldKey, $map) ? $map[$fieldKey] : $default;
    }
}


