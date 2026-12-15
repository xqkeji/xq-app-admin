<?php
namespace xqkeji\app\admin\form\element;
use xqkeji\form\element\Rows;
/**
 * 部门负责人。弹窗字段取自 form\Leader（与本类同名，故无需声明 $form），表头与数据键也都由它推导。
 *
 * 值落在 leader 这一个字段上，落库为 MongoDB 原生数组 [{uid, uid_text, type, type_text}]，
 * 可按 leader.uid 反查部门；数组化由 src/event/Dept.php 的 beforeWrite 完成。
 * 布局在 src/form/template/Leader.php（$template 指向它），交互逻辑全在基类 Rows。
 */
class Leader extends Rows
{
    protected $name = 'leader';
    protected $text = '负责人';
    protected $template = 'leader';
    protected $vt = ['$required'];
}
