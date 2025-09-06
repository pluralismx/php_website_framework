<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./css/navbar.css" />
    <link rel="stylesheet" type="text/css" href="./css/about.css" />
    <link rel="stylesheet" type="text/css" href="./css/pluralis.css" />
    <link rel="stylesheet" type="text/css" href="./css/contact.css" />
    <link rel="stylesheet" type="text/css" href="./css/footer.css" />
    <link rel="stylesheet" type="text/css" href="./css/mobileMenu.css" />
    <link rel="stylesheet" type="text/css" href="./css/contactUs.css" />
    <script src="https://google.com/recaptcha/api.js?render=6LfkrBQqAAAAAN46zzBUTe4hIqkunJ02yTTOtNE8"></script>
    <script src="./js/mobileMenu.js" defer></script>
    <title>Dental services in Tijuana Mexico</title>
</head>
<body>
    <div class="layout">
        <?php require_once "../src/views/templates/languageBar.php"; ?>
        <?php require_once "../src/views/templates/social.php" ?>
        <?php require_once "../src/views/templates/nav.php"; ?>
        <?php require_once "../src/views/templates/mobileNav.php"; ?>
        <section class="Page">
            <div class="PageSectionContainer">
                <!-- {/* Title */} -->
                <div class="PageTitleContainer">
                    <h1 class="PageTitleHeading">
                        Contact
                    </h1>
                </div>
            </div>

            <div class='PageSectionContainer'>
                <div class="Article">
                    <div class="PictureContainer">
                        <img src="./images/dentist.png"/>
                    </div>
                    <div class="TextContainer">
                        <h2>Do you need a quote or to make an appointment?</h2>
                        <div class="PictureContainerMobile">
                            <img src="./images/dentist.png"/>
                        </div>
                        <p>
                        If you need a quote for a particular service, we invite you to send us a message using the form below. Similarly, if you need to make an appointment, do not hesitate to contact us by phone or through the form below.
                        </p>
                    </div>
                </div>
            </div>

            <div class='PageSectionContainer'>
                <?php include_once "../src/views/templates/contact.php"; ?>
            </div>
            <?php include_once "../src/views/templates/footer.php"; ?>
        </section>
    </div>
</body>
</html>