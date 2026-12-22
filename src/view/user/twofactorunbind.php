<?php
$this->setMainView("admin");
?>
<div id="xqkeji-page-body" class="card xq-twofactor-unbind-page">
  <div class="card-header bg-warning align-items-center">
      <div class="row">
          <div class="col-8 col-md-4">
              <h5 class="align-items-center">
              <?=$pageTitle?>
              </h5>
          </div>
      </div>
  </div>
  <div class="card-body">
    <?php
	  $this->outputFlash();
	  ?>
	  <div class="alert alert-secondary">
		<div class="fw-bold">什么时候用这一页</div>
		<div class="text-muted">管理员换了手机、卸载过验证器 App，或手机时间对不上导致口令一直校验不过时，在这里解绑他一个人的二次验证。解绑后他用密码登录，再自己去「二次验证」页重新绑定。</div>
		<div class="text-muted mt-2">解绑会让这一个账号退回「只有密码」，所以只在确认对方是本人以后再做；提交要填你自己的登录密码，操作会记进日志。</div>
		<div class="text-muted mt-2">不要去关后台的「用户二次验证」总开关来救一个人：开关一关，全站账号都不再要口令。</div>
	  </div>
	  <?php
	  echo $form;
	?>
  </div>
</div>
