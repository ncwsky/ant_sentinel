<?php

declare(strict_types=1);

namespace admin\model;

use myphp\Value;

/**
 * Class Role
 * @package admin\model
 *
 * @property int $id
 * @property int $rank_val
 * @property string $name
 * @property string $des
 * @property string $purview
 * @property int $status
 * @property string $ctime
 */
class Role extends \admin\common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'role';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,rank_val,name,des,purview,status,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 65535]],
        'rank_val' => ['type' => 'int', 'rule' => ['d', 'min' => -32768, 'max' => 32767]],
        'name' => ['type' => 'varchar', 'rule' => ['s', 'max' => 30], 'def' => ''],
        'des' => ['type' => 'varchar', 'rule' => ['s', 'max' => 250], 'def' => ''],
        'purview' => ['type' => 'text', 'rule' => ['s', 'max' => 65535], 'def' => null],
        'status' => ['type' => 'int', 'rule' => ['d', 'min' => -128, 'max' => 127], 'def' => 1],
        'ctime' => ['type' => 'timestamp', 'rule' => ['date'], 'def' => 'CURRENT_TIMESTAMP']
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [
        'name' => ['rule' => ['err' => '请输入角色名称']],
        'rank_val' => ['rule' => ['min' => 10, 'err' => '请输入级别值', 'err2' => '级别值不能小于等于10']],
    ];

    const INIT_ROLE_ID = 1; //初始管理角色ID
    const ADMIN_FLAG = '_all'; //管理员角色标识

    /**
     * @param array $params
     * @param Role|null $self
     * @return Role
     */
    public static function createQuery(array $params = [], Role $self = null): Role
    {
        $map = [];
        $id = $params['id'] ?? 0;
        if ($id) {
            $map = ['id' => $id];
        } else {
            $status = Value::get($params, 'status', '%d', 999);
            if ($status != 999) $map['status'] = $status;
        }
        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }

    public static function toSave(array $data): ?bool
    {
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        $purview = Value::get($data, 'purview', '%s');
/*
        $name = Value::get($data, 'name', '%s');
        $rank_val = isset($data['rank_val']) ? (int)$data['rank_val'] : 0;
        if (!$name) {
            return self::errNil('请输入角色名称');
        }
        if ($rank_val <= 10) {
            return self::errNil('级别值不能小于等于10');
        }*/

        try {
            if (!$purview) { //每个节点权限使用";"分隔
                return self::errNil('权限配置无效');
            }
            if ($id) {
                if ($id == self::INIT_ROLE_ID) {
                    return self::errNil('系统管理员角色不允许操作');
                }
                $one = self::create()->where(['id' => $id])->one();
                if (!$one) {
                    return self::errNil('角色ID无效');
                }
                $ok = $one->save($data);
            } else {
                $ok = self::insert($data);
            }
            if ($ok === false) {
                return false;
            }
        } catch (\Exception $e) {
            return self::errNil($e->getMessage());
        }
        return true;
    }

    public static function toDel(int $id, $force = false): ?bool
    {
        if ($id == self::INIT_ROLE_ID) {
            return self::errNil('系统管理员角色不允许操作');
        }
        if (!$force) {
            $count = Admin::where(['role' => $id])->count();
            if ($count > 0) {
                return self::errNil('请先对此角色组的用户进行处理！');
            }
        }

        self::delAll(['id' => $id]);
        return true;
    }

    public static function toStatus(int $id, $status): ?bool
    {
        if ($id == self::INIT_ROLE_ID) {
            return self::errNil('系统管理员角色不允许操作');
        }
        $currRoleId = (int)session("adminRole");
        if ($currRoleId == $id) {
            return self::errNil('不允许禁用自身角色');
        }
        self::updateAll(['status' => $status], ['id' => $id]);
        return true;
    }
}