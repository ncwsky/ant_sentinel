<?php
namespace admin\control;

use common\model\UserWithdraw;
use myphp\Helper;

class WithdrawAct extends Base{
	public function index(){
        $query = UserWithdraw::createQuery($_GET);
        $total = $query->count();
        $size = 20;
        $page = Q('page%d{1,}',1);
        $offset = Helper::getOffset($page, $size);
        $query->fields('id,uid,money,fee,remit_time,status,ctime,ways,account,account_name');
        $ret = $query->order("id desc")->limit($offset)->all();

        //return Helper::initPage($total, '', $page, $size);
        return $this->fetch('withdraw-index.html',[
            'ret'=>$ret,
            'statusBg'=>[
                UserWithdraw::STATUS_OK => 'bg-success',
                UserWithdraw::STATUS_NO => 'bg-secondary',
                UserWithdraw::STATUS_FAIL => 'bg-danger',
            ],
            'pages'=>Helper::initPage($total, '', $page, $size)
        ]);
	}

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{-1,1}');
        if ($status == 0) return self::fail('状态无效');
        UserWithdraw::updateAll(['status' => $status], ['id' => $id]);
        return self::ok();
    }

    /**
     * 转账
     * @return array
     * @throws \Exception
     */
    public function transfer()
    {
        $id = Q('id%d');
        db()->beginTrans();
        try {
            $withdraw = UserWithdraw::create()->where(['id' => $id])->lock()->one();
            if (!$withdraw) {
                throw new \Exception('提现数据无效');
            }
            if ($withdraw->status != UserWithdraw::STATUS_NO) {
                throw new \Exception('提现状态无效，当前状态:' . UserWithdraw::$statusMap[$withdraw->status]);
            }
            if (!\common\Aop::transfer($withdraw->account, $withdraw->account_name, $withdraw->money, '代发')) {
                throw new \Exception(\common\Aop::err());
            }
            $withdraw->status = UserWithdraw::STATUS_OK;
            $withdraw->remit_time = time();
            $withdraw->save();
        } catch (\Exception $e) {
            db()->rollBack();
            return self::fail($e->getMessage());
        }
        db()->commit();
        return self::ok();
    }
}