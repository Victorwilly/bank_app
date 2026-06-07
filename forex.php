<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="appHeader">
      <div class="left">
        <a href="dashboard.php" class="headerButton goBack">
          <i class="fas fa-arrow-left" style="color: aliceblue"></i>
        </a>
      </div>
      <div class="pageTitle"> </div>
      <div class="right"></div>
    </div>

    <!-- Live Currency Updates -->
    <div class="crypto mt-5">
      <h4>Live Currency Updates</h4>
      <iframe
        src="https://fxpricing.com/fx-widget/ticker-tape-widget.php?id=1,2,3,5,14,20&d_mode=compact-name"
        width="100%"
        height="85"
        style="border: none"
      ></iframe>
    </div>

    <!-- bottom nav bar -->
    <div id="bottom-navBar"></div>

    <script>
      // Load navbar dynamically
      fetch("bottomNav.php")
        .then((response) => response.text())
        .then((data) => {
          document.getElementById("bottom-navBar").innerHTML = data;
        });
    </script>
  </body>
</html>
