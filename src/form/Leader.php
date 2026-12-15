<?php
namespace xqkeji\app\admin\form;

use xqkeji\form\Form;

/**
 * 负责人单行的字段（弹窗内容，也是小表格的列定义来源）。
 *
 * 与 form\element\Leader 同名，所以控件不用声明 $form：改这里就同时改了弹窗字段、
 * 表头标题（取各元素的 $text）与落库的取值键（取各元素的 $name），没有第二份列声明要同步。
 */
class Leader extends Form
{
    protected $name = 'leader';

    // 表单元素列表
    protected $el = [
        '~LeaderUser',
        '~LeaderType',
    ];
}
