<?php

namespace admin\control;

use common\AdminAuth;
use admin\model\Admin;
use common\model\Order;
use common\model\OrderList;
use myphp\Helper;

class IndexAct extends Base
{
    use \common\TraitControl;

    //左侧菜单
    private function _generateMenu()
    {
        $menuData = require __DIR__ . '/../config.menu.php';
        $html = '<ul class="nav-drawer">';
        foreach ($menuData as $item) {
            $html .= $this->_generateMenuItem($item);
        }
        $html .= '</ul>';
        return $html;
    }

    private function _generateMenuItem($item): string
    {
        if (!empty($item['sub'])) {
            $subHtml = '';
            foreach ($item['sub'] as $subItem) {
                $subHtml .= $this->_generateMenuItem($subItem);
            }
            if (!$subHtml) {
                return '';
            }
            return '<li class="nav-item nav-item-has-subnav"><a href="javascript:">' . (empty($item['icon']) ? '' : '<i class="' . $item['icon'] . '"></i>') . '<span>' . $item['name'] . '</span></a><ul class="nav nav-subnav">' . $subHtml . '</ul></li>' . PHP_EOL;
        } else {
            if (!AdminAuth::chkPurview($item['url'])) {
                return '';
            }
            return '<li class="nav-item"><a class="multitabs" href="' . U($item['url']) . '">' . (empty($item['icon']) ? '' : '<i class="' . $item['icon'] . '"></i>') . '<span>' . $item['name'] . '</span></a></li>' . PHP_EOL;
        }
    }

    public function main()
    {
        $last15Day = time() - 15 * 86400;
        //最近15天收入统计
        $orderCount = OrderList::fields("DATE_FORMAT(ctime,'%Y%m%d') ymd,count(*) num,sum(money) total")->idx('ymd')->where("status>0 and ctime>='" . date("Y-m-d", $last15Day) . "'")->all();
        //上月总收入统计
        $orderLastMonthCount = OrderList::fields("count(*) num,sum(money) total")->where("status>0 and ctime>='" . date("Y-m-01", strtotime('-1 month')) . "' and ctime<'" . date("Y-m-01") . "'")->one();

        $time = time();
        for ($day = 14; $day >= 0; $day--) {
            $ymd = date("Ymd", $time - $day * 86400);
            //echo $ymd,PHP_EOL;
            if (!isset($orderCount[$ymd])) {
                $orderCount[$ymd] = [
                    'num' => 0, 'total' => 0
                ];
            }
        }
        ksort($orderCount);
        $chart = [
            'ymd' => [],
            'num' => [],
            'total' => [],
        ];
        foreach ($orderCount as $ymd => $v) {
            //echo $ymd,substr($ymd,4, 2).'-'.substr($ymd,-2),PHP_EOL;
            $chart['ymd'][] = substr($ymd, 4, 2) . '-' . substr($ymd, -2);
            $chart['num'][] = $v['num'];
            $chart['total'][] = $v['total'];
        }
        $ymdOrder = $orderCount[date("Ymd")];
        $yesOrder = $orderCount[date("Ymd", time() - 86400)];

        return $this->fetch('main.html', [
            'ymdOrder' => $ymdOrder,
            'yesOrder' => $yesOrder,
            'chart' => $chart,
            'o_last_month' => $orderLastMonthCount
        ]);
    }

    public function index()
    {
        return $this->fetch('index.html', [
            'menuHtml' => $this->_generateMenu()
        ]);
    }

    public function login()
    {
        if (Helper::isPost()) { //执行登陆
            if (!retryErrLimitIp('adm', false, $errMsg)) {
                return self::fail($errMsg);
            }

            $user = Q('post.username{20}');
            $pwd = Q('post.password{32}');

            if (empty($user) || empty($pwd)) {
                return self::fail('用户名或密码不能为空');
            }
            /*
            if (!CodeIsTrue("code")) {
                return self::fail('您输入的验证码错误');
            }*/
            //返回数据库对象
            $admin = Admin::create()->where(['username' => $user])->one();

            if (empty($admin)) {
                retryErrLimitIp('adm', true, $errMsg);
                $msg = "账户名错误，" . $errMsg;
                toLog($msg, 'adminlogin');
                return self::fail($msg);
            } else {
                if (!password_verify($pwd, $admin['password'])) {
                    retryErrLimitIp('adm', true, $errMsg);
                    toLog('用户' . $user . ' 密码(' . $pwd . ')输入错误!', 'adminlogin');
                    return self::fail("密码错误，" . $errMsg);
                } else {
                    if (!$admin['status']) {
                        toLog('用户 ' . $user . ' 账号已禁用, 无法登陆!', 'adminlogin');
                        return self::fail('您的用户账号已禁用!');
                    }
                    //用户
                    cookie('adminName', $user);
                    //session
                    session('adminRole', $admin['role']);
                    session('adminId', $admin['id']);

                    $ip = GetIP();
                    //$admin->login_time=time();
                    //$admin->login_ip=$ip;
                    //$admin->save();
                    $post = ['login_time' => date("Y-m-d H:i:s"), 'login_ip' => $ip];
                    db()->update($post, Admin::tableName(), 'id=' . $admin['id']);

                    toLog('用户 ' . $user . ' 登陆成功!', 'adminlogin');
                    return self::ok([], '登陆成功!');
                    //self::redirect(U('admin/index/index'));
                }
            }
        }
        return $this->fetch('login.html');
    }

    //登出
    public function logout()
    {
        cookie('adminName', null);
        cookie('adminRoleName', null);
        session('adminRole', null);
        session('adminId', null);
        //cookie(null);
        //session(null);
        return self::redirect(U('admin/index/login'));
    }

    public function editPwd()
    {
        $id = (int)session('adminId');
        if (Helper::isPost()) {
            if (empty($_POST['old_pwd']) || empty($_POST['password'])) {
                return self::fail('请输入密码信息');
            }
            if (!Admin::toSave($_POST, $id, false)) {
                return self::fail(Admin::err());
            }
            return Helper::outMsg('修改成功！', U('admin/index/logout'));
        }
        return $this->fetch('edit-pwd.html');
    }

    public function profile()
    {
        $id = (int)session('adminId');
        if (Helper::isPost()) {
            if (!Admin::toSave($_POST, $id, false)) {
                return self::fail(Admin::err());
            }
            return Helper::outMsg('更新成功！');
        }
        return $this->fetch('profile.html', [
            'ret' => Admin::where(['id' => $id])->one()
        ]);
    }
}