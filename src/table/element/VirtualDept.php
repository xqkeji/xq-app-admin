<?php
namespace xqkeji\app\admin\table\element;

use xqkeji\App;
use xqkeji\app\base\table\element\SwitchCheck;

class VirtualDept extends SwitchCheck
{
    protected $name = 'list-virtual';
    protected $text = '虚拟';
    protected $el = [
        [
            '$div',
            'name' => 'list-virtual',
            'attrs' => [
                'style' => 'width:32px;margin:auto;',
                'class' => 'form-check form-switch',
            ],
            'el' => [
                [
                    '$check',
                    'name' => 'virtual',
                    'attrs' => [
                        'class' => 'form-check-input',
                    ],
                ],
            ],
        ],
    ];

    public function export($value)
    {
        return App::t($value ? 'admin dept virtual yes' : 'admin dept virtual no');
    }
}
