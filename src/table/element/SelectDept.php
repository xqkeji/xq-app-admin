<?php
namespace xqkeji\app\admin\table\element;

use xqkeji\form\element\ListSelectModel;

class SelectDept extends ListSelectModel
{
    protected $name = 'dept_id';
    protected $text = '所属部门';
    protected $attrs = [
        'style' => 'min-width:200px;',
    ];
}
