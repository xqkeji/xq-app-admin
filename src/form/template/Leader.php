<?php
namespace xqkeji\app\admin\form\template;

/**
 * 「部门负责人」的排版层：只负责标题栏与栅格，控件本身（表格、弹窗字段原型、
 * 隐藏域、脚本）全部由基类 src/form/element/Rows.php 的 renderElement() 输出，
 * 所以换布局不用动逻辑，元素也可以脱离本模板单独用（.xq-rows 容器由元素自带）。
 */
class Leader
{
    public static function getTemplate()
    {
        return '<div class="form-group row align-items-start px-3">'
            . '<label class="col-12 col-md-2 col-form-label text-start text-md-end"><?=$text?></label>'
            . '<div class="col-12 col-md-4 mt-2 mt-md-0"><?=$content?></div>'
            . '</div>';
    }
}
