<?php
namespace xqkeji\app\admin\form\element;

use xqkeji\form\element\Select;

/** 负责人行的「类型」字段：值 => 文案，同时也是列表里该列的显示映射 */
class LeaderType extends Select
{
    protected $name = 'type';
    protected $text = '类型';
    protected $attrs = [
        'class' => 'form-select mb-3',
    ];
    protected $items = [
        1 => '主负责人',
        2 => '副负责人',
    ];
}
