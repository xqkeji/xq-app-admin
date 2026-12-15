<?php
namespace xqkeji\app\admin\form\element;

use xqkeji\form\element\Text;

class Phone extends Text
{
    protected $name = 'phone';
    protected $text = '电话';
    protected $attrs = [
        'required' => 'true',
        'class' => 'form-control',
		'placeholder'=>'请输入电话',
    ];
    protected $filters = ['string'];
    protected $vt = ['$required'];
    protected $template = '@row';
}
