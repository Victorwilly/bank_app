<?php 
    require_once('../includes/header2.php'); 
?>

<div class="main_content_iner overly_inner ">
    <div class="container-fluid p-0 ">
        <div class="row">
            <div class="col-12">
                <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                    <div class="page_title_left d-flex align-items-center">
                        <h3 class="mb-0">Transaction History</h3>
                    </div>
                </div>
            </div>
        </div>
        <br><br>
        <div class="row">
            <!-- Local Transfer History -->
            <div class="col-lg-6">
                <h4>Local Transfer History</h4>
                <div class="white_card card_height_100 mb_30 table-responsive">
                    <div class="white_card_body">
                        <table class="table">
                            <tr>
                                <th>Name</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Timestamp</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            // Prepare the statement for local transfers
                            $stmtLocal = $connect->prepare("SELECT id, name, amt, status, createddate, ttype FROM localtransfers WHERE userid = ? AND deleted = 1 ORDER BY createddate DESC LIMIT 5");
                            if ($stmtLocal) {
                                $stmtLocal->bind_param("i", $id);
                                $stmtLocal->execute();
                                $localRes = $stmtLocal->get_result();
                                if ($localRes->num_rows > 0) {
                                    while ($localRow = $localRes->fetch_assoc()) {
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($localRow['name']) ?></td>
                                            <td><?= htmlspecialchars($localRow['amt']) ?></td>
                                            <td>
                                                <?php if ($localRow['status'] == 0) { ?>
                                                    <span style="color: red;">Failed</span>
                                                <?php } else { ?>
                                                    <span style="color: green;">Successful</span>
                                                <?php } ?>
                                            </td>
                                            <td><?= htmlspecialchars($localRow['createddate']) ?></td>
                                            <td><?= htmlspecialchars($localRow['ttype']) ?></td>
                                            <td>
                                                <a href="receipt.php?tid=<?=$localRow['id'] ?>" class="btn btn-info">Receipt</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="6">No transaction history yet...</td>
                                    </tr>
                                    <?php
                                }
                                $stmtLocal->close();
                            } else {
                                echo "<tr><td colspan='6'>Error fetching transactions.</td></tr>";
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Foreign Transfer History -->
            <div class="col-lg-6">
                <h4>Foreign Transfer History</h4>
                <div class="white_card card_height_100 mb_30 table-responsive">
                    <div class="white_card_body">
                        <table class="table">
                            <tr>
                                <th>Name</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Timestamp</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            // Prepare the statement for foreign transfers
                            $stmtForeign = $connect->prepare("SELECT id, name, amt, status, createddate, ttype FROM transfers WHERE userid = ? AND deleted = 1 ORDER BY createddate DESC LIMIT 5");
                            if ($stmtForeign) {
                                $stmtForeign->bind_param("i", $id);
                                $stmtForeign->execute();
                                $foreignRes = $stmtForeign->get_result();
                                if ($foreignRes->num_rows > 0) {
                                    while ($foreignRow = $foreignRes->fetch_assoc()) {
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($foreignRow['name']) ?></td>
                                            <td><?= htmlspecialchars($foreignRow['amt']) ?></td>
                                            <td>
                                                <?php if ($foreignRow['status'] == 0) { ?>
                                                    <span style="color: red;">Failed</span>
                                                <?php } else { ?>
                                                    <span style="color: green;">Successful</span>
                                                <?php } ?>
                                            </td>
                                            <td><?= htmlspecialchars($foreignRow['createddate']) ?></td>
                                            <td><?= htmlspecialchars($foreignRow['ttype']) ?></td>
                                            <td>
                                                <a href="receipt2.php?tid=<?=$foreignRow['id'] ?>" class="btn btn-info">Receipt</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="6">No transaction history yet...</td>
                                    </tr>
                                    <?php
                                }
                                $stmtForeign->close();
                            } else {
                                echo "<tr><td colspan='6'>Error fetching transactions.</td></tr>";
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</section>

<div id="back-top" style="display: none;">
    <a title="Go to Top" href="#">
        <i class="ti-angle-up"></i>
    </a>
</div>

<!-- JavaScript Files -->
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
<script src="vendors/text_editor/summernote-bs4.js"></script>
<script src="vendors/am_chart/amcharts.js"></script>
<script src="vendors/scroll/perfect-scrollbar.min.js"></script>
<script src="vendors/scroll/scrollable-custom.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
