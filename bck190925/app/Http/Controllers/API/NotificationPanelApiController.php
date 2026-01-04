<?php

namespace App\Http\Controllers\API;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\PanelNotification;
use Illuminate\Http\Request;

class NotificationPanelApiController extends Controller
{
    public function getNotifications(Request $request){
        // $page = $request->page??1;
        $limit = $request->input('per_page'); // Default items per page
        $offset = (($request->input('page'))-1)*$limit; // Default page

        $notifications = PanelNotification::orderBy('id','DESC');
        $total = $notifications->count();
        if (isset($limit)) {
            $notifications =   $notifications->limit($limit)->offset($offset);
        }
        $notifications = $notifications->get();
        return CommonHelper::responseWithData($notifications,$total);
    }
}
