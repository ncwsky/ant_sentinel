<?php

namespace admin\control;

use admin\common\OutExcel;
use myphp\Value;

class Base extends \myphp\Control
{
    protected $db;

    //protected $backUrl = '';

    public function _init()
    {
        \myphp::conType('application/json');
        $this->db = db();

        $this->assign('sys_name', '后台管理系统');
        $this->assign('title', '');
        //$this->backUrl = Helper::getReferer();
    }

    public $queryDateDiff = 0; // 查询时间差
    public $queryDateLimit = true; // 查询时间限制验证
    public $queryIsYmd = false; //查询格式是Y-m-d

    //限制查询日期 Y-m-d H:i:s
    protected function limitQueryDate(string $startName, string $endName, \Closure $condFun = null, string $startDef = '-1 day', string $limit = '-1 month', string $msg = '仅允许查询连续1月的数据')
    {
        if (empty($_GET[$startName])) {
            if (!($condFun instanceof \Closure)) {
                $condFun = function () {
                    return true;
                };
            }
            if ($condFun()) {
                $_GET[$startName] = date('Y-m-d', strtotime($startDef)) . ($this->queryIsYmd ? '' : ' 00:00:00');
            }
        }
        $format = $this->queryIsYmd ? '%ymd' : ' %date';
        //默认显示最近一天的
        $start = Value::get($_GET, $startName, $format, date('Y-m-d', strtotime($startDef)) . ($this->queryIsYmd ? '' : ' 00:00:00'));
        $_GET[$endName] = $end = Value::get($_GET, $endName, $format, date('Y-m-d') . ($this->queryIsYmd ? '' : ' 23:59:59'));
        $startInt = strtotime($start);
        $endInt = strtotime($end);

        if ($endInt < $startInt) {
            return "结束时间必须大于开始时间";
        }
        if ($this->queryDateLimit) {
            if ((strtotime($limit, $endInt) - $startInt) > 3 * 86400) { // 时间判断
                return $msg;
            }
        }
        $this->queryDateDiff = $endInt - $startInt;
        return '';
    }

    public function get($name = null, $def = null)
    {
        return $this->request->get($name, $def);
    }

    public function post($name = null, $def = null)
    {
        return $this->request->post($name, $def);
    }

    //正导出或可下载的列表
    public function exportList()
    {
        $cmd = $this->get('cmd');
        return $this->fetch('export-list.html', [
            'exportList' => OutExcel::toExportList(session('adminId'), $cmd)
        ]);
    }

    /**
     * 定时清理过期的导出文件
     * php xxx xxx/clean
     */
    public function actionClean(){
        return OutExcel::toExportClean();
    }
}