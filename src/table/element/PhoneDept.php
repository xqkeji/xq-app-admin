<?php
namespace xqkeji\app\admin\table\element;

use xqkeji\form\element\ListItem;

class PhoneDept extends ListItem
{
    protected $name = 'phone';
    protected $text = '电话';
    protected $attrs = [
        'style' => 'min-width:120px;width:120px;',
    ];
}
