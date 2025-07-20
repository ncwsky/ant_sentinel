<?php

namespace admin\control;

use admin\model\Menu;
use admin\model\Role;
use myphp\Helper;

class MenuAct extends Base
{
    public function _init()
    {
        parent::_init();
        $this->assign('title', '菜单管理');
    }

    //创建一个方法
    public function index()
    {
        $this->assign('row', Menu::getMenuList());
        return $this->fetch('menu-index.html');
    }

    public function menu()
    {
        $id = Q('id%d');
        $fid = Q('fid%d');

        $row = null;
        if ($id != 0) {
            $row = Menu::where(['id' => $id])->one();
        }
        if (empty($row)) {
            $row = ['id' => 0, 'name' => '', 'fid' => $fid, 'm' => '', 'c' => '', 'a' => '', 'para' => '', 'status' => 1];
        }
        $row['menuOption'] = Menu::getMenuOption(0, $row['fid']);
        $this->assign('row', $row);
        return $this->fetch('menu-item.html');
    }

    public function save()
    {
        if (!Menu::toSave($this->post())) {
            return self::fail(Menu::err());
        }
        return Helper::outMsg('保存成功');
    }

    public function del()
    {
        $id = (int)$this->get('id');
        if (!Role::toDel($id)) {
            return self::fail(Role::err());
        }
        return Helper::outMsg('删除成功');
    }

    public function sort()
    {
        $id = Q('id%d');
        $sort = Q('sort%d{0,65535}');
        Menu::updateAll(['sort' => $sort], ['id' => $id]);
        return self::ok();
    }

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        Menu::updateAll(['status' => $status], ['id' => $id]);
        return self::ok();
    }
}