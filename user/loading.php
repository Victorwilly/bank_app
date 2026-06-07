<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Foreign Transfer</h3>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="white_card_body">
                                <h5 class="text-center">Transaction Verification</h5>
                                <div class="exchange_widget">
                                    <p>Do not close this page until the transfer is completed...</p>
                                    <p style="color: black;color:green;margin-top: 3%;" id="p1"><b><span>&#10003;</span> Verifying Account Number..... Account Number Verified.</b></p>
                                    <p style="color: black;color:green;margin-top: 5%;"  id="p2"><b><span>&#10003;</span> Verifying Non Residential Tax Code..... Non Residential Tax Code Verified.</b></p>
                                </div>
                                <div id="myprogress" style="margin-top: 5%;">
                                    <div id="mybar">0%</div>
                                </div> <br>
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
    <script>
        $(document).ready(function() {
            var progress = document.getElementById("myprogress");
            progress.style.display = "none";

            var bar = document.getElementById("mybar");
            var width = 0;
            var p1 = document.getElementById("p1");
            var p2 = document.getElementById("p2");

            let charge = <?=$charge?>

            p1.style.display = "none";
            p2.style.display = "none";

            setTimeout(() => {
                p1.style.display = 'block'
            }, 3000);

            setTimeout(() => {
                p2.style.display = 'block'
            }, 5000);

            let id = 0

            setTimeout(() => {
                progress.style.display = "block";
                id = setInterval(movement, 100);
            }, 7000);

            function movement(){
                if(width >= 98){
                    clearInterval(id);
                    setTimeout(() => {
                        if(charge == 1){ 
                            window.location.href = "fotp"
                        }else{
                            window.location.href = "error"
                        }
                    }, 900);
                }
                else{
                    width++;
                    bar.style.width = width + "%";
                }   bar.innerHTML = width + "%";
            }

            
        })
</script>
</body>
</html>