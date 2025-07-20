<?php

namespace admin\control;

use common\model\Order;
use admin\common\OutExcel;
use user\model\UserMoney;
use myphp\Helper;
use myphp\Request;

class UserMoneyAct extends Base
{
    public function index()
    {
        $errMsg = $this->limitQueryDate('start', 'end', null, '-1 month', '-3 month', '仅允许查询连续3月的数据');
        if ($errMsg) {
            die($errMsg);
            return Helper::outMsg('0:' . $errMsg);
        }
        $export = Q('export%b');
        OutExcel::$csv = true;
        if ($export && empty($_SERVER['IS_CLI_RUN']) && $this->queryDateDiff > 2 * 86400) { #超出2天的数据走后端处理
            if (!OutExcel::toExport(session('adminId'), Request::pathInfo(), $_GET, null, '流水明细')) {
                return Helper::outMsg('0:' . OutExcel::err(), '', '', 3);
            }
            return Helper::outMsg('1:已发出excel生成指令，请稍后通过【导出下载列表】点击下载！', '', '', 3);
        }

        $query = UserMoney::createQuery($_GET);
        $total = $query->count();
        $size = Q('size%d{1,200}', 30);
        $page = Q('page%d{1,}', 1);
        $offset = Helper::getOffset($page, $size);
        $query->fields('id,uid,money,curr_money,ctime,des');

        if ($export) {
            $ret = $query->order("ctime desc")->all();
            ini_set('memory_limit', '2048M');
            $headers = [
                ['name' => '会员ID', 'width' => 30, 'key' => 'uid'],
                ['name' => '记录时间', 'width' => 10, 'key' => 'ctime'],
                ['name' => '发生金额', 'width' => 10, 'key' => 'money'],
                ['name' => '当前余额', 'width' => 20, 'key' => 'curr_money'],
                ['name' => '说明', 'width' => 10, 'key' => 'des'],
            ];
            OutExcel::$csv = true;
            //脚本模式下 指定生成文件名
            if (!empty($_SERVER['IS_CLI_RUN'])) {
                OutExcel::$pFilename = OutExcel::realExportFile(session('adminId'), $_GET, null, '流水明细');
            }
            OutExcel::put('流水明细', $ret, $headers);
            //OutExcel::putSpout('流水明细', $ret, $headers);
            if (!empty($_SERVER['IS_CLI_RUN'])) { //脚本模式下 标记生成文件成功
                OutExcel::toExportStatusOk(session('adminId'), Request::pathInfo(), $_GET);
            }
            return $this->response;
        } else {
            $ret = $query->order("ctime desc")->limit($offset)->all();
        }

        return $this->fetch('user-money-index.html', [
            'ret' => $ret,
            'pages' => Helper::initPage($total, '', $page, $size),
            'hasExportList' => OutExcel::hasExportList(session('adminId'), Request::pathInfo()), #是否有正导出或可下载的列表
            'exportUrl' => U('admin/index/export-list', ['cmd' => Request::pathInfo()])
        ]);
    }
}