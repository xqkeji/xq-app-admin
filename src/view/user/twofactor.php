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
		<div class="row g-4 xq-twofactor-setup" data-uri="<?=htmlspecialchars($twofactorUri)?>" data-secret="<?=htmlspecialchars($twofactorSecret)?>">
		  <div class="col-12 col-md-auto">
			<div class="xq-twofactor-qr border rounded bg-white p-2"></div>
		  </div>
		  <div class="col">
			<ol class="xq-twofactor-steps">
			  <li>先装一个验证器 App：安卓在手机自带的应用商店搜「Authenticator」，装微软发布的那个（商店里可能显示成「微软身份验证器」，搜带 Microsoft 的全名或中文名反而搜不到）；iPhone 不用装，系统自带的「密码」App（iOS 15 及以上）里就有「添加验证码」。Google Authenticator 只走 Google Play，国内手机自带的商店一般搜不到。</li>
			  <li>在验证器 App 里选「添加」，再选「扫描二维码」对准左边的码。</li>
			  <li>不方便扫码就选「手动输入 / 输入设置密钥」，把下面的密钥整串粘贴进去，账户名随意，类型选「基于时间」。</li>
			  <li>App 每 30 秒换一个 6 位口令。填当前这个口令和你的登录密码，点「确认绑定」才会写入账号。</li>
			</ol>
			<div class="xq-twofactor-secret">
			  <span class="xq-twofactor-secret-label">密钥</span>
			  <code class="xq-twofactor-secret-value"><?=$twofactorSecret?></code>
			  <button type="button" class="btn btn-sm btn-outline-secondary xq-twofactor-copy" hidden>复制</button>
			</div>
			<p class="text-muted small mb-0">密钥是这页临时生成的一串随机数（Base32 编码，32 位字符＝160 位随机），验证器 App 用它按当前时间算出口令，服务端拿同一串核对；左边的二维码装的就是它。没点「确认绑定」之前它只存在你的会话里，刷新本页也不会换；绑定成功后密钥才落库。</p>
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
