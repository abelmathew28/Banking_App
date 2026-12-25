<?php
require_once 'helpers.php';
$data = require_account($connect);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Account to Account Transfer</title>
    <style>
      /* Add some padding on document's body to prevent the content
    to go underneath the header and footer */
      body {
        padding-top: 60px;
        padding-bottom: 40px;
		margin: 0px;
      }
      .container {
        width: 80%;
        margin: 0 auto; /* Center the DIV horizontally */
      }
      .fixed-header ,.fixed-footer {
        width: 100%;
        position: fixed;
        background: #6a8afc;
        padding: 10px 0;
        color: #fff;
		text-align:center;	
      }
  
      .fixed-header {
        top: 0;
      }
      .fixed-footer {
        bottom: 0;
      }
      /* Some more styles to beutify this example */
      nav a {
        color: #fff;
        text-decoration: none;
        padding: 7px 15px;
        display: inline-block;
      }
      .container p {
        line-height: 200px; /* Create scrollbar to test positioning */
      }
	  .right {
			color: #fff;
			text-decoration: none;
			padding: 7px 25px;
			display: inline-block;
			display: inline;
			text-align: right;
			float: right;

		}
		.left {
			font-size:20px;
			color: green;
			text-decoration: none;
			padding: 7px 25px;
			display: inline-block;
			display: inline;
			text-align: left;
			float: left;

		}
    .register{
  padding: 20px;
    width: 600px;
    height:90%;
    margin: 100px 20px 20px 20px ;
    border: 1px solid #000;
  }
  .register h4{
    text-align: center;
  }
.inputdata p , .inputdataselect p{
  text-align: justify;
    display: inline;
    min-width: 400px;
}
.inputdata , .inputdataselect{
  padding: 10px 20px 10px 20px;
}
.registersec{
   height : 100%;
}
.registerdetails{
  text-align:center;
  min-height: 90%;
  margin:20px;
      margin: auto;
    width: 55%;
}
    </style>
          
    <script type="text/javascript">
      // These checks are only for convenience. account_transfer_action.php checks everything again.
      var currentBalance = <?php echo json_encode((float) $data['current_balance']); ?>;

      function validate() {
        var beneficiaryacc = document.getElementById("beneficiaryacc");
        var amount = document.getElementById("amount");
        if (beneficiaryacc.value.trim() == "") {
          alert("Please Enter your beneficiary account number!");
          beneficiaryacc.focus();
          return false;
        }
        if (!(Number(amount.value) > 0)) {
          alert("Please provide a valid Transfer Amount!");
          amount.focus();
          return false;
        }
        if (Number(amount.value) > currentBalance) {
          alert("You can transfer up to: $" + currentBalance.toFixed(2));
          amount.focus();
          return false;
        }
        return true;
      }

      // Show what will be left after the transfer.
      function showBalance() {
        var left = currentBalance - Number(document.getElementById("amount").value);
        document.getElementById("balance").value = left >= 0 && left <= currentBalance ? left.toFixed(2) : "";
      }
    </script>
  </head>
  <body>
    <div class="fixed-header">
      <div class="container">
        <nav>
			<div class="left">Welcome  <?php echo e($_SESSION['userlogin']); ?></div>
          <a href="home.php">Home</a>
          <a href="account_to_account.php">Quick Banking</a>
          <a href="#">Bank Details</a>
          <a href="#">Profile</a>
		  <a href="#">Account Details	</a>
		  <div class="right">
       <a href="logout.php">Sign Out</a>
    </div>
          
        </nav>
      </div>
    </div>
    <div class="registersec">
      <div class="registerdetails">
             <div class="register">
  <h4>Account to Account Transfer </h4>
 <form action="account_transfer_action.php"  name = "myForm" onsubmit = "return(validate());" method="post">
      <?php echo csrf_field(); ?>
      <div class="inputdata">
        <p>Account Number: <?php echo e($data['account_number']); ?></p>
      </div>
      <div class="inputdata">
        <p>Account Type: <?php echo e($data['account_type']); ?></p>
      </div>
      <div class="inputdata">
        <p>Current Balance: $<?php echo e($data['current_balance']); ?></p>
      </div>
      <div class="inputdata">
        <p>Beneficiary Account Number:</p> <input type="text" name="beneficiaryacc" id="beneficiaryacc" />
      </div>
      <div class="inputdata">
        <p>Amount:</p> <input type="text" name="amount" id="amount" oninput="showBalance()" />
      </div>
      <div class="inputdata">
        <p>Balance after transfer:</p> <input type="text" id="balance" readonly />
      </div>
      <div class="inputdata">
        <p><input type="submit" value="Transfer" /> &nbsp;&nbsp; <button type="reset" value="Reset">Reset</button></p>
      </div>
  </form>
 
</div>
</div>
</div>
 
    <div class="fixed-footer">
      <div class="container">Copyright &copy; 2019 &nbsp;Secure Bank
</div>
    </div>
  </body>
</html>
