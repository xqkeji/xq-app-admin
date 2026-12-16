<?php
namespace xqkeji\app\admin\table;

use xqkeji\form\TreegridTable;

class Dept extends TreegridTable
{
    protected $name = 'admin_dept';
    protected $foot = '~FootDept';

    // 表格元素列表
    protected $el = [
        '@Id',
        '~NameDept',
        '~LeaderDept',
        '~PhoneDept',
        '@Email',
        '~VirtualDept',
        '@Status',
        '~EditDeleteDept',
    ];
}
