<?php include('header.php'); ?>
<div class="row justify-content-center">
   <div class="col-md-4">
     <div class="card shadow">
       <div class="card-body">
         <h4 class="card-title mb-4">登入</h4>
         <form method="post" action="login_process.php">
           <input type="hidden" name="redirect">
           <div class="mb-3">
             <label for="account" class="form-label">帳號</label>
             <input type="text" class="form-control" id="account" name="account" required>
           </div>
           <div class="mb-3">
             <label for="password" class="form-label">密碼</label>
             <input type="password" class="form-control" id="password" name="password" required>
           </div>
           <button type="submit" class="btn btn-primary w-100">登入</button>
         </form>
       </div>
     </div>
   </div>
</div>
<?php include('footer.php'); ?>