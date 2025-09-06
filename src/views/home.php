<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./css/navbar.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/home.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/pluralis.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/contact.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/footer.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/testimonials.css?v=1.0.0" />
    <link rel="stylesheet" type="text/css" href="./css/mobileMenu.css?v=1.0.0" />
    <!-- Open graph -->
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://dentalhousetijuana.com/images/norma.jpeg" />
    <meta property="og:description" content="Over the years, Dental House has experienced remarkable growth, expanding its team of dentists and specialists to become a comprehensive dental clinic specializing in various areas of dentistry. "/>
    <meta property="og:title" content="Dental services in Tijuana Mexico" />
    <meta property="og:url" content="https://dentalhousetijuana.com" />
    <!-- Basic Meta data -->
    <meta name="title" content="Dental services in Tijuana Mexico">
    <meta name="description" content="Over the years, Dental House has experienced remarkable growth, expanding its team of dentists and specialists to become a comprehensive dental clinic specializing in various areas of dentistry.">
    <script src="./js/testimonials.js" defer></script>
    <script src="./js/mobileMenu.js" defer></script>
    <script src="https://google.com/recaptcha/api.js?render=6LfkrBQqAAAAAN46zzBUTe4hIqkunJ02yTTOtNE8"></script>
    <link rel="canonical" href="https://dentalhousetijuana.com" />
    <title>Dental services in Tijuana Mexico</title>
</head>
<body>
    <div class="layout">
        <?php require_once "../src/views/templates/languageBar.php"; ?>
        <?php require_once "../src/views/templates/social.php" ?>
        <?php require_once "../src/views/templates/nav.php"; ?>
        <?php require_once "../src/views/templates/mobileNav.php"; ?>
        <section class="Page">
            
            <!-- Banner -->
            <section class="BannerSectionWrapper">
                <video src="https://dentalhousetijuana.com/images/video-banner.mp4" class="BannerVideo" autoPlay="true" muted loop>
                </video>
                <div class="BannerText">
                    <h1 class="SubHeader">Dentist in Tijuana, B.C.</h1>
                    <h1 class="MainHeading">We welcome new patients</h1>
                    <a href="#contact">
                        <button class="btn-accent">Request an appointment today</button>
                    </a>
                </div>
            </section>

            <!-- Quick contact -->
            <section class="QuickContactSectionWrapper">
                <a href="tel:+526646232236">
                    <div class="QuickContactBrick">
                        <span>Call us: +52 664 623 2236</span>
                    </div>
                </a>
                <a href="#map">
                    <div class="QuickContactBrick">
                        <span>Get directions</span>
                    </div>
                </a>
                <a href="#contact">
                    <div class="QuickContactBrick">
                        <span>Request an appointment</span>
                    </div>
                </a>
                <div class="SocialIconContainer">
                    <a href="https://www.facebook.com/DentalHOUSEOtay">
                        <div class="SocialIconChipHome">
                            <img src="https://dentalhousetijuana.com/images/facebook-white.png" />
                        </div>
                    </a>
                    <a href="https://wa.me/526648271147">
                        <div class="SocialIconChipHome">
                            <img src="https://dentalhousetijuana.com/images/whatsapp-white.png" />
                        </div>
                    </a>
                    <a href="https://maps.app.goo.gl/bgQNDTXaMUsLQRMs5">
                        <div class="SocialIconChipHome">
                            <img src="https://dentalhousetijuana.com/images/google-white.png" />
                        </div>
                    </a>
                    <a href="https://www.instagram.com/dentalhousetijuana/">
                        <div class="SocialIconChipHome">
                            <img src="https://dentalhousetijuana.com/images/instagram-white.png" />
                        </div>
                    </a>
                </div>
            </section>

            <!-- Welcome -->
            <section class="WelcomeSectionWrapper">
                <div class="WelcomeSectionHeader">
                    <h1>Your trusted dentist</h1>
                </div>
                <div class="WelcomeSectionBody">
                    <div class="WelcomeSectionText">
                        <!-- {/* <h1>Welcome to Dental House Tijuana</h1> */} -->
                        <p>
                            Here at Dental House Tijuana, we believe that a smile tells a thousand words, 
                            and we are dedicated to giving our patients high-quality dental care. We offer a 
                            full range of dental services, so all of your family’s needs are met under one roof.
                        </p>
                        <p>
                            Our goal is for you to leave our office with a memorable and enjoyable dental experience, 
                            which is why our welcoming and compassionate staff will do everything they can to make you feel right at home.
                        </p>
                        <p>
                            If you are looking to brighten and enhance your smile, please don’t hesitate 
                            to call us today at +52 664 623 2236.
                        </p>
                    </div>
                    <img src="https://dentalhousetijuana.com/images/intro-woman.jpeg" />
                </div>
            </section>
            
            <!-- Offers -->
            <section class="OffersSectionWrapper">
                <div class="OffersSectionHeader">
                    <h1>All services in one place</h1>
                </div>
                <div class="OffersSectionContainerBody">
                    <!-- {/* Card 1 */} -->
                    <a class="OfferCard" href="/services#implants">
                        <div class="OfferCardHeader">
                            <h1>Implants</h1>
                        </div>
                        <div class="OfferCardBody">
                            <img src="https://dentalhousetijuana.com/images/dental-implant-white.png"/>
                        </div>
                        <!-- {/* <div class="OfferCardFooter">
                            <Link to="/services#implants">
                                <button className="btn-accent">details</button>
                            </Link>
                        </div> */} -->
                    </a>

                    <!-- {/* Card 2 */} -->
                    <a class="OfferCard" href="/services#ortho">
                        <div class="OfferCardHeader">
                            <h1>Braces</h1>
                        </div>
                        <div class="OfferCardBody">
                            <img src="https://dentalhousetijuana.com/images/braces-white.png"/>
                        </div>
                        <!-- {/* <div class="OfferCardFooter">
                            <button className="btn-accent">details</button>
                        </div> */} -->
                    </a>

                    <!-- {/* Card 3 */} -->
                    <a class="OfferCard" href="/services#endodontics">
                        <div class="OfferCardHeader">
                            <h1>Root canal</h1>
                        </div>
                        <div class="OfferCardBody">
                            <img src="https://dentalhousetijuana.com/images/root-canal-white.png"/>
                        </div>
                        <!-- {/* <div class="OfferCardFooter">
                            <button class="btn-accent">details</button>
                        </div> */} -->
                    </a>
                </div>
                <div class="OffersSectionContainerBody2">
                    <p>
                        We're all about making your dental experience easy and enjoyable. From routine
                        check-ups to advanced treatments, we've got everything you need right here
                        under one roof. No need to run around to different places - we've got you
                        covered! Our friendly team is here to ensure your visit is stress-free and
                        comfortable. Come on in and let us take care of your smile!"
                    </p>
                </div>
                <div class="OffersSectionContainerFooter">
                    <a href="/services">
                        <button class="btn-accent">See all services</button>
                    </a>
                </div>
            </section>

            <!-- Insurances -->
            <section class="InsurancesSectionContainer">
                <div class="InsurancesSectionHeader">
                    <h1>Accepted Insurances</h1>
                </div>
                <div class="InsurancesSectionContainerBody">
                    <div class="InsurancesSectionContainerBodyText">
                        <p>
                            We're delighted to inform you that we accept a wide range of dental insurances, 
                            ensuring that our valued patients can receive the treatment they need without
                            worrying about financial constraints. Whether you're covered by a major insurance 
                            provider or have a lesser-known plan, we're here to assist you in navigating the 
                            insurance process seamlessly. Our dedicated team will work closely with you to 
                            maximize your benefits and minimize out-of-pocket expenses. At our clinic, quality 
                            dental care meets convenience and affordability, ensuring that your oral health 
                            remains a top priority. Schedule an appointment with us today and experience the 
                            difference of comprehensive dental care with insurance acceptance.
                        </p>
                    </div>
                    <div class="InsurancesSectionContainerBodyCards">
                        <div class="LogoCard">
                            <img src="https://dentalhousetijuana.com/images/aetna.png" />
                        </div>
                        <div class="LogoCard">
                            <img src="https://dentalhousetijuana.com/images/delta-dental.png" />
                        </div>
                        <div class="LogoCard">
                            <img src="https://dentalhousetijuana.com/images/metlife.png" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials -->
            <section class="FeedbackSectionWrapper">
                <div class="Filter"></div>
                <div class="FeedbackSectionHeader">
                    <h1>Testimonials</h1>
                </div>
                
                <div class="cardCarousel">
                    <!-- FOR LOOP with cards -->
                    <!-- <div class="commentCardContainerMobile">
                        <div class="commentBox">
                            <p class="text">I loved it.</p>
                        </div>
                        <div class="signatureContainer">
                            <div class="InitialChip">
                                <span>M.</span>
                            </div>
                            <p>Fucker</p>
                        </div>
                    </div> -->
                </div>

                <div class="DesktopCardCarousel">
                    <button class="CarouselControlButton" id="carouselPrev">
                        <img src="https://dentalhousetijuana.com/images/left-arrow-white.png"/>
                    </button>
                    <div class="DesktopCardContainer">
                        <!-- FOR LOOP with cards -->
                        <div class="commentCardContainer">
                            <div class="commentBox">
                                <p class="text">I loved it. Period.</p>
                            </div>
                            <div class="signatureContainer">
                                <div class="InitialChip">
                                    <span>S</span>
                                </div>
                                <p>Johnson</p>
                            </div>
                        </div>
                    </div>
                    <button class="CarouselControlButton" id="carouselNext">
                        <img src="https://dentalhousetijuana.com/images/right-arrow-white.png"/>
                    </button>
                </div>

            </section>
            
            <!-- Partners -->
            <section class="PartnersSectionWrapper">
                <div class="PartnersSectionHeader">
                    <h1>Partners & Products</h1>
                </div>
                <div class="PartnersSectionBody">
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/carestream.png"/>
                    </div>
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/coltene.png"/>
                    </div>
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/septodont.png"/>
                    </div>
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/dentsply.png"/>
                    </div>
                    <div class="ProductCard">
                        <img width="70px" src="https://dentalhousetijuana.com/images/ultradent.png"/>
                    </div>
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/ormco.png"/>
                    </div>
                    <div class="ProductCard">
                        <img class="PartnersLogo" src="https://dentalhousetijuana.com/images/straumann.png"/>
                    </div>
                    <div class="ProductCard" >
                        <img src="https://dentalhousetijuana.com/images/orthotechnology.png" width="70px" />
                    </div>
                </div>
            </section>

            <!-- Contacts -->
            <section id="contact" class="ContactSectionWrapper">
                <div class="ConctactSectionHeader">
                    <h1>Contact</h1>
                </div>
                <?php require_once "../src/views/templates/contact.php"; ?>
            </section>

            <!-- Footer -->
            <?php require_once "../src/views/templates/footer.php"; ?>
        </section>
    </div>
</body>
</html>