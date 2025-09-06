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
    <script src="./js/mobileMenu.js" defer></script>
    <script src="https://google.com/recaptcha/api.js?render=6LfkrBQqAAAAAN46zzBUTe4hIqkunJ02yTTOtNE8"></script>
    <title>Dental services in Tijuana Mexico</title>
</head>
<body>
    <div class="layout">
        <?php require_once "../src/views/templates/languageBar.php"; ?>
        <?php require_once "../src/views/templates/social.php" ?>
        <?php require_once "../src/views/templates/nav.php"; ?>
        <?php require_once "../src/views/templates/mobileNav.php"; ?>
        <section class="Page">
            <section class="PageSectionWrapper">
                <div class="PageSectionContainer">
                    <!-- {/* Title */} -->
                    <div class="PageTitleContainer">
                        <h1 class="PageTitleHeading">
                            About us
                        </h1>
                    </div>
                    <div class="Sheet">
                        <div class="smallBanner">
                            <img src="./images/norma.jpeg" class="headerPicture">
                            <span class="leyend">Dr. Norma Alicia Pérez founder of Dental House</span>
                        </div>
                        <div class="TwoColumnsContainer">
                            <!-- {/* Text */} -->
                            <div class="ColumnText">
                                <p>
                                    Dental House is the result of the vision and hard work of two passionate dentists, Norma Alicia Pérez and Miguel Alfredo Topete. The seed of this clinic was planted in 1987 when both graduates of the Autonomous University of Baja California decided to combine their knowledge and skills to provide quality dental care to the Tijuana community. Over the years, their commitment to excellence and patient care has been the cornerstone of Dental House, earning the trust and respect of those seeking top-tier dental services. Their legacy endures in every smile they help create and in every patient who walks through their doors in search of oral health and well-being.
                                </p>
                                <p>
                                    When Norma Alicia Pérez and Miguel Alfredo Topete founded Dental House in 1987, they chose to establish themselves in an area that was just beginning to urbanize at that time. This strategic decision allowed them to become pioneers in a growing area where the need for dental health services was increasing. Additionally, the recent opening of the Otay border crossing facilitated access for patients from all over the world, making Dental House a convenient and accessible destination for those seeking quality dental care while crossing the border. This unique context contributed to the clinic's rapid growth and success, establishing it as a reliable reference in dental care in the region.
                                </p>
                                <div class="CellphonePicture">
                                    <br/>
                                    <img src="./images/archive_picture_1.jpeg" width='100%' />
                                    <span class="leyend">First illuminated sign ca. 1987 </span>
                                    <br/>
                                    <br/>
                                </div>
                                <p>
                                    Over the years, Dental House has experienced remarkable growth, expanding its team of dentists and specialists to become a comprehensive dental clinic specializing in various areas of dentistry. What began as a modest practice has transformed into a renowned dental health center, with a multidisciplinary team of experts in orthodontics, periodontics, endodontics, and more. This diversification has allowed Dental House to offer a complete range of dental services, from cleanings and extractions to advanced orthodontic treatments and oral surgery. With a focus on quality, innovation, and personalized care, the clinic continues to grow and adapt to meet the changing needs of its patients, always maintaining the commitment to provide exceptional dental care at every visit.
                                </p>
                            </div>
                            <!-- {/* Image */} -->
                            <div class="ColumnPicture">
                                <div class="ColumnPictureContainer">
                                    <img src="./images/archive_picture_1.jpeg"/>
                                    <span>First illuminated sign ca. 1987 </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <img class="DentistsImage" src="./images/omar_y_claudia.jpeg" alt="dental-implants"/>
                    <div class="PageTitleContainer">
                        <h1 class="PageTitleHeading">
                            Contact
                        </h1>
                    </div>
                    <?php require_once "../src/views/templates/contact.php" ?>
                </div>
            </section>
            <?php require_once "../src/views/templates/footer.php" ?>
        </section>
    </div>
</body>
</html>