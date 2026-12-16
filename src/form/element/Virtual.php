<?php
namespace xqkeji\app\admin\form\element;

use xqkeji\app\base\form\element\SwitchCheck;

class Virtual extends SwitchCheck
{
    protected $name = 'virtual';
    protected $text = '虚拟部门';
    protected $defaultValue = 0;
	protected $attrs = [
        'value' => 1,
        'class' => 'form-check-input',
    ];
}
