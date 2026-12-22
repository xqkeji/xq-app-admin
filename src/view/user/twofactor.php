<?php
$this->setMainView("admin");
?>
<div id="xqkeji-page-body" class="card xq-twofactor-page<?=!empty($twofactorBound)?' is-bound':''?>">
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
		<div class="xq-twofactor-bound alert alert-success">
		  <div class="fw-bold">已绑定验证器</div>
		  <div class="text-muted">换了手机或卸载过验证器 App，口令会一直校验不过：先点下面的「解除绑定」，再在新设备上重新绑定。</div>
		</div>
		<?php
	  }elseif(!empty($twofactorUri)){
		?>
		<div class="form-group row align-items-start px-3 xq-twofactor-setup" data-uri="<?=htmlspecialchars($twofactorUri)?>" data-secret="<?=htmlspecialchars($twofactorSecret)?>">
		  <div class="col-12 col-md-2"></div>
		  <div class="col-12 col-md-4 text-center">
			<div class="xq-twofactor-qr border rounded bg-white p-2 d-inline-block"></div>
			<div class="xq-twofactor-steps mt-2">
			  <div>打开手机验证器 App，选「添加」再选「扫描二维码」，对准上面的码。</div>
			  <div class="text-muted small">安卓在自带应用商店搜「Authenticator」装微软那款；iPhone 用系统「密码」App 里的「添加验证码」。</div>
			</div>
			<details class="xq-twofactor-secret mt-2 text-start">
			  <summary class="text-muted small">扫不了码？手动输入密钥</summary>
			  <div class="mt-1">
				<span class="xq-twofactor-secret-label">密钥</span>
				<code class="xq-twofactor-secret-value"><?=$twofactorSecret?></code>
				<button type="button" class="btn btn-sm btn-outline-secondary xq-twofactor-copy" hidden>复制</button>
			  </div>
			</details>
		  </div>
		</div>
		<?php
	  }
	  ?>
	  <div class="xq-twofactor-result" hidden></div>
	  <?php
	  echo $form;
	?>
  </div>
</div>
