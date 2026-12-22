<?php
namespace xqkeji\app\admin\form;
use xqkeji\form\Form;
/**
 * 管理员解绑某个账号的二次验证。
 *
 * 两个字段对应动作里的两道闸门：username 是「动谁」，password 是「你确实是管理员本人」。
 * 目标账号刻意不用 @Username——那个基础元素挂了 $unique（新增账号时才成立），
 * 在本页会把「必须存在的账号」判成「不能存在的账号」。
 */
class Twofactorunbind extends Form
{
	protected $name = 'twofactorunbind';
	protected $el=[
		[
			'$Text',
			'name'=>'username',
			'text'=>'要解绑的账号',
			'template'=>'@row',
			'filters'=>['string'],
			'vt'=>[
				'$required',
			],
			'attrs'=>[
				'class'=>'form-control',
				'autocomplete'=>'off',
				'placeholder'=>'填对方的登录账号名或邮箱',
			],
		],
		[
			'@Password',
			'text'=>'当前登录密码',
		],
		'@Csrf',
		[
			'@Submit',
			'template'=>'@row',
			'attrs'=>[
				'value'=>'解除绑定',
				'class'=>'btn btn-outline-danger',
			],
		],
	];
}
