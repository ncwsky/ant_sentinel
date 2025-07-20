<?php
namespace admin\control;

use user\model\User;
use user\model\UserLoginLog;
use myphp\Helper;

class UserAct extends Base{
	public function index(){
        $query = User::createQuery($_GET);
        //获取总行数
        $total = $query->count();
        $size = Q('size%d{1,200}', 20);
        $page = Q('page%d{1,}',1);
        $offset = Helper::getOffset($page, $size);
        $query->fields('id,birth,face,nickname,sex,name,phone,ctime,status,vip,vip_exp,balance,login_ip,login_time');
        $ret = $query->order("id desc")->limit($offset)->all();

        return $this->fetch('user-index.html',[
            'ret'=>$ret,
            'statusBg'=>[
                User::STATUS_OK => 'bg-success',
                User::STATUS_LOCK => 'bg-secondary',
            ],
            'pages'=>Helper::initPage($total, '', $page, $size)
        ]);
	}

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        User::updateAll(['status' => $status], ['id' => $id]);
        return self::ok();
    }

    public function loginInfo(){
        $id = Q('id%d');
        $size = Q('size%d{1,50}', 10);
        $ret = UserLoginLog::fields('device,ip,ctime')->where(['uid'=>$id])->limit($size)->order('ctime desc')->all();
        return self::ok($ret);
    }

    public function view(){
        $id = Q('id%d');
        $user = User::fields('birth,nickname,sex,remark,pic,ext')->where(['id'=>$id])->one();
        if(!$user){
            return self::fail('用户无效');
        }
        $user['ext'] = $user['ext'] ? json_decode($user['ext'], true) : [];

        return $this->fetch('user-view.html',[
            'user'=>$user
        ]);
    }

    //软删除
    public function del()
    {
        $id = Q('id%d');
        User::updateAll(['status' => User::STATUS_DEL], ['id' => $id]);
        return self::ok();
    }
}