<?php

declare(strict_types=1);

namespace admin\model;

use myphp\Value;

/**
 * Class Config
 * @package admin\model
 *
 * @property int $id
 * @property string $gname
 * @property string $name
 * @property string $des
 * @property string $type
 * @property string $val
 * @property int $status
 * @property int $issys
 * @property string $ctime
 */
class Config extends \admin\common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'config';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,gname,name,des,type,val,status,issys,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'int', 'rule' => ['d', 'min' => 0, 'max' => 4294967295]],
        'gname' => ['type' => 'varchar', 'rule' => ['s', 'max' => 10]],
        'name' => ['type' => 'varchar', 'rule' => ['s', 'max' => 25]],
        'des' => ['type' => 'varchar', 'rule' => ['s', 'max' => 150], 'def' => ''],
        'type' => ['type' => 'varchar', 'rule' => ['s', 'max' => 10]],
        'val' => ['type' => 'text', 'rule' => ['s', 'max' => 65535], 'def' => null],
        'status' => ['type' => 'int', 'rule' => ['d', 'min' => -128, 'max' => 127], 'def' => 1],
        'issys' => ['type' => 'int', 'rule' => ['d', 'min' => -128, 'max' => 127], 'def' => 0],
        'ctime' => ['type' => 'timestamp', 'rule' => ['date'], 'def' => 'CURRENT_TIMESTAMP']
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    public static function toNew($data)
    {
        $gname = Value::get($data, 'gname', '{10}', 'base');
        $name = Value::get($data, 'name', '{25}');
        $des = Q('des{150}');
        $type = Q('type{10}', 'string');

        if ($type == 'number' || $type == 'bool') {
            $val = Q('val%d');
            if ($type == 'bool') $val = $val > 0 ? 'true' : 'false';
        } else {
            $val = Q('val:null');
        }

        if ($name == '' || $des == '') return self::err('配置名称或配置说明为空');
        $hasId = self::where(['gname' => $gname, 'name' => $name])->val('id');
        if (!$hasId) return self::err('配置名称重名');

        return true;
    }

    public static function form($name,$type,$val): string
    {
        $str = '';
        switch($type){
            case 'pwd':
                $str = '<input name="'. $name .'" type="password" class="int" value="'. $val .'" style="width:390px;" />';
                break;
            case 'string':
                $str = '<input name="'. $name .'" type="text" class="int" value="'. $val .'" style="width:390px;" />';
                break;
            case 'number':
                $str = '<input name="'. $name .'" type="text" class="int" value="'. $val .'" />';
                break;
            case 'bool':
                $str = '<input name="'. $name .'" value="1" '. ($val == '1' ? 'checked="checked"' : '') .' type="radio">
            是
              <input name="'. $name .'" value="0" '. ($val == '0' ? 'checked="checked"' : '') .' type="radio">
              否';
                break;
            case 'bstring':
                $str = '<textarea name="'. $name .'" rows="4" class="int" style="width:390px;">'. html_encode($val) .'</textarea>';
                break;
        }
        return $str;
    }
}
