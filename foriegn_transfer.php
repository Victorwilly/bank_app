<?php
session_start();
require_once('includes/connection.php');

$actbal = '';

if (isset($_SESSION['user_id'])) {

    $id = $_SESSION['user_id'];

    $sql = "SELECT actbal FROM users WHERE id=$id";
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);
        $actbal = $row['actbal'];

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>

<title>Foreign Transfer</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>

<link rel="stylesheet" href="style.css"/>

<style>

/*
|--------------------------------------------------------------------------
| TOAST MODAL
|--------------------------------------------------------------------------
*/
.toast-modal{
    position:fixed;
    bottom:100px;
    left:50%;
    transform:translateX(-50%);
    z-index:9999;
    display:none;
    animation:fadeIn 0.3s ease;
}

.toast-box{
    background:#111;
    color:#fff;
    padding:15px 25px;
    border-radius:10px;
    font-size:14px;
    min-width:280px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.3);
}

.toast-success{
    border-left:5px solid #28a745;
}

.toast-error{
    border-left:5px solid #dc3545;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateX(-50%) translateY(20px);
    }
    to{
        opacity:1;
        transform:translateX(-50%) translateY(0);
    }
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="appHeader">

    <div class="left">
        <a href="dashboard.php" class="headerButton goBack">
            <i class="fas fa-arrow-left" style="color:aliceblue;"></i>
        </a>
    </div>

    <div class="pageTitle"></div>

    <div class="right"></div>

</div>

<!-- CARD -->
<div class="tf-card card-preview p-4">

    <div class="local-transfer-wrapper">

        <div class="local-transfer-card">

            <div class="local-transfer-header-content">
                <h3 class="foreign-transfer-title">
                    Foreign Transfer
                </h3>
            </div>

            <div class="foreign-transfer-body">

                <div class="foreign-transfer-form-container">

                    <!-- FORM -->
                    <form
                    name="transferForm"
                    class="foreign-transfer-form"
                    action="includes/transfer.php"
                    method="POST">

                        <!-- NAME -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary Name:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="name"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary Name"/>

                                <input
                                type="hidden"
                                name="actbal"
                                value="<?=$actbal?>"/>

                            </div>

                        </div>

                        <!-- IBAN -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary IBAN:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="iban"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary IBAN"/>

                            </div>

                        </div>

                        <!-- BANK -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary Bank Name:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="bank"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary Bank Name"/>

                            </div>

                        </div>

                        <!-- ACCOUNT -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary Account Number:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="actnum"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary Account Number"/>

                            </div>

                        </div>

                        <!-- BIC -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary BIC (or SWIFT) Code:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="bic"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary BIC (or SWIFT) Code"/>

                            </div>

                        </div>

                        <!-- ADDRESS -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Beneficiary Bank Address:
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="text"
                                required
                                name="address"
                                class="foreign-transfer-input"
                                placeholder="Beneficiary Bank Address"/>

                            </div>

                        </div>

                        <!-- AMOUNT -->
                        <div class="foreign-transfer-group">

                            <label class="foreign-transfer-label">
                                Enter your amount
                            </label>

                            <div class="foreign-transfer-input-container">

                                <input
                                type="number"
                                required
                                name="amt"
                                class="foreign-transfer-input"
                                placeholder="12500 USD"/>

                            </div>

                        </div>

                        <!-- BUTTON -->
                        <button
                        type="submit"
                        name="continue"
                        class="foreign-transfer-submit">

                            SEND

                        </button>

                    </form>

                    <!-- TOAST MODAL -->
                    <div id="toastModal" class="toast-modal">

                        <div class="toast-box">

                            <span id="toastMessage"></span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- BOTTOM NAV -->
<div id="bottom-navBar"></div>

<script>

/*
|--------------------------------------------------------------------------
| LOAD NAVBAR
|--------------------------------------------------------------------------
*/
fetch("bottomNav.php")
.then((response) => response.text())
.then((data) => {
    document.getElementById("bottom-navBar").innerHTML = data;
});

/*
|--------------------------------------------------------------------------
| SHOW TOAST
|--------------------------------------------------------------------------
*/
function showToast(message, type = "success") {

    const modal = document.getElementById("toastModal");
    const msg = document.getElementById("toastMessage");
    const box = document.querySelector(".toast-box");

    msg.innerText = message;

    box.classList.remove("toast-success");
    box.classList.remove("toast-error");

    if(type === "success"){
        box.classList.add("toast-success");
    }else{
        box.classList.add("toast-error");
    }

    modal.style.display = "block";

    setTimeout(() => {
        modal.style.display = "none";
    }, 5000);
}

</script>

<!-- PHP TOAST TRIGGERS -->
<?php if(isset($_GET['success'])): ?>

<script>
showToast(
    "<?= urldecode($_GET['success']) ?>",
    "success"
);
</script>

<?php endif; ?>

<?php if(isset($_GET['error'])): ?>

<script>
showToast(
    "<?= urldecode($_GET['error']) ?>",
    "error"
);
</script>

<?php endif; ?>

</body>
</html>