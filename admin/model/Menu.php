<?php

declare(strict_types=1);

namespace admin\model;

use myphp\Value;

/**
* Class Menu
* @package admin\model
*
* @property int $id
* @property string $name
* @property int $fid
* @property string $m
* @property string $c
* @property string $a
* @property string $para
* @property int $sort
* @property int $status
*/
class Menu extends \admin\common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'menu';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,name,fid,m,c,a,para,sort,status';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 65535]],
        'name' => ['type' => 'varchar', 'rule' => ['s', 'max' => 30]],
        'fid' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 65535], 'def' => 0],
        'm' => ['type' => 'varchar', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'c' => ['type' => 'varchar', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'a' => ['type' => 'varchar', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'para' => ['type' => 'varchar', 'rule' => ['s', 'max' => 200], 'def' => ''],
        'sort' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 65535], 'def' => 0],
        'status' => ['type' => 'int', 'rule' => ['d', 'min' => -128, 'max' => 127], 'def' => 1]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];


    public static function toSave(array $data): ?bool
    {
        $id = Value::get($data, 'id', '%d');
        $name = Value::get($data, 'name', '%s');
        if (!$name) {
            return self::errNil('请输入菜单名称');
        }
        try {
            if (!$id) {
                $ok = self::insert($data);
            } else {
                $ok = self::updateAll($data, ['id' => $id]);
            }
            if ($ok === false) {
                return false;
            }
        } catch (\Exception $e) {
            return self::errNil($e->getMessage());
        }
        return true;
    }

    public static function toDel(int $id): ?bool
    {
        $row = self::fields('id')->where(['fid' => $id])->all();
        if (!empty($row)) {
            foreach ($row as $rs) {
                self::toDel($rs['id']);
            }
        }
        self::delAll(['id' => $id]);
        return true;
    }
    //静态
    //获取菜单列表 可指定上级菜单
    public static function getMenuList($fid = 0, $level = 0, $indent = true)
    {
        $tmpRow = [];

        $row = self::getMenuRow($fid);
        if (!empty($row)) {
            foreach ($row as $rs) {
                $leftStr = '';
                if ($indent) {
                    if ($level == 0) $leftStr = '|---';
                    else $leftStr = str_repeat("|---", $level) . '|---';
                }
                $rs['name'] = $leftStr . $rs['name'];
                $rs['level'] = $level;
                $tmpRow[] = $rs;

                $level++;
                $tmpRow = array_merge($tmpRow, self::getMenuList($rs['id'], $level, $indent));
                $level--;
            }
        }
        return $tmpRow;
    }

    //获取指定上级菜单的记录
    public static function getMenuRow($fid = 0, $status = -1)
    {
        $map = ['fid' => $fid];
        if ($status != -1) $map['status'] = $status;
        return self::where($map)->order('sort desc')->all();
    }

    //获取菜单列表 可指定上级菜单
    public static function getMenuOption($fid = 0, $curr_fid = 0, $level = 0): string
    {
        $tmpStr = '';

        $row = self::getMenuRow($fid);
        if (!empty($row)) {
            foreach ($row as $rs) {
                if ($level == 0) $leftStr = '|---';
                else $leftStr = str_repeat("|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;", $level) . '|---';

                if ($rs['id'] == $curr_fid) {
                    $tmpStr .= '<option value="' . $rs['id'] . '" selected="selected">' . $leftStr . $rs['name'] . '</option>';
                } else {
                    $tmpStr .= '<option value="' . $rs['id'] . '">' . $leftStr . $rs['name'] . '</option>';
                }

                $level++;
                $tmpStr .= self::getMenuOption($rs['id'], $curr_fid, $level);
                $level--;
            }
        }
        return $tmpStr;
    }
}
