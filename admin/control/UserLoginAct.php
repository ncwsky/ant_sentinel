<?php

namespace admin\control;

use user\model\User;
use myphp\Helper;
use myphp\Request;
use user\model\UserLogin;

class UserLoginAct extends Base
{
    public function index(){
        $query = UserLogin::createQuery($_GET);
        //获取总行数
        $total = $query->count();
        $size = Q('size%d{1,200}', 20);
        $page = Q('page%d{1,}',1);
        $offset = Helper::getOffset($page, $size);
        $query->fields('id,uid,ways,login,ctime');
        $ret = $query->order("id desc")->limit($offset)->all();

        return $this->fetch('user-login.html',[
            'ret'=>$ret,
            'statusBg'=>[
                User::STATUS_OK => 'bg-success',
                User::STATUS_LOCK => 'bg-secondary',
            ],
            'pages'=>Helper::initPage($total, '', $page, $size)
        ]);
    }

    public function del()
    {
        $id = Q('id%d');
        $uid = UserLogin::where(['id' => $id])->val('uid');
        if (!$uid) {
            return self::fail('数据无效');
        }
        $count = UserLogin::where(['uid' => $uid])->count();
        if ($count == 1) {
            return self::fail('该用户至少需要保留一个登录方式');
        }
        UserLogin::delAll(['id' => $id]);
        return self::ok();
    }
}