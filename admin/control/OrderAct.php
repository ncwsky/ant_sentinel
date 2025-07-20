<?php
namespace admin\control;

use common\model\Order;
use myphp\Helper;

class OrderAct extends Base{
	public function index(){
	    $query = Order::createQuery($_GET);
        //获取总行数
        $total = $query->count();
        $size = 30;
        $page = Q('page%d{1,}',1);
        $offset = Helper::getOffset($page, $size);
        $query->fields('id,uid,res_uid,days,money,pay_money,refund_money,pay_way,pay_time,status,ctime,order_sn,trade_no,body');
        $ret = $query->order("ctime desc,id desc")->limit($offset)->all();

        if(Q('export')){
            //todo
        }

        //return Helper::initPage($total, '', $page, $size);
		return $this->fetch('order-index.html',[
		    'ret'=>$ret,
            'statusBg'=>[
                Order::STATUS_YES => 'bg-info',
                Order::STATUS_NO => 'bg-secondary',
                Order::STATUS_REFUND => 'bg-warning',
                Order::STATUS_CLOSE => 'bg-danger',
            ],
            'pages'=>Helper::initPage($total, '', $page, $size)
        ]);
	}

	public function refund(){
	    $order_sn = Q('order_sn');
	    $money = Q('money%f{0,}');
        $remark = Q('des%{50}');
	    if(!Order::toRefund($order_sn, $money, $remark)){
	        return self::fail(Order::err());
        }
	    return self::ok();
    }
}