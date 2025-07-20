<?php

declare(strict_types=1);

namespace admin\model;

use myphp\Value;

/**
 * Class Admin
 * @package admin\model
 *
 * @property int $id
 * @property int $role
 * @property string $username
 * @property string $password
 * @property string $face
 * @property string $name
 * @property string $phone
 * @property string $mail
 * @property string $login_ip
 * @property string $login_time
 * @property string $ctime
 * @property int $status
 */
class Admin extends \admin\common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'admin';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,role,username,password,face,name,phone,mail,login_ip,login_time,ctime,status';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 4294967295]],
        'role' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 4294967295], 'def' => 0],
        'username' => ['type' => 'varchar', 'rule' => ['s', 'max' => 48]],
        'password' => ['type' => 'varchar', 'rule' => ['s', 'max' => 128], 'def' => ''],
        'face' => ['type' => 'varchar', 'rule' => ['s', 'max' => 255], 'def' => ''],
        'name' => ['type' => 'varchar', 'rule' => ['s', 'max' => 20], 'def' => ''],
        'phone' => ['type' => 'varchar', 'rule' => ['s', 'max' => 30], 'def' => ''],
        'mail' => ['type' => 'varchar', 'rule' => ['s', 'max' => 40], 'def' => ''],
        'login_ip' => ['type' => 'varchar', 'rule' => ['s', 'max' => 20], 'def' => ''],
        'login_time' => ['type' => 'timestamp', 'rule' => ['date'], 'def' => '0000-00-00 00:00:00'],
        'ctime' => ['type' => 'timestamp', 'rule' => ['date'], 'def' => 'CURRENT_TIMESTAMP'],
        'status' => ['type' => 'int', 'rule' => ['d', 'min' => -128, 'max' => 127], 'def' => 1]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    const INIT_ADMIN_ID = 1; //初始管理账号ID

    public static $statusMap = [
        self::STATUS_OK => '正常',
        self::STATUS_NO => '禁用',
    ];

    /**
     * @param array $params
     * @param Admin|null $self
     * @return Admin
     */
    public static function createQuery(array $params = [], Admin $self = null): Admin
    {
        $map = [];
        $uid = $params['uid'] ?? 0;
        if ($uid) {
            $map = ['id' => $uid];
        } else {
            $status = Value::get($params, 'status', '%d', 999);
            if ($status != 999) $map['status'] = $status;
            $role = Value::get($params, 'role', '%d', 0);
            if ($role) $map['role'] = $role;

            $phone = trim($params['phone'] ?? '');
            if ($phone) $map['phone::like'] = '%' . $phone . '%';
            $mail = trim($params['mail'] ?? '');
            if ($mail) $map['mail::like'] = '%' . $mail . '%';
        }
        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }

    public static function toSave(array $data, int $id = 0, bool $hasRole = true): ?Admin
    {
        $password = $data['password'] ?? '';
        unset($data['password']);
        if (!$hasRole) unset($data['role']); //不允许修改角色
        if ($id) {
            $admin = self::create()->where(['id' => $id])->one();
            if (!$admin) {
                return self::errNil('账号数据无效');
            }
            //修改密码
            $oldPwd = $data['old_pwd'] ?? '';
            if ($oldPwd) {
                if (!retryErrLimitIp('adm', false, $errMsg)) {
                    return self::errNil($errMsg);
                }
                if (!password_verify($oldPwd, $admin['password'])) {
                    retryErrLimitIp('adm', true, $errMsg);
                    return self::errNil('原始密码不匹配，' . $errMsg);
                }
            }
            if ($id == self::INIT_ADMIN_ID && isset($data['role'])) { //初始账号不允许修改角色
                if ($data['role'] != $admin['role']) {
                    return self::errNil('系统管理员角色不允许变更');
                }
                //unset($data['role']);
            }
        } else {
            $admin = new self();
            if (!$password) {
                return self::errNil('请输入密码');
            }
        }

        if (!empty($data['face']) && $data['face'] != $admin['face']) {
            tmpToFile($data['face'], '/up/face/', $isTmp); //临时上传文件处理
            if ($isTmp && $data['face']=='') { //是无效的临时文件 清空不保存
                unset($data['face']);
            } else {
                $unlinkFace = $admin['face'] ?: '';
            }

            /* //多图（旧）删除示例
            $pics = []; //保存前的图片列表
            //清除旧图片
            $new_pics = []; //当前图片列表
            $unlink_pics = [];
            if (!empty($pics)) {
                $unlink_pics = array_diff($pics, $new_pics);
            }
            foreach ($unlink_pics as $pic) {
                file_exists(ROOT . $pic) && @unlink(ROOT . $pic);
            }*/
        }
        if (empty($data['name'])) {
            $data['name'] = $data['username'];
        }

        $admin->setData($data);
        if ($password) {
            $admin->password = pwd($password);
        }
        if (false === $admin->save()) {
            return self::errNil(self::err());
        }
        if (!empty($unlinkFace) && $unlinkFace[0] == '/' && file_exists(SITE_WEB . $unlinkFace)) { //删除旧图片
            unlink(SITE_WEB . $unlinkFace);
        }
        return $admin;
    }

    public static function toDel(int $id): ?bool
    {
        if ($id == self::INIT_ADMIN_ID) { //初始账号不允许修改角色
            return self::errNil('系统管理员角色不允许删除');
        }
        $currLoginId = (int)session("adminId");
        if ($currLoginId == $id) {
            return self::errNil('不允许删除自身');
        }
        self::delAll(['id' => $id]);
        return true;
    }

    public static function toStatus(int $id, $status): ?bool
    {
        if ($id == self::INIT_ADMIN_ID) {
            return self::errNil('系统管理员角色不允许操作');
        }
        $currLoginId = (int)session("adminId");
        if ($currLoginId == $id) {
            return self::errNil('不允许禁用自身');
        }
        self::updateAll(['status' => $status], ['id' => $id]); //初始管理账号不允许操作
        //Admin::updateAll(['status' => $status], ['id' => $id, 'id>1']); //初始管理账号不允许操作
        return true;
    }
}