<?php
namespace xqkeji\app\admin\form;
use xqkeji\form\Form;
class Twofactor extends Form
{
	protected $name = 'twofactor';
	// 口令字段刻意不挂 $required/$digit：本页两种提交走同一个表单，解绑只验密码不验口令，
	// 挂了必填就点不动「解除绑定」；口令对不对由动作按会话里那份待确认密钥判定。
	// 同理不用框架元素 $Twofactor——那是登录页的守卫字段，它挂的校验器要查库里的已绑密钥，
	// 绑定阶段密钥还在会话里，用它只会误报。
	// 两个按钮的 name 就是动作的分支依据：浏览器只提交被点击的那个，不需要隐藏域，也不需要脚本。
	protected $el=[
		[
			'@Password',
			'text'=>'当前登录密码',
		],
		[
			'$Text',
			'name'=>'twofactor',
			'text'=>'验证器口令',
			'template'=>'@row',
			'filters'=>['string'],
			'attrs'=>[
				'class'=>'form-control',
				'placeholder'=>'请输入验证器 App 的 6 位口令',
				'autocomplete'=>'one-time-code',
				'inputmode'=>'numeric',
				'maxlength'=>'6',
				'pattern'=>'[0-9]{6}',
			],
		],
		'@Csrf',
		[
			'@Submit',
			'name'=>'bind',
			'template'=>'@row',
			'attrs'=>[
				'value'=>'确认绑定',
			],
		],
		[
			'@Submit',
			'name'=>'unbind',
			'template'=>'@row',
			'attrs'=>[
				'value'=>'解除绑定',
				'class'=>'btn btn-outline-danger',
			],
		],
	];
}
