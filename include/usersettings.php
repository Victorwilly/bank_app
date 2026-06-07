<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start();

require_once('connection.php');

$error = array();

/*
|--------------------------------------------------------------------------
| TOAST FUNCTION
|--------------------------------------------------------------------------
*/

function toast($type, $message, $id = ''){

    $type = htmlspecialchars($type, ENT_QUOTES);
    $message = htmlspecialchars($message, ENT_QUOTES);

    echo '
    <!DOCTYPE html>
    <html>
    <head>

        <title>Processing...</title>

        <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    </head>

    <body>

    <script>

        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "2500"
        };

        toastr["'.$type.'"]("'.$message.'");

        setTimeout(function(){

            window.location.href = "../admin/users.php?id='.base64_encode($id).'";

        }, 2500);

    </script>

    </body>
    </html>
    ';

    exit();
}

/*
|--------------------------------------------------------------------------
| CLEAN INPUT
|--------------------------------------------------------------------------
*/

function TrimData($data){

    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);

    return $data;
}

/*
|--------------------------------------------------------------------------
| NEWSLETTER FUNCTION
|--------------------------------------------------------------------------
*/

function newsletter($email, $message){

    $to = $email;

    $subject = "Newsletter Update";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: support@acmestrust.com" . "\r\n";

    return mail($to, $subject, $message, $headers);
}

/*
|--------------------------------------------------------------------------
| ADD BALANCE
|--------------------------------------------------------------------------
*/

if(isset($_POST['editact'])){

    $actbal = TrimData($_POST['actbal']);
    $oldbal = $_POST['oldbal'];
    $id = $_POST['id'];

    if($actbal == ''){

        toast('warning', 'All fields are required', $id);
    }

    $newbal = $oldbal + $actbal;

    $sql = "UPDATE users SET actbal='$newbal' WHERE id='$id'";

    if(mysqli_query($connect, $sql)){

        toast('success', 'Balance added successfully', $id);

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

/*
|--------------------------------------------------------------------------
| REMOVE BALANCE
|--------------------------------------------------------------------------
*/

if(isset($_POST['editact2'])){

    $actbal = TrimData($_POST['actbal']);
    $oldbal = $_POST['oldbal'];
    $id = $_POST['id'];

    if($actbal == ''){

        toast('warning', 'All fields are required', $id);
    }

    if($actbal > $oldbal){

        toast('warning', 'Insufficient balance', $id);
    }

    $newbal = $oldbal - $actbal;

    $sql = "UPDATE users SET actbal='$newbal' WHERE id='$id'";

    if(mysqli_query($connect, $sql)){

        toast('success', 'Balance removed successfully', $id);

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

/*
|--------------------------------------------------------------------------
| UPDATE STATUS
|--------------------------------------------------------------------------
*/

if(isset($_POST['editstat'])){

    $status = TrimData($_POST['status']);
    $id = $_POST['id'];

    if($status == ''){

        toast('warning', 'Status field required', $id);
    }

    $sql = "UPDATE users SET status='$status' WHERE id='$id'";

    if(mysqli_query($connect, $sql)){

        toast('success', 'Status updated successfully', $id);

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

/*
|--------------------------------------------------------------------------
| UPDATE ACCOUNT TYPE
|--------------------------------------------------------------------------
*/

if(isset($_POST['edittype'])){

    $acttype = TrimData($_POST['acttype']);
    $id = $_POST['id'];

    if($acttype == ''){

        toast('warning', 'Account type required', $id);
    }

    $sql = "UPDATE users SET acttype='$acttype' WHERE id='$id'";

    if(mysqli_query($connect, $sql)){

        toast('success', 'Account type updated', $id);

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

/*
|--------------------------------------------------------------------------
| NEWSLETTER
|--------------------------------------------------------------------------
*/

if(isset($_POST['news'])){

    $message = TrimData($_POST['message']);
    $email = $_POST['email'];
    $id = $_POST['id'];

    if(newsletter($email, $message)){

        toast('success', 'Newsletter sent successfully', $id);

    }else{

        toast('error', 'Failed to send newsletter', $id);
    }
}

/*
|--------------------------------------------------------------------------
| FOREIGN TRANSFER
|--------------------------------------------------------------------------
*/

if(isset($_POST['foreign'])){

    $name = TrimData($_POST['name']);
    $bic = TrimData($_POST['bic']);
    $iban = TrimData($_POST['iban']);
    $doc = TrimData($_POST['doc']);
    $amt = TrimData($_POST['amt']);
    $status = TrimData($_POST['status']);
    $ttype = TrimData($_POST['ttype']);
    $bank = TrimData($_POST['bank']);
    $actnum = TrimData($_POST['actnum']);
    $date = TrimData($_POST['date']);

    $id = $_POST['id'];
    $oldbal = $_POST['oldbal'];

    if($ttype == 'Debit'){

        if($amt > $oldbal){

            toast('warning', 'Insufficient balance', $id);

        }else{

            $oldbal -= $amt;
        }

    }else{

        if($status == 1){

            $oldbal += $amt;
        }
    }

    $sql2 = "UPDATE users SET actbal='$oldbal' WHERE id='$id'";

    if(mysqli_query($connect, $sql2)){

        $sql = "INSERT INTO transfers(
            userid,
            bic,
            name,
            iban,
            amt,
            doc,
            bank,
            actnum,
            status,
            createddate,
            ttype
        ) VALUES (
            '$id',
            '$bic',
            '$name',
            '$iban',
            '$amt',
            '$doc',
            '$bank',
            '$actnum',
            '$status',
            '$date',
            '$ttype'
        )";

        if(mysqli_query($connect, $sql)){

            toast('success', 'Transfer processed successfully', $id);

        }else{

            toast('error', mysqli_error($connect), $id);
        }

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

/*
|--------------------------------------------------------------------------
| LOCAL TRANSFER
|--------------------------------------------------------------------------
*/

if(isset($_POST['local'])){

    $name = TrimData($_POST['name']);
    $bic = TrimData($_POST['bic']);
    $iban = TrimData($_POST['iban']);
    $amt = TrimData($_POST['amt']);
    $status = TrimData($_POST['status']);
    $ttype = TrimData($_POST['ttype']);
    $bank = TrimData($_POST['bank']);
    $actnum = TrimData($_POST['actnum']);
    $date = TrimData($_POST['date']);

    $id = $_POST['id'];
    $oldbal = $_POST['oldbal'];

    if($ttype == 'Debit'){

        if($amt > $oldbal){

            toast('warning', 'Insufficient balance', $id);

        }else{

            $oldbal -= $amt;
        }

    }else{

        if($status == 1){

            $oldbal += $amt;
        }
    }

    $sql2 = "UPDATE users SET actbal='$oldbal' WHERE id='$id'";

    if(mysqli_query($connect, $sql2)){

        $sql = "INSERT INTO localtransfers(
            userid,
            bic,
            name,
            iban,
            amt,
            bank,
            actnum,
            status,
            createddate,
            ttype
        ) VALUES (
            '$id',
            '$bic',
            '$name',
            '$iban',
            '$amt',
            '$bank',
            '$actnum',
            '$status',
            '$date',
            '$ttype'
        )";

        if(mysqli_query($connect, $sql)){

            toast('success', 'Local transfer successful', $id);

        }else{

            toast('error', mysqli_error($connect), $id);
        }

    }else{

        toast('error', mysqli_error($connect), $id);
    }
}

ob_end_flush();

?>