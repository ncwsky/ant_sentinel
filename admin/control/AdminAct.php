<?php

namespace admin\control;

use admin\model\Admin;
use admin\model\Role;
use myphp\Helper;

class AdminAct extends Base
{
    public function _init()
    {
        parent::_init();
        $this->assign('title', '管理员管理');
    }

    //创建一个方法
    public function index()
    {
        $query = Admin::createQuery($_GET);
        $total = $query->count();
        $size = Q('size%d{1,200}', 20);
        $page = Q('page%d{1,}', 1);
        $offset = Helper::getOffset($page, $size);
        //$query->fields('id,role,username,name,phone,mail,login_ip,login_time,ctime,status');
        $ret = $query->order("id desc")->limit($offset)->all();
        $roles = Role::fields('id,rank_val,name')->idx('id')->order('rank_val')->all();

        return $this->fetch('admin-index.html', [
            'ret' => $ret,
            'roles' => $roles,
            'statusBg' => [
                Admin::STATUS_OK => 'bg-success', //text-success
                Admin::STATUS_NO => 'bg-secondary', //text-black
            ],
            'pages' => Helper::initPage($total, '', $page, $size)
        ]);
    }

    public function user()
    {
        if (Helper::isPost()) {
            $id = (int)$this->post('id');
            if (!Admin::toSave($_POST, $id)) {
                return self::fail(Admin::err());
            }
            return Helper::outMsg('保存成功！', Q('url:null', U('admin/admin/index')));
        }
        $id = (int)$this->get('id');
        $ret = [];
        if ($id != 0) {
            $ret = Admin::where(['id' => $id])->one();
        }

        $roles = Role::fields('id,name')->order('rank_val desc')->all();
        $backUrl = isset($_GET['id']) ? Helper::getReferer() : U('admin/admin/user'); //可能从侧边栏进来的
        return $this->fetch('admin-user.html', [
            'id' => $id,
            'ret' => $ret,
            'roles' => $roles,
            'url' => $backUrl ?: U('admin/admin/index')
        ]);
    }

    public function del()
    {
        $id = (int)$this->get('id');
        if (!Admin::toDel($id)) {
            return self::fail(Admin::err());
        }
        return Helper::outMsg('删除成功');
    }

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        if (!Admin::toStatus($id, $status)) {
            return self::fail(Admin::err());
        }
        return self::ok();
        //Admin::updateAll(['status' => $status], ['id' => $id, 'id>1']); //初始管理账号不允许操作
        //return self::ok();
    }
}