<?php
namespace xqkeji\app\admin\form;

use xqkeji\form\Form;

class Dept extends Form
{
    protected $name = 'dept';

    // 表单元素列表
    protected $el = [
        '@Name',
        '~Phone',
        '@Email',
        '@Status',
        '~IsVirtual',
        '~Leader',
        '@Desc',
        '@SubmitReset',
    ];
}
