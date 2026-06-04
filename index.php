<?php
$page = 'home';
$metaTitle = 'Investor Loans for Real Estate | Investment Property Loans Raleigh';
$metaDescription = 'SkyCap Lending provides flexible investor loans for real estate, including investment property loans Raleigh investors trust. Work with an investor friendly mortgage lender today.';
$canonicalUrl = 'https://skycaplending.com/index.php';
include 'includes/header.php';
?>
<main>
    <style>
    .format-hero {
        min-height: 49vw;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: #f4f4f4;
        border-bottom: 1px solid #e3e3e3;
        padding: 150px 20px 80px;
        overflow: hidden;
    }

    .format-hero .theme-h1 {
        position: static;
        background: linear-gradient(90deg, #123524 0%, #1D6746 50%, #49A078 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        font-size: clamp(38px, 5vw, 110px);
        text-align: center;
        line-height: 1;
        width: 65%;
        margin: 25px auto;
    }

    .theme-h1 .word {
        display: inline-block;
        overflow: hidden;
    }

    .theme-h1 .word-inner {
        background: linear-gradient(90deg, #123524 0%, #1D6746 50%, #49A078 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        display: inline-block;
    }

    /* ── Banner image + cards wrapper ── */
    .banner-visual-block {
        position: relative;
        width: 100%;
        max-width: 70%;
        margin: 50px auto 0;
    }

    .banner-visual-block .main-banner-img {
        width: 100%;
        border-radius: 20px;
        display: block;
        object-fit: cover;
    }

    /* ── Feature cards row ── */
    .banner-feature-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: -70px;
        /* overlap onto image bottom */
        position: relative;
        z-index: 2;
        padding: 0 10px;
    }

    .banner-feature-card {
        background: #1D6746;
        border-radius: 14px;
        padding: 22px 20px 26px;
        color: #fff;
        text-align: left;
    }

    .banner-feature-card .card-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .banner-feature-card .card-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
    }

    .banner-feature-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #fff;
        font-family: 'Outfit', Arial, sans-serif;
    }

    .banner-feature-card p {
        font-size: 13.5px;
        line-height: 1.55;
        margin: 0;
        color: rgba(255, 255, 255, 0.88);
        font-family: 'Outfit', Arial, sans-serif;
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .banner-feature-cards {
            grid-template-columns: 1fr;
            margin-top: 20px;
        }
    }
    </style>

    <section class="banner-home">
        <div class="format-hero">
            <div class="container-fluid">
                <p class="banner-first-p">
                    <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                    Flexible real estate investment financing for borrowers who move quickly
                </p>
                <h1 class="theme-h1">Real Estate Investment Financing Built for Investors</h1>
                <div class="banner-p">
                    <p>Whether someone is buying a rental property, refinancing an existing investment, or funding a renovation project, the lending process should support the investor's goals instead of slowing everything down. SkyCap Lending helps borrowers secure practical real estate investment loans with clear communication and flexible options.</p>
                </div>
                <div class="banner-actions">
                    <a href="contact.php" class="banner-btn banner-btn-primary">Get Qualified</a>
                    <a href="loan-programs.php" class="banner-btn banner-btn-secondary">View Programs</a>
                </div>

                <!-- ── Visual block: image + overlapping cards ── -->
                <div class="banner-visual-block">
                    <img src="images/banner-images.png" class="main-banner-img" alt="Family in front of their new home">

                    <div class="banner-feature-cards">
                        <!-- Card 1 -->
                        <div class="banner-feature-card">
                            <div class="card-title-row">
                                <img src="images/icon/1.png" class="card-icon" alt="">
                                <h3>Investor-Focused Loans</h3>
                            </div>
                            <p>Financing options designed around investment properties, rental income, equity, and real project timelines.</p>
                        </div>

                        <!-- Card 2 -->
                        <div class="banner-feature-card">
                            <div class="card-title-row">
                                <img src="images/icon/2.png" class="card-icon" alt="">
                                <h3>Faster Decisions</h3>
                            </div>
                            <p>Move with more confidence when a strong rental, flip, or refinance opportunity cannot wait.</p>
                        </div>

                        <!-- Card 3 -->
                        <div class="banner-feature-card">
                            <div class="card-title-row">
                                <img src="images/icon/3.png" class="card-icon" alt="">
                                <h3>Practical Guidance</h3>
                            </div>
                            <p>Work with a team that understands investors, self-employed borrowers, and non-traditional income.</p>
                        </div>
                    </div>
                </div>
                <!-- /banner-visual-block -->

            </div>
        </div>
    </section>

    <section class="mortgage-solutions-sec">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-6 p-0">
                    <p class="small-title">
                        <span><img src="images/bannericon.png" alt=""></span>
                        Investor Financing For Every Property Strategy
                    </p>

                    <h2 class="mortgage-title">
                        Lending Solutions <br>
                        Designed Around Your <br>
                        Investment Goals
                    </h2>

                    <a href="loan-programs.php" class="know-more">Know More <i class="fa-solid fa-arrow-right"></i></a>

                    <div class="mortgage-img">
                        <img src="images/builderimg.png" class="img-fluid" alt="Mortgage Solutions">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mortgage-content">
                        <p>
                            Whether you’re buying your first home, refinancing an existing mortgage, or exploring better
                            financing opportunities, we provide flexible mortgage solutions tailored to your financial
                            situation.
                            Our team works closely with you to simplify the process, explain your options clearly, and
                            help you
                            move forward with confidence.
                        </p>

                        <p>
                            From first-time buyers to experienced homeowners and real estate investors, our mortgage
                            programs
                            are built to support a wide range of needs with competitive solutions and personalized
                            guidance.
                        </p>

                        <div class="solution-line"></div>

                        <div class="row solution-cards">
                            <div class="col-md-6">
                                <div class="solution-card">
                                    <div class="solution-icon"><img src="images/icon/dollar-icon.png" alt="img"></div>
                                    <h4>DSCR Loans</h4>
                                    <p>Qualify on rental income, not personal returns. Built for real estate investors
                                        nationwide.</p>
                                    <a href="loan-programs.php">Explore DSCR Options <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="solution-card">
                                    <div class="solution-icon"><img src="images/icon/dollar-house.png" alt="img"></div>
                                    <h4>Short-Term Rental Loans</h4>
                                    <p>High-value financing for luxury homes across the country — including $3M+ loans.
                                    </p>
                                    <a href="short-term-rental-airbnb-investment-loans.php">Finance a Rental <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="solution-card">
                                    <div class="solution-icon"><img src="images/icon/dollar-page.png" alt="img"></div>
                                    <h4>Cash-Out Refinance</h4>
                                    <p>Qualify using 12–24 months of bank deposits instead of tax returns. No W-2s
                                        required.</p>
                                    <a href="cash-out-refinance-real-estate-investment-property.php">Unlock Equity <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="solution-card">
                                    <div class="solution-icon"><img src="images/icon/home-dollar.png" alt="img"></div>
                                    <h4>No Income Verification</h4>
                                    <p>Flexible programs for business owners with complex or non-traditional income
                                        structures.</p>
                                    <a href="no-income-verification-mortgage-loans.php">Explore Options <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="loan-types-sec">
        <style>
        .loan-types-sec {
            padding: 90px 0;
            background: #fff;
        }

        /* ── Left: accordion list ── */
        .loan-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-right: 30px;
        }

        .loan-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border: 1.5px solid #e0e0e0;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }

        .loan-item:hover,
        .loan-item.active {
            border-color: #1D6746;
            background: #f0faf5;
        }

        .loan-item span {
            font-family: 'Outfit', Arial, sans-serif;
            font-size: 16px;
            font-weight: 500;
            color: #111;
            transition: color 0.3s;
        }

        .loan-item.active span,
        .loan-item:hover span {
            color: #1D6746;
        }

        .loan-item .loan-arrow {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .loan-item.active .loan-arrow,
        .loan-item:hover .loan-arrow {
            background: #1D6746;
            border-color: #1D6746;
        }

        .loan-item .loan-arrow i {
            color: #1D6746;
            font-size: 13px;
            transition: color 0.3s;
        }

        .loan-item.active .loan-arrow i,
        .loan-item:hover .loan-arrow i {
            color: #fff;
        }

        /* ── Right: detail panel ── */
        .loan-detail-panel {
            position: relative;
            min-height: 420px;
        }

        .loan-detail-item {
            width: 100%;
            display: none;
            pointer-events: none;
        }

        .loan-detail-item.active {
            display: block;
            pointer-events: auto;
            animation: loanDetailFade 0.35s ease both;
        }

        @keyframes loanDetailFade {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loan-detail-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Outfit', Arial, sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #1D6746;
            margin-bottom: 14px;
        }

        .loan-detail-eyebrow img {
            width: 22px;
        }

        .loan-detail-title {
            font-family: 'Outfit', Arial, sans-serif;
            font-size: clamp(28px, 3vw, 42px);
            font-weight: 700;
            color: #111;
            line-height: 1.15;
            margin-bottom: 16px;
        }

        .loan-detail-title span {
            color: #1D6746;
        }

        .loan-detail-desc {
            font-family: 'Outfit', Arial, sans-serif;
            font-size: 15px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .loan-detail-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Outfit', Arial, sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: #111;
            text-decoration: underline;
            text-underline-offset: 4px;
            margin-bottom: 28px;
            transition: color 0.2s;
        }

        .loan-detail-link:hover {
            color: #1D6746;
        }

        .loan-detail-img {
            width: 100%;
            border-radius: 8px;
            object-fit: cover;
            max-height: 450px;
            display: block;
        }
        </style>

        <div class="container">
            <div class="inner-head">
                <h2>Explore Loan Options Built for Investors</h2>
                <p>Compare flexible programs for rental property purchases, refinance strategies, renovation projects,
                    fast closings, and complex income scenarios.</p>
            </div>
            <div class="row align-items-start">

                <!-- LEFT: Loan type list -->
                <div class="col-lg-5">
                    <div class="loan-list">
                        <div class="loan-item active" data-loan="dscr">
                            <span>DSCR Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="short-term">
                            <span>Short-Term Rental &amp; Airbnb Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="bridge">
                            <span>Bridge Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="cashout">
                            <span>Cash-Out Refinance</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="fast-closing">
                            <span>Fast Closing Mortgage Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="fix-flip">
                            <span>Fix and Flip Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="hard-money">
                            <span>Hard Money Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="no-income">
                            <span>No Income Verification</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="construction">
                            <span>Construction Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                        <div class="loan-item" data-loan="commercial">
                            <span>Commercial Loans</span>
                            <div class="loan-arrow"><i class="fa-solid fa-arrow-right"></i></div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Detail panel -->
                <div class="col-lg-7">
                    <div class="loan-detail-panel">

                        <!-- DSCR -->
                        <div class="loan-detail-item active" id="detail-dscr">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Rental Property Financing Based On Cash Flow
                            </p>
                            <h2 class="loan-detail-title">DSCR <span>Loans</span></h2>
                            <p class="loan-detail-desc">Finance income-producing rental properties using the
                                property's cash flow instead of traditional personal income documentation. A practical
                                option for investors growing a rental portfolio.</p>
                            <a href="loan-programs.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan1.png" class="loan-detail-img" alt="DSCR Loans">
                            <!-- <p class="loan-detail-desc">Designed for doctors, dentists, and licensed professionals,
                                these programs offer high loan limits with little to no down payment — even with
                                significant student debt.</p>
                            <a href="loan-programs.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan1.png" class="loan-detail-img" alt="Physician Mortgage"> -->
                        </div>

                        <!-- Short-Term Rental -->
                        <div class="loan-detail-item" id="detail-short-term">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Financing For Vacation Rental Investments
                            </p>
                            <h2 class="loan-detail-title">Short-Term Rental &amp; <span>Airbnb Loans</span></h2>
                            <p class="loan-detail-desc">Flexible financing for investors purchasing or refinancing
                                short-term rental properties, including Airbnb-style investment homes with seasonal
                                income potential.</p>
                            <a href="short-term-rental-airbnb-investment-loans.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/banner-images.png" class="loan-detail-img" alt="Short-Term Rental Loans">
                        </div>

                        <!-- Hard Money -->
                        <div class="loan-detail-item" id="detail-hard-money">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Asset-Based Lending Made Simple
                            </p>
                            <h2 class="loan-detail-title">Hard Money <span>Loans</span></h2>
                            <p class="loan-detail-desc">Fast, asset-based financing for investors who need quick access
                                to capital. Ideal for fix-and-flip projects, distressed properties, and short-term
                                investment strategies.</p>
                            <a href="hard-money-real-estate-loans-raleigh-nc.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan2.png" class="loan-detail-img" alt="Hard Money Loans">
                        </div>

                        <!-- Bridge -->
                        <div class="loan-detail-item" id="detail-bridge">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Short-Term Funding To Keep Your Property Plans
                                Moving
                            </p>
                            <h2 class="loan-detail-title">Bridge Financing <span>Mortgages</span></h2>
                            <p class="loan-detail-desc">Bridge financing helps you manage timing gaps between buying and
                                selling property. It provides quick access to funds so you can secure your next home or
                                investment without delays or financial pressure.</p>
                            <a href="bridge-loans-raleigh.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan3.png" class="loan-detail-img" alt="Bridge Loans">
                        </div>

                        <!-- Cash-Out -->
                        <div class="loan-detail-item" id="detail-cashout">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Unlock The Equity You've Already Built
                            </p>
                            <h2 class="loan-detail-title">Cash-Out <span>Refinancing</span></h2>
                            <p class="loan-detail-desc">Convert your home equity into usable cash for renovations, debt
                                consolidation, or major expenses — while potentially securing a better interest rate on
                                your existing mortgage.</p>
                            <a href="cash-out-refinance-real-estate-investment-property.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan4.png" class="loan-detail-img" alt="Cash-Out Refinancing">
                        </div>

                        <!-- Fast Closing -->
                        <div class="loan-detail-item" id="detail-fast-closing">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Mortgage Funding When Timing Matters
                            </p>
                            <h2 class="loan-detail-title">Fast Closing <span>Mortgage Loans</span></h2>
                            <p class="loan-detail-desc">Move quickly on time-sensitive purchases, refinances, and
                                investment opportunities with a lending process structured around clear documentation
                                and responsive communication.</p>
                            <a href="fast-closing-mortgage-loans.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/builderimg.png" class="loan-detail-img" alt="Fast Closing Mortgage Loans">
                        </div>

                        <!-- Fix and Flip -->
                        <div class="loan-detail-item" id="detail-fix-flip">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Capital For Renovation-Focused Investors
                            </p>
                            <h2 class="loan-detail-title">Fix and Flip <span>Loans</span></h2>
                            <p class="loan-detail-desc">Short-term financing for investors acquiring, improving, and
                                reselling residential properties. Built for renovation budgets, project timelines, and
                                exit strategies.</p>
                            <a href="fix-and-flip-loans-raleigh.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan2.png" class="loan-detail-img" alt="Fix and Flip Loans">
                        </div>

                        <!-- Construction -->
                        <div class="loan-detail-item" id="detail-construction">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Finance Your Build From The Ground Up
                            </p>
                            <h2 class="loan-detail-title">Construction <span>Loans</span></h2>
                            <p class="loan-detail-desc">Fund new builds or major renovations with a flexible
                                construction loan. Funds are disbursed in stages as your project progresses, keeping
                                costs manageable and timelines on track.</p>
                            <a href="contact.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan5.png" class="loan-detail-img" alt="Construction Loans">
                        </div>

                        <!-- Commercial -->
                        <div class="loan-detail-item" id="detail-commercial">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Financing Built For Business Properties
                            </p>
                            <h2 class="loan-detail-title">Commercial <span>Loans</span></h2>
                            <p class="loan-detail-desc">From office buildings to mixed-use properties and retail spaces,
                                our commercial loan programs are structured to meet the unique demands of business real
                                estate financing.</p>
                            <a href="contact.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan6.png" class="loan-detail-img" alt="Commercial Loans">
                        </div>

                        <!-- No Income Verification -->
                        <div class="loan-detail-item" id="detail-no-income">
                            <p class="loan-detail-eyebrow">
                                <img src="images/bannericon.png" alt=""> Flexible Mortgage Options For Complex Income
                            </p>
                            <h2 class="loan-detail-title">No Income Verification <span>Mortgage Loans</span></h2>
                            <p class="loan-detail-desc">Financing options for self-employed borrowers, investors, and
                                business owners who need practical alternatives to traditional income documentation.</p>
                            <a href="no-income-verification-mortgage-loans.php" class="loan-detail-link">View Details <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <img src="images/loan-sec/loan7.png" class="loan-detail-img" alt="No Income Verification Loans">
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="loan-marquee-sec">
        <div class="loan-marquee">
            <div class="loan-marquee-track">
                <span>DSCR Loans</span>
                <b>•</b>
                <span>Short-Term Rental Loans</span>
                <b>•</b>
                <span>Bridge Loans</span>
                <b>•</b>
                <span>Cash-Out Refinance</span>
                <b>•</b>
                <span>Fast Closing Mortgage Loans</span>
                <b>•</b>

                <span>Fix and Flip Loans</span>
                <b>•</b>
                <span>Hard Money Loans</span>
                <b>•</b>
                <span>No Income Verification</span>
                <b>•</b>
                <span>Construction Loans</span>
                <b>•</b>
                <span>Commercial Loans</span>
                <b>•</b>
            </div>
        </div>
    </section>

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-lg-6">
                    <div class="about-images-main">

                        <!-- leave image div -->
                        <div class="about-img about-img-one">
                            <img src="images/about-7.png" class="img-fluid" alt="">
                        </div>

                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-lg-6">
                    <div class="about-content">

                        <p class="about-mini-title">
                            <span> <img src="images/bannericon.png" class="img-fluid" alt="img"> </span>
                            About Us
                        </p>

                        <h2 class="about-title">
                            Helping You Move Forward With Smarter, More Accessible Mortgage Solutions
                        </h2>

                        <p>
                            We are a client-focused mortgage and lending solutions provider dedicated to simplifying the
                            borrowing experience. Our mission is to help individuals, families, and investors access the
                            right financing options with clarity, speed, and confidence.
                        </p>

                        <p>
                            From first-time homebuyers to experienced property investors, we understand that every
                            financial journey is different. That’s why we offer tailored mortgage solutions, transparent
                            guidance, and personalized support at every step — so you can make informed decisions
                            without confusion or stress.
                        </p>

                        <p>
                            We combine modern digital processes with human expertise to ensure faster approvals, clear
                            communication, and financial solutions that actually fit your life goals.
                        </p>

                        <!-- COUNTERS -->
                        <div class="about-counter-wrap">

                            <div class="about-counter-box">
                                <h3>
                                    <span class="counter" data-count="20">0</span>+
                                </h3>
                                <p>Years of Experience</p>
                            </div>

                            <div class="about-counter-box">
                                <h3>
                                    <span class="counter" data-count="100">0</span>+
                                </h3>
                                <p>Wholesale Lenders</p>
                            </div>

                            <div class="about-counter-box">
                                <h3>
                                    <span class="counter" data-count="4">0</span>
                                </h3>
                                <p>Day Fastest Close</p>
                            </div>

                        </div>

                        <a href="about.php" class="about-btn">
                            About Us
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

<section class="approach-sec">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-lg-6">
                <div class="approach-content">
                    <p class="approach-mini-title">
                        <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                        Our Approach
                    </p>

                    <h2>We Solve Problems Others Walk Away From</h2>

                    <p>
                        Most clients come to us after being turned down by a traditional lender. High DTI, self-employment income, complex tax returns, jumbo amounts — these are our specialty, not our obstacles.
                    </p>

                    <p>
                        Whatever your scenario, Sky Capital has a creative lending solution designed specifically for your situation.
                    </p>

                    <a href="contact.php" class="approach-btn">
                        Schedule Free Consultation
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="approach-img">
                    <img src="images/famliy.png" class="img-fluid" alt="Our Approach">
                </div>
            </div>

        </div>
    </div>
</section>
<section class="areas-sec">
    <div class="container">
        <div class="areas-head">
            <p class="areas-mini-title">
                <span><img src="images/bannericon.png" class="img-fluid" alt=""></span>
                Areas Served
            </p>

            <h2>Serving Clients Across All <br> 50 States</h2>

            <p>
                Headquartered in Raleigh, NC, we work with borrowers nationwide — from the East Coast to the West Coast and everywhere in between.
            </p>
        </div>

        <div class="areas-slider owl-carousel owl-theme">
            <div class="area-card">
                <img src="images/slider/1.png" alt="">
                <h3>North Carolina</h3>
            </div>

            <div class="area-card">
                <img src="images/slider/2.png" alt="">
                <h3>Texas</h3>
            </div>

            <div class="area-card">
                <img src="images/slider/3.png" alt="">
                <h3>Florida</h3>
            </div>

            <div class="area-card">
                <img src="images/slider/4.png" alt="">
                <h3>California</h3>
            </div>

            <div class="area-card">
                <img src="images/slider/5.png" alt="">
                <h3>New York</h3>
            </div>
        </div>

        <div class="all-states-text">
            + All 50 States
        </div>
    </div>
</section>
<section class="how-works-sec" id="process">
    <div class="container">
        <div class="how-works-head">
            <p class="how-mini-title">
                <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                Application to Keys in Hand
            </p>
            <h2>How It Works</h2>
        </div>

        <div class="row how-works-row">
            <div class="col-lg-3 col-md-6">
                <div class="how-card">
                    <h3>01</h3>
                    <h4>Free Consultation</h4>
                    <p>A conversation about your goals, financial picture, and target property. No obligation, no pressure — just clarity on what’s possible.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="how-card">
                    <h3>02</h3>
                    <h4>Application & Documents</h4>
                    <p>We gather the necessary materials and build the strongest possible file — structured for the lenders most likely to approve your scenario.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="how-card">
                    <h3>03</h3>
                    <h4>Lender Match & Pre-Approval</h4>
                    <p>With 100+ wholesale lenders, we match your profile to the best available programs and secure your pre-approval quickly and cleanly.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="how-card">
                    <h3>04</h3>
                    <h4>Underwriting & Close</h4>
                    <p>We guide your file through underwriting, coordinate the appraisal, and keep you informed daily targeting a fast, drama free closing.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="team-sec">
    <div class="container">
        <div class="team-head">
            <p class="team-mini-title">
                <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                Meet Our Team
            </p>

            <h2>The Experts Behind Your <br> Mortgage Journey</h2>

            <p>
                Our team is made up of experienced mortgage advisors, financial specialists, and client support professionals who are committed to helping you make confident financial decisions.
            </p>
        </div>

        <div class="team-slider owl-carousel owl-theme">

            <div class="team-card">
                <img src="images/slider/test2.png" class="img-fluid" alt="img">
                <h5>Loan Processor</h5>
                <h3>Mary Label</h3>
                <p>Mary keeps files moving with precision and care — coordinating between borrowers, lenders, and title companies to make sure every loan closes on time.</p>
            </div>

            <div class="team-card team-card-center">
                <img src="images/slider/test1.png" class="img-fluid" alt="img">
                <h5>Founder & Senior Loan Originator</h5>
                <h3>Christopher Schlitt</h3>
                <p>Over two decades navigating the mortgage industry as both lender and broker. Christopher built Sky Capital on honest guidance and creative financing.</p>
             
            </div>

            <div class="team-card">
                <img src="images/slider/test3.png" class="img-fluid" alt="img">
                <h5>Loan Processor</h5>
                <h3>Justine Reny</h3>
                <p>Justine brings meticulous attention to detail to every file she touches — managing documentation, timelines, and lender communication.</p>
            </div>

        </div>
    </div>
</section>
<section class="success-sec">
    <div class="container">
        <div class="success-head">
            <p class="success-mini-title">
                <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                Deals Others Said Couldn't Be Done
            </p>
            <h2>Success Stories</h2>
        </div>

        <div class="row success-row">
            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$2,450,000</h3>
                    <h5>Jumbo Purchase</h5>
                    <p>A tech executive capped at $1.5M by his bank. We structured a jumbo approval at 80% LTV through our portfolio lender network.</p>
                    <div class="success-card-bottom">
                        <span>Raleigh, NC — North Hills</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$1,100,000</h3>
                    <h5>Self-Employed / Bank Statement</h5>
                    <p>A restaurant owner denied by three traditional lenders. Closed using 12 months of business bank statements — no tax returns needed.</p>
                    <div class="success-card-bottom">
                        <span>Cary, NC</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$875,000</h3>
                    <h5>Physician Loan</h5>
                    <p>A resident physician with significant student debt qualified for a no-PMI loan, closing weeks after starting her residency at UNC Health.</p>
                    <div class="success-card-bottom">
                        <span>Chapel Hill, NC</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$3,200,000</h3>
                    <h5>DSCR Investment Portfolio</h5>
                    <p>A real estate investor refinancing a 6-property Triangle portfolio. Structured a DSCR portfolio loan — no personal income documentation.</p>
                    <div class="success-card-bottom">
                        <span>Durham, NC</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$640,000</h3>
                    <h5>Bridge Loan → Conventional</h5>
                    <p>Clients needed to buy before their home sold. Bridge loan closed in 9 days — enabling a clean offer with no home sale contingency.</p>
                    <div class="success-card-bottom">
                        <span>Apex, NC</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="success-card">
                    <h3>$1,850,000</h3>
                    <h5>Cash-Out Refinance</h5>
                    <p>A retired couple with non-traditional income accessing equity in their Wake Forest home. Closed using asset depletion qualifying.</p>
                    <div class="success-card-bottom">
                        <span>Wake Forest, NC</span>
                        <a href="success-stories.php"><i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="testimonial-sec">
    <div class="testimonial-bg">
        <img src="images/testimonial-bg.jpg" alt="">
    </div>

    <div class="container">
        <div class="testimonial-slider owl-carousel owl-theme">

            <div class="testimonial-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>

                <h3>
                    "The physician loan program was exactly what we needed. Christopher explained everything clearly and kept us updated daily. Closed in 19 days — incredible service."
                </h3>

                <div class="testimonial-user">
                    <img src="images/testimonial-user-1.jpg" alt="">
                    <h5>Dr. Sarah</h5>
                    <p>Chapel Hill, NC</p>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>

                <h3>
                    "Sky Capital made the refinance process simple and stress-free. The team guided us step by step and helped us close faster than expected."
                </h3>

                <div class="testimonial-user">
                    <img src="images/testimonial-user-2.jpg" alt="">
                    <h5>Michael R.</h5>
                    <p>Raleigh, NC</p>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="contact-sec">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-5">
                <div class="contact-info">
                    <p class="contact-mini-title">
                        <span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>
                        Contact
                    </p>

                    <h2>Let's Find Your Loan</h2>

                    <p class="contact-text">
                        Whether you're purchasing, refinancing, or just exploring options — our team is ready to help with a free, no-pressure conversation.
                    </p>

                    <div class="contact-list">
                        <div class="contact-item">
                            <i class="fa-solid fa-building"></i>
                            <div>
                                <h5>Office:</h5>
                                <p>4242 Six Forks Rd, Suite 1550 Raleigh, NC 27609</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <h5>Phone:</h5>
                                <p>(919) 720-5875</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <h5>Email:</h5>
                                <p>chris@skycapitalq.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <h5>Hours:</h5>
                                <p>Mon–Fri 8:00 AM – 6:00 PM Weekends by appointment</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fa-solid fa-globe"></i>
                            <div>
                                <h5>Languages:</h5>
                                <p>🇺🇸 English · 🇪🇸 Español · 🇧🇷 Português</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-wrap">
                    <h3>Send Us a Message</h3>

                    <form class="contact-form inquiry-form" action="sendmail.php" method="post" novalidate>
                        <div class="form-alert" role="status" aria-live="polite"></div>
                        <input type="text" name="hp_token" class="inquiry-hp" autocomplete="new-password" data-lpignore="true" tabindex="-1" aria-hidden="true">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="home_first_name">First Name</label>
                                <input id="home_first_name" name="first_name" type="text" placeholder="Enter Your First Name ..." autocomplete="given-name">
                            </div>

                            <div class="col-md-6">
                                <label for="home_last_name">Last Name</label>
                                <input id="home_last_name" name="last_name" type="text" placeholder="Enter Your Last Name ..." autocomplete="family-name">
                            </div>

                            <div class="col-md-6">
                                <label for="home_email">Email Address</label>
                                <input id="home_email" name="email" type="email" placeholder="Enter Your Email Address ..." autocomplete="email">
                            </div>

                            <div class="col-md-6">
                                <label for="home_phone">Phone Number</label>
                                <input id="home_phone" name="phone" type="tel" placeholder="Enter Your Phone Number ..." autocomplete="tel">
                            </div>

                            <div class="col-md-12">
                                <label for="home_loan_goal">Loan Type</label>
                                <select id="home_loan_goal" name="loan_goal">
                                    <option value="">Select A Program ...</option>
                                    <option value="Commercial Loans">Commercial Loans</option>
                                    <option value="Short-Term Rental & Airbnb Loans">Short-Term Rental & Airbnb Loans</option>
                                    <option value="Bridge Loans">Bridge Loans</option>
                                    <option value="Cash-Out Refinancing">Cash-Out Refinancing</option>
                                    <option value="Fast Closing Mortgage Loans">Fast Closing Mortgage Loans</option>
                                    <option value="Fix and Flip Loans">Fix and Flip Loans</option>
                                    <option value="Hard Money Loans">Hard Money Loans</option>
                                    <option value="No Income Verification Mortgage Loans">No Income Verification Mortgage Loans</option>
                                    <option value="Construction Loans">Construction Loans</option>
                                    <option value="DSCR Loans">DSCR Loans</option>
                                    <option value="Jumbo & Super Jumbo">Jumbo & Super Jumbo</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="home_message">Your Situation</label>
                                <textarea id="home_message" name="message" placeholder="Share details about your scenario, loan amount, timeline, or questions ..."></textarea>
                            </div>

                            <div class="col-md-12">
                                <button type="submit">Submit Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="loan-cta-sec">
    <div class="container">
        <div class="loan-cta-box">
            <div class="loan-cta-content">
                <h2>Ready to Find Your Loan?</h2>
                <p>Schedule a free, no-obligation consultation. We'll assess your scenario and tell you exactly what's possible — honestly.</p>
            </div>

            <div class="loan-cta-actions">
                <a href="contact.php" class="loan-cta-btn">Schedule Now</a>
                <a href="tel:9197205875" class="loan-cta-btn">(919) 720-5875</a>
            </div>
        </div>
    </div>
</section>
</main>

<script src="js/gsap.min.js"></script>
<script>
(function() {
    const items = document.querySelectorAll('.loan-item');
    const details = document.querySelectorAll('.loan-detail-item');

    function activate(key) {
        items.forEach(el => el.classList.toggle('active', el.dataset.loan === key));

        if (window.gsap) {
            gsap.killTweensOf(details);
            gsap.set(details, {
                clearProps: 'opacity,transform'
            });
        }

        details.forEach(el => {
            const isTarget = el.id === 'detail-' + key;
            el.classList.remove('active');

            if (isTarget) {
                el.classList.add('active');
            }
        });
    }

    items.forEach(item => {
        item.addEventListener('click', () => activate(item.dataset.loan));
    });

    if (window.gsap) {
        let loanSectionAnimated = false;

        function revealLoanSection() {
            if (loanSectionAnimated) {
                return;
            }

            loanSectionAnimated = true;

            const tl = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });

            tl.from('.loan-types-sec .col-lg-5', {
                opacity: 0,
                x: -30,
                duration: 0.6,
                clearProps: 'opacity,transform'
            }).from('.loan-types-sec .col-lg-7', {
                opacity: 0,
                x: 30,
                duration: 0.65,
                clearProps: 'opacity,transform'
            }, '-=0.35');
        }

        const loanSection = document.querySelector('.loan-types-sec');

        if ('IntersectionObserver' in window && loanSection) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        revealLoanSection();
                        observer.disconnect();
                    }
                });
            }, {
                threshold: 0.25
            });

            observer.observe(loanSection);
        } else {
            revealLoanSection();
        }
    }
})();
</script>
<script>
(function() {
    const track = document.querySelector('.loan-marquee-track');

    if (!track || !window.gsap) {
        return;
    }

    let lastScrollY = window.scrollY;
    let trackX = 0;
    let loopWidth = 0;

    function setLoopWidth() {
        loopWidth = track.scrollWidth / 2;
        trackX = -loopWidth / 2;
        gsap.set(track, {
            x: trackX
        });
    }

    function isMarqueeVisible() {
        const rect = track.closest('.loan-marquee-sec').getBoundingClientRect();
        return rect.bottom > 0 && rect.top < window.innerHeight;
    }

    function moveMarquee() {
        if (!loopWidth || !isMarqueeVisible()) {
            lastScrollY = window.scrollY;
            return;
        }

        const currentScrollY = window.scrollY;
        const delta = currentScrollY - lastScrollY;

        if (delta !== 0) {
            trackX += delta * 0.45;
            trackX = gsap.utils.wrap(-loopWidth, 0, trackX);

            gsap.to(track, {
                x: trackX,
                duration: 0.45,
                ease: 'power3.out'
            });
        }

        lastScrollY = currentScrollY;
    }

    setLoopWidth();
    window.addEventListener('scroll', moveMarquee, {
        passive: true
    });
    window.addEventListener('resize', setLoopWidth);
})();
</script>
<script>
(function() {
    const counters = document.querySelectorAll('.about-counter-box .counter');

    if (!counters.length) {
        return;
    }

    let countersStarted = false;

    function animateCounters() {
        if (countersStarted) {
            return;
        }

        countersStarted = true;

        counters.forEach(function(counter) {
            const target = parseInt(counter.dataset.count, 10) || Math.floor(Math.random() * 90) + 10;
            const state = {
                value: 0
            };

            if (window.gsap) {
                gsap.to(state, {
                    value: target,
                    duration: 1.8,
                    ease: 'power2.out',
                    onUpdate: function() {
                        counter.textContent = Math.round(state.value);
                    },
                    onComplete: function() {
                        counter.textContent = target;
                    }
                });
            } else {
                counter.textContent = target;
            }
        });
    }

    const counterSection = document.querySelector('.about-counter-wrap');

    if ('IntersectionObserver' in window && counterSection) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.disconnect();
                }
            });
        }, {
            threshold: 0.35
        });

        observer.observe(counterSection);
    } else {
        animateCounters();
    }
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const h1 = document.querySelector('.format-hero .theme-h1');
    if (!h1) return;

    // Word-split h1
    const words = h1.textContent.trim().split(/\s+/);
    h1.innerHTML = words.map(function(word) {
        return '<span class="word"><span class="word-inner">' + word + '</span></span>';
    }).join(' ');

    if (!window.gsap) {
        h1.style.color = '#1D6746';
        h1.style.webkitTextFillColor = '#1D6746';
        return;
    }

    // Set initial hidden states
    gsap.set(['.banner-first-p', '.banner-p', '.banner-actions', '.banner-visual-block .main-banner-img'], {
        opacity: 0,
        y: 30
    });

    gsap.set('.banner-feature-card', {
        opacity: 0,
        y: 40
    });

    // Master timeline
    const tl = gsap.timeline({
        defaults: {
            ease: 'power3.out'
        }
    });

    tl.to('.banner-first-p', {
            opacity: 1,
            y: 0,
            duration: 0.7
        })

        .from('.theme-h1 .word-inner', {
            yPercent: 110,
            opacity: 0,
            stagger: 0.08,
            duration: 0.75,
            ease: 'power4.out'
        }, '-=0.2')

        .to('.banner-p', {
            opacity: 1,
            y: 0,
            duration: 0.65
        }, '-=0.3')
        .to('.banner-actions', {
            opacity: 1,
            y: 0,
            duration: 0.55
        }, '-=0.25')

        // Image fades in
        .to('.banner-visual-block .main-banner-img', {
            opacity: 1,
            y: 0,
            duration: 0.7
        }, '-=0.1')

        // Cards stagger up from below
        .to('.banner-feature-card', {
            opacity: 1,
            y: 0,
            duration: 0.55,
            stagger: 0.12
        }, '-=0.3');
});
</script>

<?php
include 'includes/footer.php';
?>
