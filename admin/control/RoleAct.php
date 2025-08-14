<?php

namespace admin\control;

use admin\model\Role;
use myphp\Helper;

class RoleAct extends Base
{
    public function _init()
    {
        parent::_init();
        $this->assign('title', '角色管理');
    }

    //创建一个方法
    public function index()
    {
        $query = Role::createQuery($_GET);
        $total = $query->count();
        $size = Q('size%d{1,200}', 2);
        $page = Q('page%d{1,}', 1);
        $offset = Helper::getOffset($page, $size);
        $ret = $query->order("rank_val asc,id asc")->limit($offset)->all();

        return $this->fetch('role-index.html', [
            'ret' => $ret,
            'statusBg' => [
                Role::STATUS_OK => 'bg-success', //text-success
                Role::STATUS_NO => 'bg-secondary', //text-black
            ],
            'pages' => Helper::initPage($total, '', $page, $size)
        ]);
    }

    public function role()
    {
        if (Helper::isPost()) {
            if (!Role::toSave($_POST)) {
                return self::fail(Role::err());
            }
            return Helper::outMsg('保存成功！', Q('url:null', U('admin/role/index')));
        }

        $id = Q('id%d');
        $ret = [];
        if ($id != 0) {
            $ret = Role::where(['id' => $id])->one();
        }
        $backUrl = isset($_GET['id']) ? Helper::getReferer() : ''; //可能从侧边栏进来的
        $this->assign('id', $id);
        $this->assign('ret', $ret);
        $this->assign('url',  $backUrl ?: U('admin/role/index'));
        return $this->fetch('role-role.html');
    }

    private function _children($items): array
    {
        $trees = [];
        foreach ($items as $name => $ca) {
            if (is_array($ca)) {
                $item = ['text' => $name, 'state'=>['opened'=>true]]; //"selected" : true
                $item['children'] = $this->_children($ca);
                $trees[] = $item;
            } else {
                $trees[] = ['text' => $name, 'li_attr' => ['url'=>$ca]];
            }
        }
        return $trees;
    }
    public function roleTree()
    {
        $list = require __DIR__.'/../config.nodes.php';

        return $this->_children($list);
    }

    public function del()
    {
        $id = (int)$this->get('id');
        if (!Role::toDel($id)) {
            return self::fail(Role::err());
        }
        return Helper::outMsg('删除成功');
    }

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        if (!Role::toStatus($id, $status)) {
            return self::fail(Role::err());
        }
        return self::ok();
    }
}