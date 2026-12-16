<?php
namespace xqkeji\app\admin\composer;
use MongoDB\Driver\Manager;
use MongoDB\Driver\Command;
use MongoDB\Driver\BulkWrite;
use MongoDB\BSON\ObjectId;
class Install
{
    public static function getRootPath():string
    {
        return getcwd();
    }
    public static function getRootConfigPath():string
    {
        return self::getRootPath() . DIRECTORY_SEPARATOR . 'config';
    }
    public static function postInstall() : void
    {
        $configPath=self::getRootConfigPath();
        $containerFile=$configPath.DIRECTORY_SEPARATOR.'container.php';

        if(is_file($containerFile))
        {
            $config=include($containerFile);
            if(isset($config['db']))
            {
                $db=$config['db'];
                $hostname=$db['hostname'] ?? '';
                $hostport=$db['hostport'] ?? '';
                $database=$db['database'] ?? '';
                $username=$db['username'] ?? '';
                $password=$db['password'] ?? '';
                if(!empty($username))
                {
                    $uri='mongodb://'.$username.':'.$password.'@'.$hostname.':'.$hostport;
                }
                else
                {
                    $uri='mongodb://'.$hostname.':'.$hostport;
                }
                $mustInsert=true;
                $manager = new Manager($uri,['serverSelectionTryOnce'=>false,'serverSelectionTimeoutMS'=>500,'connectTimeoutMS'=>500]);
                //创建索引
                $cmd = new Command([
                    // 集合名
                    'createIndexes' => 'admin_user',
                    'indexes' => [
                        [
                            // 索引名
                            'name' => 'admin_user_unique',
                            // 索引字段数组
                            'key' => [
                                'username' => 1
                            ],
                            'unique'=>true,
                        ],
                    ],
                ]);
                $result = $manager->executeCommand($database, $cmd)->toArray();
                if (!empty($result)) {
                    $ok = intval($result[0]->ok);
                    if($ok>0)
                    {
                        echo "创建管理员集合username字段唯一索引成功！\r\n";
                    }
                    else
                    {
                        echo "创建管理员集合username字段唯一索引失败！\r\n";
                    }
                }
                //创建email唯一索引：用户表单没有邮箱输入口，多数行是无/空 email，
                //纯 unique 会把多条缺失键当成相同的 null 而报 E11000，故限定只对非空邮箱生效
                $cmd = new Command([
                    // 集合名
                    'createIndexes' => 'admin_user',
                    'indexes' => [
                        [
                            // 索引名
                            'name' => 'admin_user_email_unique',
                            // 索引字段数组
                            'key' => [
                                'email' => 1
                            ],
                            'unique'=>true,
                            'partialFilterExpression'=>['email'=>['$gt'=>'']],
                        ],
                    ],
                ]);
                $result = $manager->executeCommand($database, $cmd)->toArray();
                if (!empty($result)) {
                    $ok = intval($result[0]->ok);
                    if($ok>0)
                    {
                        echo "创建管理员集合email字段唯一索引成功！\r\n";
                    }
                    else
                    {
                        echo "创建管理员集合email字段唯一索引失败！\r\n";
                    }
                }
                //创建登录封禁集合的唯一索引：同一 IP + 作用域 对同一账号只有一行在计数
                $cmd = new Command([
                    'createIndexes' => 'admin_login_ban',
                    'indexes' => [
                        [
                            'name' => 'admin_login_ban_ip_scope_username_unique',
                            'key' => [
                                'ip' => 1,
                                'scope' => 1,
                                'username' => 1
                            ],
                            'unique'=>true,
                        ],
                    ],
                ]);
                $result = $manager->executeCommand($database, $cmd)->toArray();
                if (!empty($result)) {
                    $ok = intval($result[0]->ok);
                    if($ok>0)
                    {
                        echo "创建登录封禁集合ip+scope+username字段唯一索引成功！\r\n";
                    }
                    else
                    {
                        echo "创建登录封禁集合ip+scope+username字段唯一索引失败！\r\n";
                    }
                }
                //

                $id = new ObjectId("58514b454a495f41444d494e");
                $filter = ['_id' => $id];
                $cmd = new Command([
                    'count' => 'admin_user', 
                    'query' => $filter 
                ]);
                $result=$manager->executeCommand($database, $cmd)->toArray();
                if (!empty($result)) {
                    $count = intval($result[0]->n);
                    if($count>0)
                    {
                        $mustInsert=false;
                    }
                }
                if($mustInsert)
                {
                    $bulk = new BulkWrite();
                    $user=[
                        '_id'=>$id,
                        'username'=>'xqkeji',
                        'password'=>'$2y$10$MDY2VHhrbEdrWGwxTmxtQOhPFb2CY4PX6ji26vedZ0.5dwIpFW3pm',
                        'fullname'=>'xqkeji.cn',
                        'email'=>'support@xqkeji.cn',
                        'status'=>1,
                        'is_root'=>1,
                        'login_time'=>0,
                        'login_counts'=>0,
                        'login_ip'=>'',
                        'reg_time'=>time(),
                        'reg_ip'=>'127.0.0.1',
                    ];
                    $bulk->insert($user);
                    $manager->executeBulkWrite($database.'.admin_user', $bulk); 
                    echo "创建默认管理员账号：xqkeji,密码：xqkeji,请第一次登录系统后修改密码！\r\n";
                }

                //初始化部门树
                self::seedDept($manager,$database);

            }
            else
            {
                throw new \Exception("the config file:\"$containerFile\" can not found 'db' config!" , 404);
            }
        }
        else
        {
            throw new \Exception("the config file:\"$containerFile\" not exists!" , 404);
        }
        
    }

    //树字段按线上 admin_dept 的实测形态写死：根节点 right_value = 2 × 节点总数（含根），
    //parent_id 是 _id 的十六进制字符串而不是 ObjectId；负责人/邮箱/电话等字段不写键，
    //与线上没有这些字段的行同源，也不会把空串交给 src\event\Dept 的归一化钩子。
    private static function seedDept(Manager $manager, string $database): void
    {
        $collection = 'admin_dept';
        $rootId = '58514b454a495f524f4f5430';
        //只在除根以外没有任何部门的库里播种，避免动已有站点的数据
        $cmd = new Command([
            'count' => $collection,
            'query' => ['parent_id' => ['$ne' => '']]
        ]);
        $result = $manager->executeCommand($database, $cmd)->toArray();
        if (!empty($result) && intval($result[0]->n) > 0)
        {
            echo "部门集合已有数据，跳过初始部门创建！\r\n";
            return;
        }
        $rows = [
            ['_id' => '58514b454a495f4445505431', 'name' => '技术部', 'parent_id' => $rootId, 'depth' => 1, 'left_value' => 2, 'right_value' => 7],
            ['_id' => '58514b454a495f4445505432', 'name' => '开发部', 'parent_id' => '58514b454a495f4445505431', 'depth' => 2, 'left_value' => 3, 'right_value' => 4],
            ['_id' => '58514b454a495f4445505433', 'name' => '设计部', 'parent_id' => '58514b454a495f4445505431', 'depth' => 2, 'left_value' => 5, 'right_value' => 6],
            ['_id' => '58514b454a495f4445505434', 'name' => '行政部', 'parent_id' => $rootId, 'depth' => 1, 'left_value' => 8, 'right_value' => 9],
        ];
        $now = time();
        $rightValue = 2 * (count($rows) + 1);
        $bulk = new BulkWrite();
        $cmd = new Command([
            'count' => $collection,
            'query' => ['_id' => new ObjectId($rootId)]
        ]);
        $result = $manager->executeCommand($database, $cmd)->toArray();
        if (!empty($result) && intval($result[0]->n) > 0)
        {
            //脚手架建的根是 1..2，不撑开区间树查询会漏掉下面这些节点
            $bulk->update(['_id' => new ObjectId($rootId)], ['$set' => ['right_value' => $rightValue, 'update_time' => $now]]);
        }
        else
        {
            $bulk->insert([
                '_id' => new ObjectId($rootId),
                'name' => 'XQKEJI_TREE_ROOT',
                'parent_id' => '',
                'depth' => 0,
                'left_value' => 1,
                'right_value' => $rightValue,
                'create_time' => $now,
                'update_time' => $now,
            ]);
        }
        foreach ($rows as $row)
        {
            $row['_id'] = new ObjectId($row['_id']);
            $row['status'] = 1;
            $row['create_time'] = $now;
            $row['update_time'] = $now;
            $bulk->insert($row);
        }
        $manager->executeBulkWrite($database . '.' . $collection, $bulk);
        echo "创建初始部门：技术部（下设开发部、设计部）、行政部！\r\n";
    }
    
}