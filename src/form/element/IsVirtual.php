<?php
namespace xqkeji\app\admin\form\element;

use xqkeji\app\base\form\element\SwitchCheck;

class IsVirtual extends SwitchCheck
{
    protected $name = 'is_virtual';
    protected $text = '虚拟部门';
	protected $attrs = [
        'value' => 0,
        'class' => 'form-check-input',
    ];
}
