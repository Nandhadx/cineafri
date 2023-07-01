<?php

namespace App\Http\Controllers\Api\front;

use App\Http\Controllers\Controller;
use App\Models\FollowUser;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function followerslist(Request $request, $id)
    {
        if (($request->isMethod('get'))) {
            try {
                $user_id = base64_decode(urldecode($id));
                $followers = FollowUser::with(['followerDetail:user_id,image', 'followerData:id,name,username'])->where('following_id', $user_id)->paginate(6);

                return $this->sendApiResponse($followers, null);
            } catch (\Exception $e) {
                return $this->sendApiError($e->getMessage(), [], 500);
            }
        }
    }

    public function followinglist(Request $request, $id)
    {
        if (($request->isMethod('get'))) {
            try {
                $user_id = base64_decode(urldecode($id));
                $following = FollowUser::with(['followingData', 'followingDetail:user_id,image'])->where('follower_id', $user_id)->paginate(6);

                return $this->sendApiResponse($following, null);
            } catch (\Exception $e) {
                return $this->sendApiError($e->getMessage(), [], 500);
            }
        }
    }
}
