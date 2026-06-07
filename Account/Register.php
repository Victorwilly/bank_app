<?php 

?>

<!DOCTYPE html>
<html lang="en">


<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VystraCredit Union Bank - Sign Up</title>
    <meta name="title" Content="VystraCredit Union Bank - Sign Up">
    <meta name="description" content="VystraCredit Union Bank is a complete e-Banking system. We have account-holders from almost all over the world. This is getting popular day by day. Our system is secure and robust. You may feel safe about your deposited funds.">
    <meta name="keywords" content="bank,e-banking,digital banking,digital bank,laon,deposit,fdr,dps">
    <link rel="shortcut icon" href="../assets/images/logoIcon/favicon.png" type="image/x-icon">


    <link rel="apple-touch-icon" href="../assets/images/logoIcon/logo.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="VystraCredit Union Bank - Sign Up">

    <meta itemprop="name" content="VystraCredit Union Bank - Sign Up">
    <meta itemprop="description" content="">
    <meta itemprop="image" content="_/assets/images/seo/61127551e0e3f1628599633.html">

    <meta property="og:type" content="website">
    <meta property="og:title" content="VystraCredit Union Bank">
    <meta property="og:description" content="VystraCredit Union Bank is a complete e-Banking system. We have account-holders from almost all over the world. This is getting popular day by day. Our system is secure and robust. You may feel safe about your deposited funds.">
    <meta property="og:image" content="_/assets/images/seo/61127551e0e3f1628599633.html" />
    <meta property="og:image:type" content="image/jpg" />
    <meta property="og:image:width" content="600" />
    <meta property="og:image:height" content="315" />
    <meta property="og:url" content="Register.html">

    <meta name="twitter:card" content="summary_large_image">

    <!-- bootstrap 5  -->
    <link rel="stylesheet" href="../assets/templates/basic/css/lib/bootstrap.min.css">
    <!-- fontawesome 5  -->
    <link rel="stylesheet" href="../assets/templates/basic/css/all.min.css">
    <!-- lineawesome font -->
    <link rel="stylesheet" href="../assets/templates/basic/css/line-awesome.min.css">

    <link rel="stylesheet" href="../assets/templates/basic/css/custom.css">

    <!-- main css -->
    <link rel="stylesheet" href="../assets/templates/basic/css/main.css">

    <link rel="stylesheet" href="../assets/templates/basic/css/color45114511.css?color=00a6f7&amp;secondColor=14233c">


    <style>
        .capcha div {
            width: 100% !important;
        }
    </style>
    <style>
        .country-code .input-group-prepend .input-group-text {
            background: #fff !important;
        }

        .country-code select {
            border: none;
        }

            .country-code select:focus {
                border: none;
                outline: none;
            }
    </style>

</head>
<body>

    <div class="preloader">
        <div class="dl">
            <div class="dl__container">
                <div class="dl__corner--top"></div>
                <div class="dl__corner--bottom"></div>
            </div>
            <div class="dl__square"></div>
        </div>
    </div>


    <div class="main-wrapper">


        <section class="account-section registration-section bg_img" style="background-image: url('../assets/images/frontend/signup_bg/6110d5890dc201628493193.jpg');">
            <div class="account-section-left">
                <div class="account-section-left-inner">
                    <h4 class="title text-white mb-2">Create an Account with VystraCredit Union Bank</h4>
                    <p class="text-white">Please provide your valid information to register!</p>

                    <p class="mt-xl-5 mt-3 text-white">Have an account? <a href="Login.html" class="text--base">Login here</a></p>
                </div>
            </div>
            <div class="account-section-right">
                <div class="top text-center">
                    <a href="../index.html" class="account-logo">
                        <h4 class="title text-white mb-2">Welcome to <br> VystraCredit Union Bank</h4>
                    </a>
                </div>
                <div class="middle">
                    <form class="account-form" action="../includes/registersub.php" method="post">
                        <div class="row">
                            <div class="text-danger validation-summary-valid" data-valmsg-summary="true"><ul><li style="display:none"></li>
</ul></div>
                            <div class="col-lg-6 form-group">
                                <label for="fname">First Name *</label>
                                <input placeholder="First Name" type="text" class="form--control" value="" required data-val="true" data-val-required="The First Name field is required." id="fname" name="fname">
                                <span class="text-danger field-validation-valid" data-valmsg-for="fname" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="lname">Last Name *</label>
                                <input placeholder="Last Name" type="text" class="form--control" value="" required data-val="true" data-val-required = "The Last Name field is required." id="lname" name="lname">
                                <span class="text-danger field-validation-valid" data-valmsg-for="LastName" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="mname">Middle Name</label>
                                <input placeholder="Other Name" type="text" class="form--control" required data-val="true" data-val-required = "The Last Name field is required." value="" id="mname" name="mname">
                                <span class="text-danger field-validation-valid" data-valmsg-for="OtherName" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="dob">Date of Birth *</label>
                                <input placeholder="Date of Birth" type="date" class="form--control" value="" required data-val="true" data-val-required="The Date of Birth field is required." id="dob" name="dob">
                                <span class="text-danger field-validation-valid" data-valmsg-for="DateofBirth" data-valmsg-replace="true"></span>
                            </div>


                            <div class="col-lg-6 form-group">
                                <label for="account_currency">Account Currency *</label>
                                <select class="form--control" data-val="true" data-val-required="The Account Currency field is required." id="currency" name="account_currency">

                                    <option value="AFN">AFN - Afghan Afghani - ؋</option>
                                    <option class="bold" value="ALL">ALL - Albanian Lek - Lek</option>
                                    <option class="bold" value="DZD">DZD - Algerian Dinar - دج</option>
                                    <option class="bold" value="AOA">AOA - Angolan Kwanza - Kz</option>
                                    <option class="bold" value="ARS">ARS - Argentine Peso - $</option>
                                    <option class="bold" value="AMD">AMD - Armenian Dram - ֏</option>
                                    <option class="bold" value="AWG">AWG - Aruban Florin - ƒ</option>
                                    <option class="bold" value="AUD">AUD - Australian Dollar - $</option>
                                    <option class="bold" value="AZN">AZN - Azerbaijani Manat - m</option>
                                    <option class="bold" value="BSD">BSD - Bahamian Dollar - B$</option>
                                    <option class="bold" value="BHD">BHD - Bahraini Dinar - .د.ب</option>
                                    <option class="bold" value="BDT">BDT - Bangladeshi Taka - ৳</option>
                                    <option class="bold" value="BBD">BBD - Barbadian Dollar - Bds$</option>
                                    <option class="bold" value="BYR">BYR - Belarusian Ruble - Br</option>
                                    <option class="bold" value="BEF">BEF - Belgian Franc - fr</option>
                                    <option class="bold" value="BZD">BZD - Belize Dollar - $</option>
                                    <option class="bold" value="BMD">BMD - Bermudan Dollar - $</option>
                                    <option class="bold" value="BTN">BTN - Bhutanese Ngultrum - Nu.</option>
                                    <option class="bold" value="BTC">BTC - Bitcoin - ฿</option>
                                    <option class="bold" value="BOB">BOB - Bolivian Boliviano - Bs.</option>
                                    <option class="bold" value="BAM">BAM - Bosnia-Herzegovina Convertible Mark - KM</option>
                                    <option class="bold" value="BWP">BWP - Botswanan Pula - P</option>
                                    <option class="bold" value="BRL">BRL - Brazilian Real - R$</option>
                                    <option class="bold" value="GBP">GBP - British Pound Sterling - £</option>
                                    <option class="bold" value="BND">BND - Brunei Dollar - B$</option>
                                    <option class="bold" value="BGN">BGN - Bulgarian Lev - Лв.</option>
                                    <option class="bold" value="BIF">BIF - Burundian Franc - FBu</option>
                                    <option class="bold" value="KHR">KHR - Cambodian Riel - KHR</option>
                                    <option class="bold" value="CAD">CAD - Canadian Dollar - $</option>
                                    <option class="bold" value="CVE">CVE - Cape Verdean Escudo - $</option>
                                    <option class="bold" value="KYD">KYD - Cayman Islands Dollar - $</option>
                                    <option class="bold" value="XOF">XOF - CFA Franc BCEAO - CFA</option>
                                    <option class="bold" value="XAF">XAF - CFA Franc BEAC - FCFA</option>
                                    <option class="bold" value="XPF">XPF - CFP Franc - ₣</option>
                                    <option class="bold" value="CLP">CLP - Chilean Peso - $</option>
                                    <option class="bold" value="CNY">CNY - Chinese Yuan - ¥</option>
                                    <option class="bold" value="COP">COP - Colombian Peso - $</option>
                                    <option class="bold" value="KMF">KMF - Comorian Franc - CF</option>
                                    <option class="bold" value="CDF">CDF - Congolese Franc - FC</option>
                                    <option class="bold" value="CRC">CRC - Costa Rican ColÃ³n - ₡</option>
                                    <option class="bold" value="HRK">HRK - Croatian Kuna - kn</option>
                                    <option class="bold" value="CUC">CUC - Cuban Convertible Peso - $, CUC</option>
                                    <option class="bold" value="CZK">CZK - Czech Republic Koruna - Kč</option>
                                    <option class="bold" value="DKK">DKK - Danish Krone - Kr.</option>
                                    <option class="bold" value="DJF">DJF - Djiboutian Franc - Fdj</option>
                                    <option class="bold" value="DOP">DOP - Dominican Peso - $</option>
                                    <option class="bold" value="XCD">XCD - East Caribbean Dollar - $</option>
                                    <option class="bold" value="EGP">EGP - Egyptian Pound - ج.م</option>
                                    <option class="bold" value="ERN">ERN - Eritrean Nakfa - Nfk</option>
                                    <option class="bold" value="EEK">EEK - Estonian Kroon - kr</option>
                                    <option class="bold" value="ETB">ETB - Ethiopian Birr - Nkf</option>
                                    <option class="bold" value="EUR">EUR - Euro - €</option>
                                    <option class="bold" value="FKP">FKP - Falkland Islands Pound - £</option>
                                    <option class="bold" value="FJD">FJD - Fijian Dollar - FJ$</option>
                                    <option class="bold" value="GMD">GMD - Gambian Dalasi - D</option>
                                    <option class="bold" value="GEL">GEL - Georgian Lari - ლ</option>
                                    <option class="bold" value="DEM">DEM - German Mark - DM</option>
                                    <option class="bold" value="GHS">GHS - Ghanaian Cedi - GH₵</option>
                                    <option class="bold" value="GIP">GIP - Gibraltar Pound - £</option>
                                    <option class="bold" value="GRD">GRD - Greek Drachma - ₯, Δρχ, Δρ</option>
                                    <option class="bold" value="GTQ">GTQ - Guatemalan Quetzal - Q</option>
                                    <option class="bold" value="GNF">GNF - Guinean Franc - FG</option>
                                    <option class="bold" value="GYD">GYD - Guyanaese Dollar - $</option>
                                    <option class="bold" value="HTG">HTG - Haitian Gourde - G</option>
                                    <option class="bold" value="HNL">HNL - Honduran Lempira - L</option>
                                    <option class="bold" value="HKD">HKD - Hong Kong Dollar - $</option>
                                    <option class="bold" value="HUF">HUF - Hungarian Forint - Ft</option>
                                    <option class="bold" value="ISK">ISK - Icelandic KrÃ³na - kr</option>
                                    <option class="bold" value="INR">INR - Indian Rupee - ₹</option>
                                    <option class="bold" value="IDR">IDR - Indonesian Rupiah - Rp</option>
                                    <option class="bold" value="IRR">IRR - Iranian Rial - ﷼</option>
                                    <option class="bold" value="IQD">IQD - Iraqi Dinar - د.ع</option>
                                    <option class="bold" value="ILS">ILS - Israeli New Sheqel - ₪</option>
                                    <option class="bold" value="ITL">ITL - Italian Lira - L,£</option>
                                    <option class="bold" value="JMD">JMD - Jamaican Dollar - J$</option>
                                    <option class="bold" value="JPY">JPY - Japanese Yen - ¥</option>
                                    <option class="bold" value="JOD">JOD - Jordanian Dinar - ا.د</option>
                                    <option class="bold" value="KZT">KZT - Kazakhstani Tenge - лв</option>
                                    <option class="bold" value="KES">KES - Kenyan Shilling - KSh</option>
                                    <option class="bold" value="KWD">KWD - Kuwaiti Dinar - ك.د</option>
                                    <option class="bold" value="KGS">KGS - Kyrgystani Som - лв</option>
                                    <option class="bold" value="LAK">LAK - Laotian Kip - ₭</option>
                                    <option class="bold" value="LVL">LVL - Latvian Lats - Ls</option>
                                    <option class="bold" value="LBP">LBP - Lebanese Pound - £</option>
                                    <option class="bold" value="LSL">LSL - Lesotho Loti - L</option>
                                    <option class="bold" value="LRD">LRD - Liberian Dollar - $</option>
                                    <option class="bold" value="LYD">LYD - Libyan Dinar - د.ل</option>
                                    <option class="bold" value="LTL">LTL - Lithuanian Litas - Lt</option>
                                    <option class="bold" value="MOP">MOP - Macanese Pataca - $</option>
                                    <option class="bold" value="MKD">MKD - Macedonian Denar - ден</option>
                                    <option class="bold" value="MGA">MGA - Malagasy Ariary - Ar</option>
                                    <option class="bold" value="MWK">MWK - Malawian Kwacha - MK</option>
                                    <option class="bold" value="MYR">MYR - Malaysian Ringgit - RM</option>
                                    <option class="bold" value="MVR">MVR - Maldivian Rufiyaa - Rf</option>
                                    <option class="bold" value="MRO">MRO - Mauritanian Ouguiya - MRU</option>
                                    <option class="bold" value="MUR">MUR - Mauritian Rupee - ₨</option>
                                    <option class="bold" value="MXN">MXN - Mexican Peso - $</option>
                                    <option class="bold" value="MDL">MDL - Moldovan Leu - L</option>
                                    <option class="bold" value="MNT">MNT - Mongolian Tugrik - ₮</option>
                                    <option class="bold" value="MAD">MAD - Moroccan Dirham - MAD</option>
                                    <option class="bold" value="MZM">MZM - Mozambican Metical - MT</option>
                                    <option class="bold" value="MMK">MMK - Myanmar Kyat - K</option>
                                    <option class="bold" value="NAD">NAD - Namibian Dollar - $</option>
                                    <option class="bold" value="NPR">NPR - Nepalese Rupee - ₨</option>
                                    <option class="bold" value="ANG">ANG - Netherlands Antillean Guilder - ƒ</option>
                                    <option class="bold" value="TWD">TWD - New Taiwan Dollar - $</option>
                                    <option class="bold" value="NZD">NZD - New Zealand Dollar - $</option>
                                    <option class="bold" value="NIO">NIO - Nicaraguan CÃ³rdoba - C$</option>
                                    <option class="bold" value="NGN">NGN - Nigerian Naira - ₦</option>
                                    <option class="bold" value="KPW">KPW - North Korean Won - ₩</option>
                                    <option class="bold" value="NOK">NOK - Norwegian Krone - kr</option>
                                    <option class="bold" value="OMR">OMR - Omani Rial - .ع.ر</option>
                                    <option class="bold" value="PKR">PKR - Pakistani Rupee - ₨</option>
                                    <option class="bold" value="PAB">PAB - Panamanian Balboa - B/.</option>
                                    <option class="bold" value="PGK">PGK - Papua New Guinean Kina - K</option>
                                    <option class="bold" value="PYG">PYG - Paraguayan Guarani - ₲</option>
                                    <option class="bold" value="PEN">PEN - Peruvian Nuevo Sol - S/.</option>
                                    <option class="bold" value="PHP">PHP - Philippine Peso - ₱</option>
                                    <option class="bold" value="PLN">PLN - Polish Zloty - zł</option>
                                    <option class="bold" value="QAR">QAR - Qatari Rial - ق.ر</option>
                                    <option class="bold" value="RON">RON - Romanian Leu - lei</option>
                                    <option class="bold" value="RUB">RUB - Russian Ruble - ₽</option>
                                    <option class="bold" value="RWF">RWF - Rwandan Franc - FRw</option>
                                    <option class="bold" value="SVC">SVC - Salvadoran ColÃ³n - ₡</option>
                                    <option class="bold" value="WST">WST - Samoan Tala - SAT</option>
                                    <option class="bold" value="SAR">SAR - Saudi Riyal - ﷼</option>
                                    <option class="bold" value="RSD">RSD - Serbian Dinar - din</option>
                                    <option class="bold" value="SCR">SCR - Seychellois Rupee - SRe</option>
                                    <option class="bold" value="SLL">SLL - Sierra Leonean Leone - Le</option>
                                    <option class="bold" value="SGD">SGD - Singapore Dollar - $</option>
                                    <option class="bold" value="SKK">SKK - Slovak Koruna - Sk</option>
                                    <option class="bold" value="SBD">SBD - Solomon Islands Dollar - Si$</option>
                                    <option class="bold" value="SOS">SOS - Somali Shilling - Sh.so.</option>
                                    <option class="bold" value="ZAR">ZAR - South African Rand - R</option>
                                    <option class="bold" value="KRW">KRW - South Korean Won - ₩</option>
                                    <option class="bold" value="XDR">XDR - Special Drawing Rights - SDR</option>
                                    <option class="bold" value="LKR">LKR - Sri Lankan Rupee - Rs</option>
                                    <option class="bold" value="SHP">SHP - St. Helena Pound - £</option>
                                    <option class="bold" value="SDG">SDG - Sudanese Pound - .س.ج</option>
                                    <option class="bold" value="SRD">SRD - Surinamese Dollar - $</option>
                                    <option class="bold" value="SZL">SZL - Swazi Lilangeni - E</option>
                                    <option class="bold" value="SEK">SEK - Swedish Krona - kr</option>
                                    <option class="bold" value="CHF">CHF - Swiss Franc - CHf</option>
                                    <option class="bold" value="SYP">SYP - Syrian Pound - LS</option>
                                    <option class="bold" value="STD">STD - São Tomé and Príncipe Dobra - Db</option>
                                    <option class="bold" value="TJS">TJS - Tajikistani Somoni - SM</option>
                                    <option class="bold" value="TZS">TZS - Tanzanian Shilling - TSh</option>
                                    <option class="bold" value="THB">THB - Thai Baht - ฿</option>
                                    <option class="bold" value="TOP">TOP - Tongan pa'anga - $</option>
                                    <option class="bold" value="TTD">TTD - Trinidad & Tobago Dollar - $</option>
                                    <option class="bold" value="TND">TND - Tunisian Dinar - ت.د</option>
                                    <option class="bold" value="TRY">TRY - Turkish Lira - ₺</option>
                                    <option class="bold" value="TMT">TMT - Turkmenistani Manat - T</option>
                                    <option class="bold" value="UGX">UGX - Ugandan Shilling - USh</option>
                                    <option class="bold" value="UAH">UAH - Ukrainian Hryvnia - ₴</option>
                                    <option class="bold" value="AED">AED - United Arab Emirates Dirham - إ.د</option>
                                    <option class="bold" value="UYU">UYU - Uruguayan Peso - $</option>
                                    <option class="bold" value="USD">USD - US Dollar - $</option>
                                    <option class="bold" value="UZS">UZS - Uzbekistan Som - лв</option>
                                    <option class="bold" value="VUV">VUV - Vanuatu Vatu - VT</option>
                                    <option class="bold" value="VEF">VEF - Venezuelan BolÃ­var - Bs</option>
                                    <option class="bold" value="VND">VND - Vietnamese Dong - ₫</option>
                                    <option class="bold" value="YER">YER - Yemeni Rial - ﷼</option>
                                    <option class="bold" value="ZMK">ZMK - Zambian Kwacha - ZK</option>
                                </select>
                                <span class="text-danger field-validation-valid" data-valmsg-for="AccountCurrency" data-valmsg-replace="true"></span>

                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="email">E-Mail Address *</label>
                                <input type="email" class="form--control checkUser" autocomplete="off" value="" placeholder="Enter email address" required data-val="true" data-val-email="The Email field is not a valid e-mail address." data-val-required="The Email field is required." id="email" name="email">
                                <span class="text-danger field-validation-valid" data-valmsg-for="Email" data-valmsg-replace="true"></span>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="acttype">Account Type *</label>
                                <select class="form--control" data-val="true" data-val-required="The Account Type field is required." id="acttype" name="acttype">
                                    <option value="Savings">Savings Account</option>
                                    <option value="OffShore">OffShore Account</option>
                                    <option value="Checking">Checking Account</option>
                                    <option value="Fixed Deposit">Fixed Deposit Account</option>
                                    <option value="Pension Scheme">Pension Scheme Account</option>
                                </select>
                                <span class="text-danger field-validation-valid" data-valmsg-for="AccountType" data-valmsg-replace="true"></span>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="gender">Gender *</label>
                                <select class="form--control" data-val="true" data-val-required="The Gender field is required." id="gender" name="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <span class="text-danger field-validation-valid" data-valmsg-for="Gender" data-valmsg-replace="true"></span>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="country">Country *</label>
                                <select class="form--control" data-val="true" data-val-required="The Country field is required." id="country" name="country">
                                    <option data-mobile_code="93" value="Afghanistan" data-code="AF">Afghanistan</option>
                                    <option data-mobile_code="358" value="Aland Islands" data-code="AX">Aland Islands</option>
                                    <option data-mobile_code="355" value="Albania" data-code="AL">Albania</option>
                                    <option data-mobile_code="213" value="Algeria" data-code="DZ">Algeria</option>
                                    <option data-mobile_code="1684" value="AmericanSamoa" data-code="AS">AmericanSamoa</option>
                                    <option data-mobile_code="376" value="Andorra" data-code="AD">Andorra</option>
                                    <option data-mobile_code="244" value="Angola" data-code="AO">Angola</option>
                                    <option data-mobile_code="1264" value="Anguilla" data-code="AI">Anguilla</option>
                                    <option data-mobile_code="672" value="Antarctica" data-code="AQ">Antarctica</option>
                                    <option data-mobile_code="1268" value="Antigua and Barbuda" data-code="AG">Antigua and Barbuda</option>
                                    <option data-mobile_code="54" value="Argentina" data-code="AR">Argentina</option>
                                    <option data-mobile_code="374" value="Armenia" data-code="AM">Armenia</option>
                                    <option data-mobile_code="297" value="Aruba" data-code="AW">Aruba</option>
                                    <option data-mobile_code="61" value="Australia" data-code="AU">Australia</option>
                                    <option data-mobile_code="43" value="Austria" data-code="AT">Austria</option>
                                    <option data-mobile_code="994" value="Azerbaijan" data-code="AZ">Azerbaijan</option>
                                    <option data-mobile_code="1242" value="Bahamas" data-code="BS">Bahamas</option>
                                    <option data-mobile_code="973" value="Bahrain" data-code="BH">Bahrain</option>
                                    <option data-mobile_code="880" value="Bangladesh" data-code="BD">Bangladesh</option>
                                    <option data-mobile_code="1246" value="Barbados" data-code="BB">Barbados</option>
                                    <option data-mobile_code="375" value="Belarus" data-code="BY">Belarus</option>
                                    <option data-mobile_code="32" value="Belgium" data-code="BE">Belgium</option>
                                    <option data-mobile_code="501" value="Belize" data-code="BZ">Belize</option>
                                    <option data-mobile_code="229" value="Benin" data-code="BJ">Benin</option>
                                    <option data-mobile_code="1441" value="Bermuda" data-code="BM">Bermuda</option>
                                    <option data-mobile_code="975" value="Bhutan" data-code="BT">Bhutan</option>
                                    <option data-mobile_code="591" value="Plurinational State of Bolivia" data-code="BO">Plurinational State of Bolivia</option>
                                    <option data-mobile_code="387" value="Bosnia and Herzegovina" data-code="BA">Bosnia and Herzegovina</option>
                                    <option data-mobile_code="267" value="Botswana" data-code="BW">Botswana</option>
                                    <option data-mobile_code="55" value="Brazil" data-code="BR">Brazil</option>
                                    <option data-mobile_code="246" value="British Indian Ocean Territory" data-code="IO">British Indian Ocean Territory</option>
                                    <option data-mobile_code="673" value="Brunei Darussalam" data-code="BN">Brunei Darussalam</option>
                                    <option data-mobile_code="359" value="Bulgaria" data-code="BG">Bulgaria</option>
                                    <option data-mobile_code="226" value="Burkina Faso" data-code="BF">Burkina Faso</option>
                                    <option data-mobile_code="257" value="Burundi" data-code="BI">Burundi</option>
                                    <option data-mobile_code="855" value="Cambodia" data-code="KH">Cambodia</option>
                                    <option data-mobile_code="237" value="Cameroon" data-code="CM">Cameroon</option>
                                    <option data-mobile_code="1" value="Canada" data-code="CA">Canada</option>
                                    <option data-mobile_code="238" value="Cape Verde" data-code="CV">Cape Verde</option>
                                    <option data-mobile_code=" 345" value="Cayman Islands" data-code="KY">Cayman Islands</option>
                                    <option data-mobile_code="236" value="Central African Republic" data-code="CF">Central African Republic</option>
                                    <option data-mobile_code="235" value="Chad" data-code="TD">Chad</option>
                                    <option data-mobile_code="56" value="Chile" data-code="CL">Chile</option>
                                    <option data-mobile_code="86" value="China" data-code="CN">China</option>
                                    <option data-mobile_code="61" value="Christmas Island" data-code="CX">Christmas Island</option>
                                    <option data-mobile_code="61" value="Cocos (Keeling) Islands" data-code="CC">Cocos (Keeling) Islands</option>
                                    <option data-mobile_code="57" value="Colombia" data-code="CO">Colombia</option>
                                    <option data-mobile_code="269" value="Comoros" data-code="KM">Comoros</option>
                                    <option data-mobile_code="242" value="Congo" data-code="CG">Congo</option>
                                    <option data-mobile_code="243" value="The Democratic Republic of the Congo" data-code="CD">The Democratic Republic of the Congo</option>
                                    <option data-mobile_code="682" value="Cook Islands" data-code="CK">Cook Islands</option>
                                    <option data-mobile_code="506" value="Costa Rica" data-code="CR">Costa Rica</option>
                                    <option data-mobile_code="225" value="Cote d&amp;#039;Ivoire" data-code="CI">Cote d&#039;Ivoire</option>
                                    <option data-mobile_code="385" value="Croatia" data-code="HR">Croatia</option>
                                    <option data-mobile_code="53" value="Cuba" data-code="CU">Cuba</option>
                                    <option data-mobile_code="357" value="Cyprus" data-code="CY">Cyprus</option>
                                    <option data-mobile_code="420" value="Czech Republic" data-code="CZ">Czech Republic</option>
                                    <option data-mobile_code="45" value="Denmark" data-code="DK">Denmark</option>
                                    <option data-mobile_code="253" value="Djibouti" data-code="DJ">Djibouti</option>
                                    <option data-mobile_code="1767" value="Dominica" data-code="DM">Dominica</option>
                                    <option data-mobile_code="1849" value="Dominican Republic" data-code="DO">Dominican Republic</option>
                                    <option data-mobile_code="593" value="Ecuador" data-code="EC">Ecuador</option>
                                    <option data-mobile_code="20" value="Egypt" data-code="EG">Egypt</option>
                                    <option data-mobile_code="503" value="El Salvador" data-code="SV">El Salvador</option>
                                    <option data-mobile_code="240" value="Equatorial Guinea" data-code="GQ">Equatorial Guinea</option>
                                    <option data-mobile_code="291" value="Eritrea" data-code="ER">Eritrea</option>
                                    <option data-mobile_code="372" value="Estonia" data-code="EE">Estonia</option>
                                    <option data-mobile_code="251" value="Ethiopia" data-code="ET">Ethiopia</option>
                                    <option data-mobile_code="500" value="Falkland Islands (Malvinas)" data-code="FK">Falkland Islands (Malvinas)</option>
                                    <option data-mobile_code="298" value="Faroe Islands" data-code="FO">Faroe Islands</option>
                                    <option data-mobile_code="679" value="Fiji" data-code="FJ">Fiji</option>
                                    <option data-mobile_code="358" value="Finland" data-code="FI">Finland</option>
                                    <option data-mobile_code="33" value="France" data-code="FR">France</option>
                                    <option data-mobile_code="594" value="French Guiana" data-code="GF">French Guiana</option>
                                    <option data-mobile_code="689" value="French Polynesia" data-code="PF">French Polynesia</option>
                                    <option data-mobile_code="241" value="Gabon" data-code="GA">Gabon</option>
                                    <option data-mobile_code="220" value="Gambia" data-code="GM">Gambia</option>
                                    <option data-mobile_code="995" value="Georgia" data-code="GE">Georgia</option>
                                    <option data-mobile_code="49" value="Germany" data-code="DE">Germany</option>
                                    <option data-mobile_code="233" value="Ghana" data-code="GH">Ghana</option>
                                    <option data-mobile_code="350" value="Gibraltar" data-code="GI">Gibraltar</option>
                                    <option data-mobile_code="30" value="Greece" data-code="GR">Greece</option>
                                    <option data-mobile_code="299" value="Greenland" data-code="GL">Greenland</option>
                                    <option data-mobile_code="1473" value="Grenada" data-code="GD">Grenada</option>
                                    <option data-mobile_code="590" value="Guadeloupe" data-code="GP">Guadeloupe</option>
                                    <option data-mobile_code="1671" value="Guam" data-code="GU">Guam</option>
                                    <option data-mobile_code="502" value="Guatemala" data-code="GT">Guatemala</option>
                                    <option data-mobile_code="44" value="Guernsey" data-code="GG">Guernsey</option>
                                    <option data-mobile_code="224" value="Guinea" data-code="GN">Guinea</option>
                                    <option data-mobile_code="245" value="Guinea-Bissau" data-code="GW">Guinea-Bissau</option>
                                    <option data-mobile_code="595" value="Guyana" data-code="GY">Guyana</option>
                                    <option data-mobile_code="509" value="Haiti" data-code="HT">Haiti</option>
                                    <option data-mobile_code="379" value="Holy See (Vatican City State)" data-code="VA">Holy See (Vatican City State)</option>
                                    <option data-mobile_code="504" value="Honduras" data-code="HN">Honduras</option>
                                    <option data-mobile_code="852" value="Hong Kong" data-code="HK">Hong Kong</option>
                                    <option data-mobile_code="36" value="Hungary" data-code="HU">Hungary</option>
                                    <option data-mobile_code="354" value="Iceland" data-code="IS">Iceland</option>
                                    <option data-mobile_code="91" value="India" data-code="IN">India</option>
                                    <option data-mobile_code="62" value="Indonesia" data-code="ID">Indonesia</option>
                                    <option data-mobile_code="98" value="Iran-Islamic Republic of Persian Gulf" data-code="IR">Iran-Islamic Republic of Persian Gulf</option>
                                    <option data-mobile_code="964" value="Iraq" data-code="IQ">Iraq</option>
                                    <option data-mobile_code="353" value="Ireland" data-code="IE">Ireland</option>
                                    <option data-mobile_code="44" value="Isle of Man" data-code="IM">Isle of Man</option>
                                    <option data-mobile_code="972" value="Israel" data-code="IL">Israel</option>
                                    <option data-mobile_code="39" value="Italy" data-code="IT">Italy</option>
                                    <option data-mobile_code="1876" value="Jamaica" data-code="JM">Jamaica</option>
                                    <option data-mobile_code="81" value="Japan" data-code="JP">Japan</option>
                                    <option data-mobile_code="44" value="Jersey" data-code="JE">Jersey</option>
                                    <option data-mobile_code="962" value="Jordan" data-code="JO">Jordan</option>
                                    <option data-mobile_code="77" value="Kazakhstan" data-code="KZ">Kazakhstan</option>
                                    <option data-mobile_code="254" value="Kenya" data-code="KE">Kenya</option>
                                    <option data-mobile_code="686" value="Kiribati" data-code="KI">Kiribati</option>
                                    <option data-mobile_code="850" value="Democratic People&amp;#039;s Republic of Korea" data-code="KP">Democratic People&#039;s Republic of Korea</option>
                                    <option data-mobile_code="82" value="Republic of South Korea" data-code="KR">Republic of South Korea</option>
                                    <option data-mobile_code="965" value="Kuwait" data-code="KW">Kuwait</option>
                                    <option data-mobile_code="996" value="Kyrgyzstan" data-code="KG">Kyrgyzstan</option>
                                    <option data-mobile_code="856" value="Laos" data-code="LA">Laos</option>
                                    <option data-mobile_code="371" value="Latvia" data-code="LV">Latvia</option>
                                    <option data-mobile_code="961" value="Lebanon" data-code="LB">Lebanon</option>
                                    <option data-mobile_code="266" value="Lesotho" data-code="LS">Lesotho</option>
                                    <option data-mobile_code="231" value="Liberia" data-code="LR">Liberia</option>
                                    <option data-mobile_code="218" value="Libyan Arab Jamahiriya" data-code="LY">Libyan Arab Jamahiriya</option>
                                    <option data-mobile_code="423" value="Liechtenstein" data-code="LI">Liechtenstein</option>
                                    <option data-mobile_code="370" value="Lithuania" data-code="LT">Lithuania</option>
                                    <option data-mobile_code="352" value="Luxembourg" data-code="LU">Luxembourg</option>
                                    <option data-mobile_code="853" value="Macao" data-code="MO">Macao</option>
                                    <option data-mobile_code="389" value="Macedonia" data-code="MK">Macedonia</option>
                                    <option data-mobile_code="261" value="Madagascar" data-code="MG">Madagascar</option>
                                    <option data-mobile_code="265" value="Malawi" data-code="MW">Malawi</option>
                                    <option data-mobile_code="60" value="Malaysia" data-code="MY">Malaysia</option>
                                    <option data-mobile_code="960" value="Maldives" data-code="MV">Maldives</option>
                                    <option data-mobile_code="223" value="Mali" data-code="ML">Mali</option>
                                    <option data-mobile_code="356" value="Malta" data-code="MT">Malta</option>
                                    <option data-mobile_code="692" value="Marshall Islands" data-code="MH">Marshall Islands</option>
                                    <option data-mobile_code="596" value="Martinique" data-code="MQ">Martinique</option>
                                    <option data-mobile_code="222" value="Mauritania" data-code="MR">Mauritania</option>
                                    <option data-mobile_code="230" value="Mauritius" data-code="MU">Mauritius</option>
                                    <option data-mobile_code="262" value="Mayotte" data-code="YT">Mayotte</option>
                                    <option data-mobile_code="52" value="Mexico" data-code="MX">Mexico</option>
                                    <option data-mobile_code="691" value="Federated States of Micronesia" data-code="FM">Federated States of Micronesia</option>
                                    <option data-mobile_code="373" value="Moldova" data-code="MD">Moldova</option>
                                    <option data-mobile_code="377" value="Monaco" data-code="MC">Monaco</option>
                                    <option data-mobile_code="976" value="Mongolia" data-code="MN">Mongolia</option>
                                    <option data-mobile_code="382" value="Montenegro" data-code="ME">Montenegro</option>
                                    <option data-mobile_code="1664" value="Montserrat" data-code="MS">Montserrat</option>
                                    <option data-mobile_code="212" value="Morocco" data-code="MA">Morocco</option>
                                    <option data-mobile_code="258" value="Mozambique" data-code="MZ">Mozambique</option>
                                    <option data-mobile_code="95" value="Myanmar" data-code="MM">Myanmar</option>
                                    <option data-mobile_code="264" value="Namibia" data-code="NA">Namibia</option>
                                    <option data-mobile_code="674" value="Nauru" data-code="NR">Nauru</option>
                                    <option data-mobile_code="977" value="Nepal" data-code="NP">Nepal</option>
                                    <option data-mobile_code="31" value="Netherlands" data-code="NL">Netherlands</option>
                                    <option data-mobile_code="599" value="Netherlands Antilles" data-code="AN">Netherlands Antilles</option>
                                    <option data-mobile_code="687" value="New Caledonia" data-code="NC">New Caledonia</option>
                                    <option data-mobile_code="64" value="New Zealand" data-code="NZ">New Zealand</option>
                                    <option data-mobile_code="505" value="Nicaragua" data-code="NI">Nicaragua</option>
                                    <option data-mobile_code="227" value="Niger" data-code="NE">Niger</option>
                                    <option data-mobile_code="234" value="Nigeria" data-code="NG">Nigeria</option>
                                    <option data-mobile_code="683" value="Niue" data-code="NU">Niue</option>
                                    <option data-mobile_code="672" value="Norfolk Island" data-code="NF">Norfolk Island</option>
                                    <option data-mobile_code="1670" value="Northern Mariana Islands" data-code="MP">Northern Mariana Islands</option>
                                    <option data-mobile_code="47" value="Norway" data-code="NO">Norway</option>
                                    <option data-mobile_code="968" value="Oman" data-code="OM">Oman</option>
                                    <option data-mobile_code="92" value="Pakistan" data-code="PK">Pakistan</option>
                                    <option data-mobile_code="680" value="Palau" data-code="PW">Palau</option>
                                    <option data-mobile_code="970" value="Palestinian Territory" data-code="PS">Palestinian Territory</option>
                                    <option data-mobile_code="507" value="Panama" data-code="PA">Panama</option>
                                    <option data-mobile_code="675" value="Papua New Guinea" data-code="PG">Papua New Guinea</option>
                                    <option data-mobile_code="595" value="Paraguay" data-code="PY">Paraguay</option>
                                    <option data-mobile_code="51" value="Peru" data-code="PE">Peru</option>
                                    <option data-mobile_code="63" value="Philippines" data-code="PH">Philippines</option>
                                    <option data-mobile_code="872" value="Pitcairn" data-code="PN">Pitcairn</option>
                                    <option data-mobile_code="48" value="Poland" data-code="PL">Poland</option>
                                    <option data-mobile_code="351" value="Portugal" data-code="PT">Portugal</option>
                                    <option data-mobile_code="1939" value="Puerto Rico" data-code="PR">Puerto Rico</option>
                                    <option data-mobile_code="974" value="Qatar" data-code="QA">Qatar</option>
                                    <option data-mobile_code="40" value="Romania" data-code="RO">Romania</option>
                                    <option data-mobile_code="7" value="Russia" data-code="RU">Russia</option>
                                    <option data-mobile_code="250" value="Rwanda" data-code="RW">Rwanda</option>
                                    <option data-mobile_code="262" value="Reunion" data-code="RE">Reunion</option>
                                    <option data-mobile_code="590" value="Saint Barthelemy" data-code="BL">Saint Barthelemy</option>
                                    <option data-mobile_code="290" value="Saint Helena" data-code="SH">Saint Helena</option>
                                    <option data-mobile_code="1869" value="Saint Kitts and Nevis" data-code="KN">Saint Kitts and Nevis</option>
                                    <option data-mobile_code="1758" value="Saint Lucia" data-code="LC">Saint Lucia</option>
                                    <option data-mobile_code="590" value="Saint Martin" data-code="MF">Saint Martin</option>
                                    <option data-mobile_code="508" value="Saint Pierre and Miquelon" data-code="PM">Saint Pierre and Miquelon</option>
                                    <option data-mobile_code="1784" value="Saint Vincent and the Grenadines" data-code="VC">Saint Vincent and the Grenadines</option>
                                    <option data-mobile_code="685" value="Samoa" data-code="WS">Samoa</option>
                                    <option data-mobile_code="378" value="San Marino" data-code="SM">San Marino</option>
                                    <option data-mobile_code="239" value="Sao Tome and Principe" data-code="ST">Sao Tome and Principe</option>
                                    <option data-mobile_code="966" value="Saudi Arabia" data-code="SA">Saudi Arabia</option>
                                    <option data-mobile_code="221" value="Senegal" data-code="SN">Senegal</option>
                                    <option data-mobile_code="381" value="Serbia" data-code="RS">Serbia</option>
                                    <option data-mobile_code="248" value="Seychelles" data-code="SC">Seychelles</option>
                                    <option data-mobile_code="232" value="Sierra Leone" data-code="SL">Sierra Leone</option>
                                    <option data-mobile_code="65" value="Singapore" data-code="SG">Singapore</option>
                                    <option data-mobile_code="421" value="Slovakia" data-code="SK">Slovakia</option>
                                    <option data-mobile_code="386" value="Slovenia" data-code="SI">Slovenia</option>
                                    <option data-mobile_code="677" value="Solomon Islands" data-code="SB">Solomon Islands</option>
                                    <option data-mobile_code="252" value="Somalia" data-code="SO">Somalia</option>
                                    <option data-mobile_code="27" value="South Africa" data-code="ZA">South Africa</option>
                                    <option data-mobile_code="211" value="South Sudan" data-code="SS">South Sudan</option>
                                    <option data-mobile_code="500" value="South Georgia and the South Sandwich Islands" data-code="GS">South Georgia and the South Sandwich Islands</option>
                                    <option data-mobile_code="34" value="Spain" data-code="ES">Spain</option>
                                    <option data-mobile_code="94" value="Sri Lanka" data-code="LK">Sri Lanka</option>
                                    <option data-mobile_code="249" value="Sudan" data-code="SD">Sudan</option>
                                    <option data-mobile_code="597" value="Suricountry" data-code="SR">Suricountry</option>
                                    <option data-mobile_code="47" value="Svalbard and Jan Mayen" data-code="SJ">Svalbard and Jan Mayen</option>
                                    <option data-mobile_code="268" value="Swaziland" data-code="SZ">Swaziland</option>
                                    <option data-mobile_code="46" value="Sweden" data-code="SE">Sweden</option>
                                    <option data-mobile_code="41" value="Switzerland" data-code="CH">Switzerland</option>
                                    <option data-mobile_code="963" value="Syrian Arab Republic" data-code="SY">Syrian Arab Republic</option>
                                    <option data-mobile_code="886" value="Taiwan" data-code="TW">Taiwan</option>
                                    <option data-mobile_code="992" value="Tajikistan" data-code="TJ">Tajikistan</option>
                                    <option data-mobile_code="255" value="Tanzania" data-code="TZ">Tanzania</option>
                                    <option data-mobile_code="66" value="Thailand" data-code="TH">Thailand</option>
                                    <option data-mobile_code="670" value="Timor-Leste" data-code="TL">Timor-Leste</option>
                                    <option data-mobile_code="228" value="Togo" data-code="TG">Togo</option>
                                    <option data-mobile_code="690" value="Tokelau" data-code="TK">Tokelau</option>
                                    <option data-mobile_code="676" value="Tonga" data-code="TO">Tonga</option>
                                    <option data-mobile_code="1868" value="Trinidad and Tobago" data-code="TT">Trinidad and Tobago</option>
                                    <option data-mobile_code="216" value="Tunisia" data-code="TN">Tunisia</option>
                                    <option data-mobile_code="90" value="Turkey" data-code="TR">Turkey</option>
                                    <option data-mobile_code="993" value="Turkmenistan" data-code="TM">Turkmenistan</option>
                                    <option data-mobile_code="1649" value="Turks and Caicos Islands" data-code="TC">Turks and Caicos Islands</option>
                                    <option data-mobile_code="688" value="Tuvalu" data-code="TV">Tuvalu</option>
                                    <option data-mobile_code="256" value="Uganda" data-code="UG">Uganda</option>
                                    <option data-mobile_code="380" value="Ukraine" data-code="UA">Ukraine</option>
                                    <option data-mobile_code="971" value="United Arab Emirates" data-code="AE">United Arab Emirates</option>
                                    <option data-mobile_code="44" value="United Kingdom" data-code="GB">United Kingdom</option>
                                    <option data-mobile_code="1" value="United States" data-code="US">United States</option>
                                    <option data-mobile_code="598" value="Uruguay" data-code="UY">Uruguay</option>
                                    <option data-mobile_code="998" value="Uzbekistan" data-code="UZ">Uzbekistan</option>
                                    <option data-mobile_code="678" value="Vanuatu" data-code="VU">Vanuatu</option>
                                    <option data-mobile_code="58" value="Venezuela" data-code="VE">Venezuela</option>
                                    <option data-mobile_code="84" value="Vietnam" data-code="VN">Vietnam</option>
                                    <option data-mobile_code="1284" value="British Virgin Islands" data-code="VG">British Virgin Islands</option>
                                    <option data-mobile_code="1340" value="U.S. Virgin Islands" data-code="VI">U.S. Virgin Islands</option>
                                    <option data-mobile_code="681" value="Wallis and Futuna" data-code="WF">Wallis and Futuna</option>
                                    <option data-mobile_code="967" value="Yemen" data-code="YE">Yemen</option>
                                    <option data-mobile_code="260" value="Zambia" data-code="ZM">Zambia</option>
                                    <option data-mobile_code="263" value="Zimbabwe" data-code="ZW">Zimbabwe</option>
                                </select>
                                <span class="text-danger field-validation-valid" data-valmsg-for="country" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="phone">Mobile *</label>
                                <div class="input-group">

                                    <span class="input-group-text bg--base border--base text-white">
                                        <span name="moblie" class="border-0 bg-transparent mobile-code">

                                        </span>
                                        <input type="hidden" data-val="true" data-val-required="The mobile_code field is required."  id="mobile_code" name="mobile_code" value="">
                                        <input type="hidden" data-val="true" data-val-required="The country_code field is required."id="country_code" name="phone" value="">
                                    </span>

                                    <input type="text" value="" class="form--control checkUser" autocomplete="off" placeholder="Your Phone Number" required data-val="true" data-val-phone="The Phone Number field is not a valid phone number." data-val-required="The Phone Number field is required." id="PhoneNumber" name="phone">
                                    <span class="text-danger field-validation-valid" data-valmsg-for="PhoneNumber" data-valmsg-replace="true"></span>
                                </div>
                                <small class="text-danger mobileExist"></small>
                            </div>


                            <div class="col-lg-6 form-group">
                                <label for="occupation">Occupation *</label>
                                <input type="text" class="form--control checkUser" value="" placeholder="Enter Occupation" required id="occ" name="occupation">
                                <span class="text-danger field-validation-valid" data-valmsg-for="Occupation" data-valmsg-replace="true"></span>
                            </div>


                            <div class="col-lg-6 form-group">
                                <label for="city">City *</label>
                                <input type="text" class="form--control checkUser" value="" placeholder="Enter City" required data-val="true" data-val-required="The State field is required." id="city" name="city">
                                <span class="text-danger field-validation-valid" data-valmsg-for="State" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-6 form-group">
                                <label for="zip_code">Zip Code *</label>
                                <input type="text" class="form--control checkUser" value="" placeholder="Enter Zip" required data-val="true" data-val-required="The Zip Code field is required." id="zip_code" name="zip_code">
                                <span class="text-danger field-validation-valid" data-valmsg-for="ZipCode" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-12 form-group">
                                <label for="address">Address *</label>
                                <input type="text" class="form--control checkUser" value="" placeholder="Enter Address" required data-val="true" data-val-required="The Address 1 field is required." id="address" name="address">
                                <span class="text-danger field-validation-valid" data-valmsg-for="Address" data-valmsg-replace="true"></span>
                            </div>
                            <div class="col-lg-6 form-group hover-input-popup">
                                <label for="password">Password *</label>
                                <input type="password" autocomplete="off" class="form--control" placeholder="Enter Password" data-val="true" data-val-length="The Password must be at least 6 characters long." data-val-length-max="100" data-val-length-min="6" data-val-required="The Password field is required." id="password" maxlength="100" name="password">
                                <span class="text-danger field-validation-valid" data-valmsg-for="Password" data-valmsg-replace="true"></span>
                            </div>
                            <div class="col-lg-6 form-group">
                                <label for="confirm">Confirm Password *</label>
                                <input type="password" class="form--control" required autocomplete="new-password" placeholder="Confirm password" data-val="true" data-val-equalto="The password and confirmation password do not match." data-val-equalto-other="*.Password" id="confirm" name="confirm">
                                <span class="text-danger field-validation-valid" data-valmsg-for="ConfirmPassword" data-valmsg-replace="true"></span>
                            </div>

                            <div class="col-lg-12">
                                <button type="submit" name="submit" class="btn btn--base text-white w-100">Sign Up</button>
                            </div>

                        </div>
                    <input name="__RequestVerificationToken" type="hidden" value="CfDJ8B49EQsQf8hInNzHiKqOBBBt0z4Zn1r2Zk68-qgXLsfe3KLndyciU90j_ODglosf1enuyAKmesM65qCMtrCN2Alvt4jKcNzBPByTsy-uCUW0oXuPbKqp_9vVwNSCIF0XG-A4WZKJuJVp498IIEfUhyo" />
                    </form>
                </div>
                <div class="bottom">
                    <div class="row">
                        <div class="col-xl-12">
                            <ul class="d-flex flex-wrap align-items-center account-short-link justify-content-center">
                                <li>
                                    <a href="../terms_and%20conditions.pdf#toolbar=0" target="blank">
                                        Company Policy
                                    </a>
                                    
                                </li>

                               
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>





    <!-- jQuery library -->
    <script src="../assets/templates/basic/js/lib/jquery-3.5.1.min.js"></script>

    <script src="../assets/templates/basic/js/lightcase.js"></script>

    <!-- bootstrap js -->
    <script src="../assets/templates/basic/js/lib/bootstrap.bundle.min.js"></script>
    <script src="../assets/templates/basic/js/lib/slick.min.js"></script>
    <!-- scroll animation -->
    <script src="../assets/templates/basic/js/lib/wow.min.js"></script>

    <script src="../assets/global/js/secure_password.js"></script>
    <!-- main js -->
    <script src="../assets/templates/basic/js/app.js"></script>

    <script>

        "use strict";

        function submitUserForm() {
            var response = grecaptcha.getResponse();
            if (response.length == 0) {
                document.getElementById('g-recaptcha-error').innerHTML = '<span class="text-danger">Captcha field is required.</span>';
                return false;
            }
            return true;
        }
        (function ($) {
            $(`option[data-code=US]`).attr('selected', '');

            $('select[name=country]').change(function () {
                $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
                $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
                $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
            });
            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));

            $('.checkUser').on('focusout', function (e) {
                var url = 'check-mail.html';
                var value = $(this).val();
                var token = 'jEFixaVu0GhCdu8gfyX6J5dyr1olzIlqkBhaill6';
                if ($(this).attr('name') == 'mobile') {
                    var mobile = `${$('.mobile-code').text().substr(1)}${value}`;
                    var data = { mobile: mobile, _token: token }
                }
                if ($(this).attr('name') == 'email') {
                    var data = { email: value, _token: token }
                }
                if ($(this).attr('name') == 'username') {
                    var data = { username: value, _token: token }
                }
                $.post(url, data, function (response) {
                    if (response['data'] && response['type'] == 'email') {
                        $('#existModalCenter').modal('show');
                    } else if (response['data'] != null) {
                        $(`.${response['type']}Exist`).text(`${response['type']} already exist`);
                    } else {
                        $(`.${response['type']}Exist`).text('');
                    }
                });
            });

        })(jQuery);

    </script>


    <link rel="stylesheet" href="../assets/global/css/iziToast.min.css">

    <script src="../assets/global/js/iziToast.min.js"></script>
    <!-- Smartsupp Live Chat script -->
    <script type="text/javascript">
        var _smartsupp = _smartsupp || {};
        _smartsupp.key = '81539baef2717315f98a0ee08dab2a546b5f51fb';
        window.smartsupp || (function (d) {
            var s, c, o = smartsupp = function () { o._.push(arguments) }; o._ = [];
            s = d.getElementsByTagName('script')[0]; c = d.createElement('script');
            c.type = 'text/javascript'; c.charset = 'utf-8'; c.async = true;
            c.src = '../../www.smartsuppchat.com/loaderd41d.js?'; s.parentNode.insertBefore(c, s);
        })(document);
    </script>
    <noscript> Powered by <a href=%e2%80%9chttps_/www.smartsupp.html target=“_blank”>Smartsupp</a></noscript>

    <div style="position:fixed;top:0px;right:8%;z-index:999999;" id="gtranslate_wrapper">
        <!-- GTranslate: https://gtranslate.io/ -->
        <style>
            .switcher {
                font-family: Arial;
                font-size: 12pt;
                text-align: left;
                cursor: pointer;
                overflow: hidden;
                width: 173px;
                line-height: 17px;
            }

                .switcher a {
                    text-decoration: none;
                    display: block;
                    font-size: 12pt;
                    -webkit-box-sizing: content-box;
                    -moz-box-sizing: content-box;
                    box-sizing: content-box;
                }

                    .switcher a img {
                        vertical-align: middle;
                        display: inline;
                        border: 0;
                        padding: 0;
                        margin: 0;
                        opacity: 0.8;
                    }

                    .switcher a:hover img {
                        opacity: 1;
                    }

                .switcher .selected {
                    background: #fff linear-gradient(180deg, #efefef 0%, #fff 70%);
                    position: relative;
                    z-index: 9999;
                }

                    .switcher .selected a {
                        border: 1px solid #ccc;
                        color: #070707;
                        padding: 3px 5px;
                        width: 161px;
                    }

                        .switcher .selected a:after {
                            height: 24px;
                            display: inline-block;
                            position: absolute;
                            right: 10px;
                            width: 15px;
                            background-position: 50%;
                            background-size: 11px;
                            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 285 285'><path d='M282 76.5l-14.2-14.3a9 9 0 0 0-13.1 0L142.5 174.4 30.3 62.2a9 9 0 0 0-13.2 0L3 76.5a9 9 0 0 0 0 13.1l133 133a9 9 0 0 0 13.1 0l133-133a9 9 0 0 0 0-13z' style='fill:%23050505'/></svg>");
                            background-repeat: no-repeat;
                            content: "" !important;
                            transition: all .2s;
                        }

                        .switcher .selected a.open:after {
                            -webkit-transform: rotate(-180deg);
                            transform: rotate(-180deg);
                        }

                        .switcher .selected a:hover {
                            background: #fff;
                        }

                .switcher .option {
                    position: relative;
                    z-index: 9998;
                    border-left: 1px solid #ccc;
                    border-right: 1px solid #ccc;
                    border-bottom: 1px solid #ccc;
                    background-color: #eee;
                    display: none;
                    width: 171px;
                    max-height: 198px;
                    -webkit-box-sizing: content-box;
                    -moz-box-sizing: content-box;
                    box-sizing: content-box;
                    overflow-y: auto;
                    overflow-x: hidden;
                }

                    .switcher .option a {
                        color: #000;
                        padding: 3px 5px;
                    }

                        .switcher .option a:hover {
                            background: #fff;
                        }

                        .switcher .option a.selected {
                            background: #fff;
                        }

            #selected_lang_name {
                float: none;
            }

            .l_name {
                float: none !important;
                margin: 0;
            }

            .switcher .option::-webkit-scrollbar-track {
                -webkit-box-shadow: inset 0 0 3px rgba(0,0,0,0.3);
                border-radius: 5px;
                background-color: #f5f5f5;
            }

            .switcher .option::-webkit-scrollbar {
                width: 5px;
            }

            .switcher .option::-webkit-scrollbar-thumb {
                border-radius: 5px;
                -webkit-box-shadow: inset 0 0 3px rgba(0,0,0,.3);
                background-color: #888;
            }
        </style>
        <div class="switcher notranslate">
            <div class="selected">
                <a href="#" onclick="return false;"><img src="../../unvacationportal.org/wp-content/plugins/gtranslate/flags/24/en-us.html" height="24" width="24" alt="en" /> English</a>
            </div>
            <div class="option">
                <a href="#" onclick="doGTranslate('en|af');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Afrikaans" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/af.png" height="24" width="24" alt="af" /> Afrikaans</a><a href="#" onclick="doGTranslate('en|sq');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Shqip" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sq.png" height="24" width="24" alt="sq" /> Shqip</a><a href="#" onclick="doGTranslate('en|am');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="አማርኛ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/am.png" height="24" width="24" alt="am" /> አማርኛ</a><a href="#" onclick="doGTranslate('en|ar');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="العربية" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ar.png" height="24" width="24" alt="ar" /> العربية</a><a href="#" onclick="doGTranslate('en|hy');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Հայերեն" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/hy.png" height="24" width="24" alt="hy" /> Հայերեն</a><a href="#" onclick="doGTranslate('en|az');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Azərbaycan dili" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/az.png" height="24" width="24" alt="az" /> Azərbaycan dili</a><a href="#" onclick="doGTranslate('en|eu');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Euskara" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/eu.png" height="24" width="24" alt="eu" /> Euskara</a><a href="#" onclick="doGTranslate('en|be');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Беларуская мова" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/be.png" height="24" width="24" alt="be" /> Беларуская мова</a><a href="#" onclick="doGTranslate('en|bn');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="বাংলা" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/bn.png" height="24" width="24" alt="bn" /> বাংলা</a><a href="#" onclick="doGTranslate('en|bs');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Bosanski" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/bs.png" height="24" width="24" alt="bs" /> Bosanski</a><a href="#" onclick="doGTranslate('en|bg');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Български" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/bg.png" height="24" width="24" alt="bg" /> Български</a><a href="#" onclick="doGTranslate('en|ca');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Català" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ca.png" height="24" width="24" alt="ca" /> Català</a><a href="#" onclick="doGTranslate('en|ceb');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Cebuano" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ceb.png" height="24" width="24" alt="ceb" /> Cebuano</a><a href="#" onclick="doGTranslate('en|ny');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Chichewa" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ny.png" height="24" width="24" alt="ny" /> Chichewa</a><a href="#" onclick="doGTranslate('en|zh-CN');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="简体中文" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/zh-CN.png" height="24" width="24" alt="zh-CN" /> 简体中文</a><a href="#" onclick="doGTranslate('en|zh-TW');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="繁體中文" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/zh-TW.png" height="24" width="24" alt="zh-TW" /> 繁體中文</a><a href="#" onclick="doGTranslate('en|co');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Corsu" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/co.png" height="24" width="24" alt="co" /> Corsu</a><a href="#" onclick="doGTranslate('en|hr');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Hrvatski" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/hr.png" height="24" width="24" alt="hr" /> Hrvatski</a><a href="#" onclick="doGTranslate('en|cs');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Čeština‎" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/cs.png" height="24" width="24" alt="cs" /> Čeština‎</a><a href="#" onclick="doGTranslate('en|da');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Dansk" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/da.png" height="24" width="24" alt="da" /> Dansk</a><a href="#" onclick="doGTranslate('en|nl');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Nederlands" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/nl.png" height="24" width="24" alt="nl" /> Nederlands</a><a href="#" onclick="doGTranslate('en|en');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="English" class="nturl selected"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/en-us.png" height="24" width="24" alt="en" /> English</a><a href="#" onclick="doGTranslate('en|eo');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Esperanto" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/eo.png" height="24" width="24" alt="eo" /> Esperanto</a><a href="#" onclick="doGTranslate('en|et');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Eesti" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/et.png" height="24" width="24" alt="et" /> Eesti</a><a href="#" onclick="doGTranslate('en|tl');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Filipino" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/tl.png" height="24" width="24" alt="tl" /> Filipino</a><a href="#" onclick="doGTranslate('en|fi');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Suomi" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/fi.png" height="24" width="24" alt="fi" /> Suomi</a><a href="#" onclick="doGTranslate('en|fr');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Français" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/fr.png" height="24" width="24" alt="fr" /> Français</a><a href="#" onclick="doGTranslate('en|fy');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Frysk" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/fy.png" height="24" width="24" alt="fy" /> Frysk</a><a href="#" onclick="doGTranslate('en|gl');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Galego" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/gl.png" height="24" width="24" alt="gl" /> Galego</a><a href="#" onclick="doGTranslate('en|ka');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ქართული" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ka.png" height="24" width="24" alt="ka" /> ქართული</a><a href="#" onclick="doGTranslate('en|de');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Deutsch" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/de.png" height="24" width="24" alt="de" /> Deutsch</a><a href="#" onclick="doGTranslate('en|el');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Ελληνικά" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/el.png" height="24" width="24" alt="el" /> Ελληνικά</a><a href="#" onclick="doGTranslate('en|gu');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ગુજરાતી" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/gu.png" height="24" width="24" alt="gu" /> ગુજરાતી</a><a href="#" onclick="doGTranslate('en|ht');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Kreyol ayisyen" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ht.png" height="24" width="24" alt="ht" /> Kreyol ayisyen</a><a href="#" onclick="doGTranslate('en|ha');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Harshen Hausa" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ha.png" height="24" width="24" alt="ha" /> Harshen Hausa</a><a href="#" onclick="doGTranslate('en|haw');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Ōlelo Hawaiʻi" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/haw.png" height="24" width="24" alt="haw" /> Ōlelo Hawaiʻi</a><a href="#" onclick="doGTranslate('en|iw');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="עִבְרִית" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/iw.png" height="24" width="24" alt="iw" /> עִבְרִית</a><a href="#" onclick="doGTranslate('en|hi');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="हिन्दी" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/hi.png" height="24" width="24" alt="hi" /> हिन्दी</a><a href="#" onclick="doGTranslate('en|hmn');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Hmong" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/hmn.png" height="24" width="24" alt="hmn" /> Hmong</a><a href="#" onclick="doGTranslate('en|hu');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Magyar" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/hu.png" height="24" width="24" alt="hu" /> Magyar</a><a href="#" onclick="doGTranslate('en|is');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Íslenska" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/is.png" height="24" width="24" alt="is" /> Íslenska</a><a href="#" onclick="doGTranslate('en|ig');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Igbo" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ig.png" height="24" width="24" alt="ig" /> Igbo</a><a href="#" onclick="doGTranslate('en|id');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Bahasa Indonesia" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/id.png" height="24" width="24" alt="id" /> Bahasa Indonesia</a><a href="#" onclick="doGTranslate('en|ga');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Gaelige" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ga.png" height="24" width="24" alt="ga" /> Gaelige</a><a href="#" onclick="doGTranslate('en|it');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Italiano" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/it.png" height="24" width="24" alt="it" /> Italiano</a><a href="#" onclick="doGTranslate('en|ja');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="日本語" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ja.png" height="24" width="24" alt="ja" /> 日本語</a><a href="#" onclick="doGTranslate('en|jw');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Basa Jawa" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/jw.png" height="24" width="24" alt="jw" /> Basa Jawa</a><a href="#" onclick="doGTranslate('en|kn');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ಕನ್ನಡ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/kn.png" height="24" width="24" alt="kn" /> ಕನ್ನಡ</a><a href="#" onclick="doGTranslate('en|kk');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Қазақ тілі" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/kk.png" height="24" width="24" alt="kk" /> Қазақ тілі</a><a href="#" onclick="doGTranslate('en|km');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ភាសាខ្មែរ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/km.png" height="24" width="24" alt="km" /> ភាសាខ្មែរ</a><a href="#" onclick="doGTranslate('en|ko');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="한국어" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ko.png" height="24" width="24" alt="ko" /> 한국어</a><a href="#" onclick="doGTranslate('en|ku');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="كوردی‎" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ku.png" height="24" width="24" alt="ku" /> كوردی‎</a><a href="#" onclick="doGTranslate('en|ky');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Кыргызча" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ky.png" height="24" width="24" alt="ky" /> Кыргызча</a><a href="#" onclick="doGTranslate('en|lo');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ພາສາລາວ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/lo.png" height="24" width="24" alt="lo" /> ພາສາລາວ</a><a href="#" onclick="doGTranslate('en|la');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Latin" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/la.png" height="24" width="24" alt="la" /> Latin</a><a href="#" onclick="doGTranslate('en|lv');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Latviešu valoda" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/lv.png" height="24" width="24" alt="lv" /> Latviešu valoda</a><a href="#" onclick="doGTranslate('en|lt');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Lietuvių kalba" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/lt.png" height="24" width="24" alt="lt" /> Lietuvių kalba</a><a href="#" onclick="doGTranslate('en|lb');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Lëtzebuergesch" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/lb.png" height="24" width="24" alt="lb" /> Lëtzebuergesch</a><a href="#" onclick="doGTranslate('en|mk');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Македонски јазик" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mk.png" height="24" width="24" alt="mk" /> Македонски јазик</a><a href="#" onclick="doGTranslate('en|mg');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Malagasy" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mg.png" height="24" width="24" alt="mg" /> Malagasy</a><a href="#" onclick="doGTranslate('en|ms');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Bahasa Melayu" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ms.png" height="24" width="24" alt="ms" /> Bahasa Melayu</a><a href="#" onclick="doGTranslate('en|ml');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="മലയാളം" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ml.png" height="24" width="24" alt="ml" /> മലയാളം</a><a href="#" onclick="doGTranslate('en|mt');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Maltese" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mt.png" height="24" width="24" alt="mt" /> Maltese</a><a href="#" onclick="doGTranslate('en|mi');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Te Reo Māori" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mi.png" height="24" width="24" alt="mi" /> Te Reo Māori</a><a href="#" onclick="doGTranslate('en|mr');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="मराठी" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mr.png" height="24" width="24" alt="mr" /> मराठी</a><a href="#" onclick="doGTranslate('en|mn');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Монгол" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/mn.png" height="24" width="24" alt="mn" /> Монгол</a><a href="#" onclick="doGTranslate('en|my');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ဗမာစာ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/my.png" height="24" width="24" alt="my" /> ဗမာစာ</a><a href="#" onclick="doGTranslate('en|ne');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="नेपाली" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ne.png" height="24" width="24" alt="ne" /> नेपाली</a><a href="#" onclick="doGTranslate('en|no');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Norsk bokmål" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/no.png" height="24" width="24" alt="no" /> Norsk bokmål</a><a href="#" onclick="doGTranslate('en|ps');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="پښتو" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ps.png" height="24" width="24" alt="ps" /> پښتو</a><a href="#" onclick="doGTranslate('en|fa');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="فارسی" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/fa.png" height="24" width="24" alt="fa" /> فارسی</a><a href="#" onclick="doGTranslate('en|pl');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Polski" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/pl.png" height="24" width="24" alt="pl" /> Polski</a><a href="#" onclick="doGTranslate('en|pt');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Português" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/pt.png" height="24" width="24" alt="pt" /> Português</a><a href="#" onclick="doGTranslate('en|pa');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ਪੰਜਾਬੀ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/pa.png" height="24" width="24" alt="pa" /> ਪੰਜਾਬੀ</a><a href="#" onclick="doGTranslate('en|ro');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Română" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ro.png" height="24" width="24" alt="ro" /> Română</a><a href="#" onclick="doGTranslate('en|ru');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Русский" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ru.png" height="24" width="24" alt="ru" /> Русский</a><a href="#" onclick="doGTranslate('en|sm');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Samoan" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sm.png" height="24" width="24" alt="sm" /> Samoan</a><a href="#" onclick="doGTranslate('en|gd');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Gàidhlig" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/gd.png" height="24" width="24" alt="gd" /> Gàidhlig</a><a href="#" onclick="doGTranslate('en|sr');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Српски језик" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sr.png" height="24" width="24" alt="sr" /> Српски језик</a><a href="#" onclick="doGTranslate('en|st');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Sesotho" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/st.png" height="24" width="24" alt="st" /> Sesotho</a><a href="#" onclick="doGTranslate('en|sn');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Shona" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sn.png" height="24" width="24" alt="sn" /> Shona</a><a href="#" onclick="doGTranslate('en|sd');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="سنڌي" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sd.png" height="24" width="24" alt="sd" /> سنڌي</a><a href="#" onclick="doGTranslate('en|si');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="සිංහල" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/si.png" height="24" width="24" alt="si" /> සිංහල</a><a href="#" onclick="doGTranslate('en|sk');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Slovenčina" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sk.png" height="24" width="24" alt="sk" /> Slovenčina</a><a href="#" onclick="doGTranslate('en|sl');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Slovenščina" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sl.png" height="24" width="24" alt="sl" /> Slovenščina</a><a href="#" onclick="doGTranslate('en|so');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Afsoomaali" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/so.png" height="24" width="24" alt="so" /> Afsoomaali</a><a href="#" onclick="doGTranslate('en|es');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Español" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/es.png" height="24" width="24" alt="es" /> Español</a><a href="#" onclick="doGTranslate('en|su');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Basa Sunda" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/su.png" height="24" width="24" alt="su" /> Basa Sunda</a><a href="#" onclick="doGTranslate('en|sw');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Kiswahili" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sw.png" height="24" width="24" alt="sw" /> Kiswahili</a><a href="#" onclick="doGTranslate('en|sv');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Svenska" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/sv.png" height="24" width="24" alt="sv" /> Svenska</a><a href="#" onclick="doGTranslate('en|tg');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Тоҷикӣ" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/tg.png" height="24" width="24" alt="tg" /> Тоҷикӣ</a><a href="#" onclick="doGTranslate('en|ta');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="தமிழ்" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ta.png" height="24" width="24" alt="ta" /> தமிழ்</a><a href="#" onclick="doGTranslate('en|te');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="తెలుగు" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/te.png" height="24" width="24" alt="te" /> తెలుగు</a><a href="#" onclick="doGTranslate('en|th');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="ไทย" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/th.png" height="24" width="24" alt="th" /> ไทย</a><a href="#" onclick="doGTranslate('en|tr');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Türkçe" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/tr.png" height="24" width="24" alt="tr" /> Türkçe</a><a href="#" onclick="doGTranslate('en|uk');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Українська" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/uk.png" height="24" width="24" alt="uk" /> Українська</a><a href="#" onclick="doGTranslate('en|ur');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="اردو" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/ur.png" height="24" width="24" alt="ur" /> اردو</a><a href="#" onclick="doGTranslate('en|uz');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="O‘zbekcha" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/uz.png" height="24" width="24" alt="uz" /> O‘zbekcha</a><a href="#" onclick="doGTranslate('en|vi');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Tiếng Việt" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/vi.png" height="24" width="24" alt="vi" /> Tiếng Việt</a><a href="#" onclick="doGTranslate('en|cy');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Cymraeg" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/cy.png" height="24" width="24" alt="cy" /> Cymraeg</a><a href="#" onclick="doGTranslate('en|xh');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="isiXhosa" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/xh.png" height="24" width="24" alt="xh" /> isiXhosa</a><a href="#" onclick="doGTranslate('en|yi');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="יידיש" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/yi.png" height="24" width="24" alt="yi" /> יידיש</a><a href="#" onclick="doGTranslate('en|yo');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Yorùbá" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/yo.png" height="24" width="24" alt="yo" /> Yorùbá</a><a href="#" onclick="doGTranslate('en|zu');jQuery('div.switcher div.selected a').html(jQuery(this).html());return false;" title="Zulu" class="nturl"><img data-gt-lazy-src="//unvacationportal.org/wp-content/plugins/gtranslate/flags/24/zu.png" height="24" width="24" alt="zu" /> Zulu</a>
            </div>
        </div>
        <script>
            jQuery('.switcher .selected').click(function () { jQuery('.switcher .option a img').each(function () { if (!jQuery(this)[0].hasAttribute('src')) jQuery(this).attr('src', jQuery(this).attr('data-gt-lazy-src')) }); if (!(jQuery('.switcher .option').is(':visible'))) { jQuery('.switcher .option').stop(true, true).delay(100).slideDown(500); jQuery('.switcher .selected a').toggleClass('open') } });
            jQuery('.switcher .option').bind('mousewheel', function (e) { var options = jQuery('.switcher .option'); if (options.is(':visible')) options.scrollTop(options.scrollTop() - e.originalEvent.wheelDelta / 10); return false; });
            jQuery('body').not('.switcher').click(function (e) { if (jQuery('.switcher .option').is(':visible') && e.target != jQuery('.switcher .option').get(0)) { jQuery('.switcher .option').stop(true, true).delay(100).slideUp(500); jQuery('.switcher .selected a').toggleClass('open') } });
        </script>
        <style>
            #goog-gt-tt {
                display: none !important;
            }

            .goog-te-banner-frame {
                display: none !important;
            }

            .goog-te-menu-value:hover {
                text-decoration: none !important;
            }

            .goog-text-highlight {
                background-color: transparent !important;
                box-shadow: none !important;
            }

            body {
                top: 0 !important;
            }

            #google_translate_element2 {
                display: none !important;
            }
        </style>

        <div id="google_translate_element2"></div>
        <script>
            function googleTranslateElementInit2() { new google.translate.TranslateElement({ pageLanguage: 'en', autoDisplay: false }, 'google_translate_element2'); }
        </script>
        <script src="../../translate.google.com/translate_a/element7876.js?cb=googleTranslateElementInit2"></script>


        <script>
            function GTranslateGetCurrentLang() { var keyValue = document['cookie'].match('(^|;) ?googtrans=([^;]*)(;|$)'); return keyValue ? keyValue[2].split('../index.html')[2] : null; }
            function GTranslateFireEvent(element, event) { try { if (document.createEventObject) { var evt = document.createEventObject(); element.fireEvent('on' + event, evt) } else { var evt = document.createEvent('HTMLEvents'); evt.initEvent(event, true, true); element.dispatchEvent(evt) } } catch (e) { } }
            function doGTranslate(lang_pair) { if (lang_pair.value) lang_pair = lang_pair.value; if (lang_pair == '') return; var lang = lang_pair.split('|')[1]; if (GTranslateGetCurrentLang() == null && lang == lang_pair.split('|')[0]) return; var teCombo; var sel = document.getElementsByTagName('select'); for (var i = 0; i < sel.length; i++)if (sel[i].className.indexOf('goog-te-combo') != -1) { teCombo = sel[i]; break; } if (document.getElementById('google_translate_element2') == null || document.getElementById('google_translate_element2').innerHTML.length == 0 || teCombo.length == 0 || teCombo.innerHTML.length == 0) { setTimeout(function () { doGTranslate(lang_pair) }, 500) } else { teCombo.value = lang; GTranslateFireEvent(teCombo, 'change'); GTranslateFireEvent(teCombo, 'change') } }
            if (GTranslateGetCurrentLang() != null) jQuery(document).ready(function () { var lang_html = jQuery('div.switcher div.option').find('img[alt="' + GTranslateGetCurrentLang() + '"]').parent().html(); if (typeof lang_html != 'undefined') jQuery('div.switcher div.selected a').html(lang_html.replace('data-gt-lazy-', '')); });
        </script>
        <script>jQuery(document).ready(function () { var allowed_languages = ["af", "sq", "am", "ar", "hy", "az", "eu", "be", "bn", "bs", "bg", "ca", "ceb", "ny", "zh-CN", "zh-TW", "co", "hr", "cs", "da", "nl", "en", "eo", "et", "tl", "fi", "fr", "fy", "gl", "ka", "de", "el", "gu", "ht", "ha", "haw", "iw", "hi", "hmn", "hu", "is", "ig", "id", "ga", "it", "ja", "jw", "kn", "kk", "km", "ko", "ku", "ky", "lo", "la", "lv", "lt", "lb", "mk", "mg", "ms", "ml", "mt", "mi", "mr", "mn", "my", "ne", "no", "ps", "fa", "pl", "pt", "pa", "ro", "ru", "sm", "gd", "sr", "st", "sn", "sd", "si", "sk", "sl", "so", "es", "su", "sw", "sv", "tg", "ta", "te", "th", "tr", "uk", "ur", "uz", "vi", "cy", "xh", "yi", "yo", "zu"]; var accept_language = navigator.language.toLowerCase() || navigator.userLanguage.toLowerCase(); switch (accept_language) { case 'zh-cn': var preferred_language = 'zh-CN'; break; case 'zh': var preferred_language = 'zh-CN'; break; case 'zh-tw': var preferred_language = 'zh-TW'; break; case 'zh-hk': var preferred_language = 'zh-TW'; break; case 'he': var preferred_language = 'iw'; break; default: var preferred_language = accept_language.substr(0, 2); break; }if (preferred_language != 'en' && GTranslateGetCurrentLang() == null && document.cookie.match('gt_auto_switch') == null && allowed_languages.indexOf(preferred_language) >= 0) { doGTranslate('en|' + preferred_language); document.cookie = 'gt_auto_switch=1; expires=Thu, 05 Dec 2030 08:08:08 UTC; path=/;'; var lang_html = jQuery('div.switcher div.option').find('img[alt="' + preferred_language + '"]').parent().html(); if (typeof lang_html != 'undefined') jQuery('div.switcher div.selected a').html(lang_html.replace('data-gt-lazy-', '')); } });</script>
    </div>

    <script>
        "use strict";
        function notify(status, message) {
            if (typeof message == 'string') {
                iziToast[status]({
                    message: message,
                    position: "topRight"
                });
            } else {
                $.each(message, function (i, val) {
                    iziToast[status]({
                        message: val,
                        position: "topRight"
                    });
                });
            }

        }
    </script>


</body>


<!-- Mirrored from www.VystraCredit Unionbank.com/Account/Register by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 23 May 2026 23:28:46 GMT -->
</html>
