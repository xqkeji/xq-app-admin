<?php
namespace xqkeji\app\admin\event;

use xqkeji\app\admin\form\element\Leader;

/**
 * 部门模型事件：负责人写库前归一化成数组。
 *
 * 控件提交的是 JSON 字符串，而 admin_dept 在 MongoDB 里 —— 存原生数组才能用
 * where('leader.uid', $uid) 反查某人负责的部门。表单校验发生在取到提交值时，
 * 不受本钩子影响；回显由 Leader::parse 反向收敛（数组 / JSON / 旧文本三种形态同源）。
 */
class Dept
{
    public static function beforeWrite($model)
    {
        return self::normalize($model);
    }

    public static function beforeInsert($model)
    {
        return self::normalize($model);
    }

    private static function normalize($model)
    {
        $leader = $model->getAttr('leader');
        if ($leader === null) {
            return true;
        }
        // 用 data() 直写而不是 $model->leader=：setAttr 有「同字段只写一次」的闸门
        // （xqkeji/mongodb/Model.zep:1313），绑定阶段写过 leader 之后这里再赋值会被静默丢弃。
        // 差分入库看的是 data 与 origin（Model.zep:1275-1284），直写照样落库。
        $model->data('leader', Leader::parse($leader));
        return true;
    }
}
