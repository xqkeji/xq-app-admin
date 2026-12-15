<?php
return [
	//类名称可以省略当前的模块名称，例如model\模型类名称、form\表单类名称等
	'model\Dept'=>[
		//负责人 JSON 串归一化成数组再落库，程序文件放在 src/event 目录下。
		'beforeWrite'=>'Dept',
		'beforeInsert'=>'Dept',
	],

];