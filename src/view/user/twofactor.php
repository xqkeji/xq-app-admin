<?php
$this->setMainView("admin");
?>
<div id="xqkeji-page-body" class="card">
  <div class="card-header bg-success align-items-center">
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
	  // 视图变量按动作的条件写入：未开启或已绑定时没有 uri/secret，空值判定走 !empty 不会报未定义变量
	  if(!empty($twofactorBound)){
		?>
		<p>当前账号已绑定验证器。换设备时先解除绑定，再在新设备上重新绑定。</p>
		<?php
	  }elseif(!empty($twofactorUri)){
		?>
		<div class="xq-twofactor-setup" data-uri="<?=$twofactorUri?>">
		  <p>请用验证器 App 扫码，或手动输入下面的密钥；口令验证通过才会写入账号。</p>
		  <p>密钥：<span class="xq-twofactor-secret"><?=$twofactorSecret?></span></p>
		</div>
		<?php
	  }
	  echo $form;
	?>
  </div>
</div>
