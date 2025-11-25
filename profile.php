<?php include('header.php'); ?>
<div class="container">
  <h2>個人資料</h2>
  <form method="post" action="profile.php">
    <div>
      <label>帳號（不可變更）</label><br>
      <input type="text" name="account">
    </div>
    <div>
      <label>姓名</label><br>
      <input type="text" name="name">
    </div>
    <hr>
    <p>若要變更密碼，請同時填入下列三項（若不變更密碼，請留空）：</p>
    <div>
      <label>舊密碼</label><br>
      <input type="password" name="old_password" autocomplete="current-password">
    </div>
    <div>
      <label>新密碼</label><br>
      <input type="password" name="new_password" autocomplete="new-password">
    </div>
    <div>
      <label>確認新密碼</label><br>
      <input type="password" name="confirm_password" autocomplete="new-password">
    </div>
    <div style="margin-top:8px;">
      <button type="submit">儲存變更</button>
    </div>
  </form>
</div>
<?php include('footer.php'); ?>