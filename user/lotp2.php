<?php require_once('../includes/header2.php');
    $_SESSION['actbal'] = $actbal;
?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Local Transfer</h3>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="white_card_body">
                                <h5 class="text-center">Transaction Confirmation</h5>
                                <div class="exchange_widget">
                                    <!-- <form id="forms" name="myform" class="currency_validate" action="../includes/fotp" method="POST"> -->
                                        <div class="form-group">
                                            <label class="form-label">Enter Token Provided:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required id="otp1" class="form-control"
                                                    placeholder="Enter Token Provided">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <center>
                                            <p>please if you did not get or receive token in your mail within 60seconds, contact support <a href="mailto:support@acmestrust.com">mailto:support@acmestrust.com</a> </p>
                                            </center>
                                        </div>
                                        <br>
                                        <div id="myprogress" style="margin-top: 5%;">
                                            <div id="mybar">0%</div>
                                        </div> <br>
                                        <div id="message"></div><br>
                                        <button type="submit" onclick="send()" id="continue" class="btn_1 w-100">CONTINUE</button>
                                    <!-- </form> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2"></div>
                </div>
            </div>
        </div>

        
    </section>


    

    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>

    <script src="js/jquery1-3.4.1.min.js"></script>

    <script src="js/popper1.min.js"></script>

    <script src="js/bootstrap1.min.js"></script>

    <script src="js/metisMenu.js"></script>

    <script src="vendors/count_up/jquery.waypoints.min.js"></script>

    <script src="vendors/chartlist/Chart.min.js"></script>

    <script src="vendors/count_up/jquery.counterup.min.js"></script>

    <script src="vendors/niceselect/js/jquery.nice-select.min.js"></script>

    <script src="vendors/owl_carousel/js/owl.carousel.min.js"></script>

    <script src="vendors/datatable/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatable/js/dataTables.responsive.min.js"></script>
    <script src="vendors/datatable/js/dataTables.buttons.min.js"></script>
    <script src="vendors/datatable/js/buttons.flash.min.js"></script>
    <script src="vendors/datatable/js/jszip.min.js"></script>
    <script src="vendors/datatable/js/pdfmake.min.js"></script>
    <script src="vendors/datatable/js/vfs_fonts.js"></script>
    <script src="vendors/datatable/js/buttons.html5.min.js"></script>
    <script src="vendors/datatable/js/buttons.print.min.js"></script>

    <script src="vendors/datepicker/datepicker.js"></script>
    <script src="vendors/datepicker/datepicker.en.js"></script>
    <script src="vendors/datepicker/datepicker.custom.js"></script>
    <script src="js/chart.min.js"></script>
    <script src="vendors/chartjs/roundedBar.min.js"></script>

    <script src="vendors/progressbar/jquery.barfiller.js"></script>

    <script src="vendors/tagsinput/tagsinput.js"></script>

    <script src="js/custom.js"></script>
</body>
<script>
    var progress = document.getElementById("myprogress");
    progress.style.display = "none";
    function send () {
        var otp1 = document.getElementById("otp1").value;
        var btn = document.getElementById("continue");
        var msg = document.getElementById("message");

        msg.textContent = ''

        btn.disabled = true
        btn.textContent = 'PROCESSING...'

        if(otp1 == '' || otp1 == null){
            msg.textContent = 'OTP is required'
            msg.style.color = "red"
            btn.disabled = false
            btn.textContent = 'CONTINUE'
        }else{
            
            var formData = new FormData();
            formData.append('otp1', otp1);
            formData.append('type', '2');


            var bar = document.getElementById("mybar");
            var width = 0;

            let id = 0

            setTimeout(() => {
                progress.style.display = "block";
                id = setInterval(movement, 100);
            }, 2000);

            function movement(){
                if(width >= 98){
                    clearInterval(id);

                    $.ajax({
                            url: '../includes/fotp',
                            data: formData,
                            cache: false,
                            contentType: false,
                            processData: false,
                            type: 'POST',
                            success: function(response) {
                                if(response === '1'){
                                    window.location.href = 'success2'
                                    return false;
                                }else{
                                    msg.textContent = 'unauthorized Token'
                                    msg.style.color = "red"
                                    btn.disabled = false
                                    btn.textContent = 'CONTINUE'
                                    progress.style.display = "none";
                                }
                            }
                        });
                    
                }
                else{
                    width++;
                    bar.style.width = width + "%";
                    bar.innerHTML = width + "%";
                }

            }
        }

        
    }
</script>

</html>