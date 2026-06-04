<?php
declare(strict_types=1);

function service_page_url(string $slug): string
{
    return substr($slug, -4) === '.php' ? $slug : $slug . '.php';
}

function service_page_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function service_pages(): array
{
    return [
        'short-term-rental-airbnb-investment-loans' => [
            'slug' => 'short-term-rental-airbnb-investment-loans',
            'label' => 'Short-Term Rental Loans',
            'kicker' => 'Airbnb Investment Financing',
            'title' => 'Short-Term Rental & Airbnb Investment Loans in Raleigh, NC',
            'intro' => 'Short-term rental properties can create strong income opportunities in the right Raleigh location. SkyCap Lending helps investors finance Airbnb, vacation rental, and income-producing rental properties with practical loan solutions.',
            'meta_title' => 'Short Term Rental Loans Raleigh NC | Airbnb Investment Loans',
            'meta_description' => 'Flexible airbnb investment loans and dependable short term rental loans Raleigh NC for investors looking to finance Airbnb and vacation rental properties.',
            'canonical' => 'https://skycaplending.com/short-term-rental-airbnb-investment-loans.php',
            'image' => 'images/banner-images.png',
            'image_alt' => 'Short-term rental investment financing',
            'sidebar_title' => 'Finance Your Next Rental',
            'sidebar_text' => 'Explore flexible options for Airbnb, vacation rental, and short-term rental investment properties in Raleigh and beyond.',
            'benefits_intro' => 'Borrowers choose SkyCap Lending because our process is designed around investor timelines, property goals, and flexible income documentation.',
            'benefits' => [
                ['Flexible financing options', 'Programs designed around investment scenarios rather than one-size-fits-all borrower profiles.'],
                ['Faster loan turnaround times', 'A practical process that helps investors compete when strong properties attract attention quickly.'],
                ['Investor-focused lending solutions', 'Support for self-employed borrowers, multiple-property owners, and real estate investors.'],
                ['Short-term rental property financing', 'Loan options for Airbnb properties, vacation homes, and income-producing rentals.'],
                ['Experienced lending support', 'Clear communication from a team that understands investment property financing.'],
            ],
            'sections' => [
                [
                    'heading' => 'Financing That Works for Real Estate Investors',
                    'paragraphs' => [
                        'A few years ago, many Raleigh investors focused mostly on long-term rentals. Today, more buyers are paying attention to Airbnb properties because short-term rentals can bring in stronger monthly income in the right location.',
                        'Areas near downtown Raleigh, NC State, and popular entertainment spots continue to attract guests throughout the year. That demand is one reason interest in Airbnb investing keeps growing.',
                        'Traditional banks do not always move at the pace investors need, especially when a property receives multiple offers. SkyCap Lending works with investors who need a more practical approach built around real estate investment goals.',
                    ],
                ],
                [
                    'heading' => 'Loan Solutions for Airbnb & Vacation Rentals',
                    'paragraphs' => [
                        'Every investment property comes with a different plan. Some buyers want a small Airbnb near downtown Raleigh for weekend travelers. Others are purchasing larger homes designed for family vacations or group stays.',
                        'Our short term rental loans Raleigh NC can be used for vacation homes, Airbnb properties, and other income-producing rentals. Whether someone is purchasing a new investment property or refinancing an existing one, we work to keep the lending process clear and straightforward.',
                        'A good investment opportunity can appear quickly. Having the right financing partner matters just as much as finding the right property.',
                    ],
                ],
                [
                    'heading' => 'Raleigh Continues to Attract Airbnb Investors',
                    'paragraphs' => [
                        'Raleigh\'s steady growth continues to create demand for short-term rentals across the city. Visitors come for business trips, sporting events, concerts, college activities, and weekend travel.',
                        'For buyers exploring opportunities in short term rental Raleigh NC, working with a lender familiar with investment properties can make the process far more manageable.',
                    ],
                ],
            ],
            'related' => ['dscr-loans' => 'DSCR Loans', 'bridge-loans-raleigh' => 'Bridge Loans', 'cash-out-refinance-real-estate-investment-property' => 'Cash-Out Refinance'],
        ],
        'bridge-loans-raleigh' => [
            'slug' => 'bridge-loans-raleigh',
            'label' => 'Bridge Loans',
            'kicker' => 'Short-Term Funding',
            'title' => 'Bridge Loans in Raleigh, NC',
            'intro' => 'Bridge loans help borrowers cover timing gaps between one transaction and the next when an opportunity cannot wait for traditional financing.',
            'meta_title' => 'Bridge Loans Raleigh NC | Bridge Loans for Investment Property',
            'meta_description' => 'Explore flexible bridge loans Raleigh NC for investors and business owners. SkyCap Lending offers small business bridge loans Raleigh NC and financing for bridge loans for investment property purchases.',
            'canonical' => 'https://skycaplending.com/bridge-loans-raleigh.php',
            'image' => 'images/loan-sec/loan3.png',
            'image_alt' => 'Bridge loan financing consultation',
            'sidebar_title' => 'Move Before Timing Slows You Down',
            'sidebar_text' => 'Use short-term financing to compete for investment properties, renovation projects, or business opportunities that cannot wait.',
            'benefits_intro' => 'Bridge financing is often used when speed, flexibility, and temporary capital matter more than a long traditional approval process.',
            'benefits' => [
                ['Fix-and-flip purchases', 'Temporary financing for investors buying properties that need updates before resale.'],
                ['Short-term rental properties', 'Capital for investors moving quickly on income-producing homes.'],
                ['Renovation projects', 'Funding that supports improvements before a refinance or sale.'],
                ['Auction or off-market deals', 'Financing for opportunities where timelines are tight and certainty matters.'],
                ['Refinance transitions', 'Short-term funding before moving into permanent loan options.'],
            ],
            'sections' => [
                [
                    'heading' => 'Short-Term Financing That Gives Borrowers Flexibility',
                    'paragraphs' => [
                        'Not every real estate deal happens at the perfect time. Sometimes investors find a property they want to buy before their current one sells. Business owners can run into similar situations when cash is tied up somewhere else but an opportunity cannot wait.',
                        'SkyCap Lending provides bridge loans Raleigh NC borrowers use when timing matters more than anything else. These loans are often used to cover the gap between one transaction and the next, especially when traditional financing takes too long.',
                        'At SkyCap Lending, we keep the process direct and realistic. Borrowers already deal with enough pressure during a transaction, so the financing side should feel clear instead of confusing.',
                    ],
                ],
                [
                    'heading' => 'Bridge Loans for Investment Property Purchases',
                    'paragraphs' => [
                        'Real estate investors regularly use short-term financing when purchasing rental homes, flip projects, or distressed properties. In many cases, quick access to funding matters just as much as the property itself.',
                        'Some investors only need a few months of financing, while others need additional time before moving into permanent funding. That flexibility is one reason bridge loans continue to be popular in active real estate markets like Raleigh.',
                    ],
                ],
                [
                    'heading' => 'A Practical Lending Approach',
                    'paragraphs' => [
                        'Raleigh continues to attract investors, developers, and business owners looking for new opportunities. In a market where timing can change everything, dependable financing can make the buying process less stressful.',
                        'Borrowers searching for bridge loans Raleigh NC usually want quick communication, realistic solutions, and a lender that understands investment transactions. That is the approach SkyCap Lending brings to every loan scenario.',
                    ],
                ],
            ],
            'related' => ['hard-money-real-estate-loans-raleigh-nc' => 'Hard Money Loans', 'fix-and-flip-loans-raleigh' => 'Fix and Flip Loans', 'cash-out-refinance-real-estate-investment-property' => 'Cash-Out Refinance'],
        ],
        'cash-out-refinance-real-estate-investment-property' => [
            'slug' => 'cash-out-refinance-real-estate-investment-property',
            'label' => 'Cash-Out Refinance',
            'kicker' => 'Access Investment Property Equity',
            'title' => 'Cash-Out Refinance for Investment Properties',
            'intro' => 'A cash out refinance investment property loan can help real estate investors access built-up equity without selling a property they want to keep.',
            'meta_title' => 'Cash Out Refinance Investment Property | SkyCap Lending',
            'meta_description' => 'Explore flexible cash out refinance investment property financing with SkyCap Lending. Learn more about cash out refinance on investment property and cash out refinance real estate investment loan options.',
            'canonical' => 'https://skycaplending.com/cash-out-refinance-real-estate-investment-property.php',
            'image' => 'images/loan-sec/loan4.png',
            'image_alt' => 'Cash out refinance investment property financing',
            'sidebar_title' => 'Put Your Equity Back to Work',
            'sidebar_text' => 'Use built-up property value to renovate, buy another investment, pay down higher-interest debt, or create reserves.',
            'benefits_intro' => 'Investors use refinance funds in different ways depending on their portfolio strategy and current property goals.',
            'benefits' => [
                ['Renovate rental properties', 'Update older units and improve rental potential.'],
                ['Purchase another investment', 'Use equity as capital for the next opportunity.'],
                ['Cover repair costs', 'Handle needed improvements without selling the asset.'],
                ['Pay off higher-interest debt', 'Consolidate expensive debt into a more strategic financing plan.'],
                ['Create reserve funds', 'Build liquidity for future projects and portfolio needs.'],
            ],
            'sections' => [
                [
                    'heading' => 'Why Investors Use Cash-Out Refinancing',
                    'paragraphs' => [
                        'Many real estate investors reach a point where a property has gained value, but the equity is sitting untouched. Instead of selling, they choose to refinance and pull cash out for other projects or investments.',
                        'Some borrowers use the funds to renovate an older rental. Others use the money as a down payment on another property. Some simply want extra financial breathing room without giving up an asset they already own.',
                        'A cash out refinance on investment property gives borrowers access to part of the equity they have built over time, allowing them to put that money back to work sooner.',
                    ],
                ],
                [
                    'heading' => 'Common Ways Investors Use Refinance Funds',
                    'paragraphs' => [
                        'Borrowers use cash out refinance real estate investment loans for different reasons depending on their plans and investment goals.',
                        'Many investors prefer this approach because it lets them hold onto the property while still creating access to capital. In real estate, keeping a strong property can matter just as much as acquiring a new one.',
                    ],
                ],
                [
                    'heading' => 'A Simpler Approach to Investment Property Financing',
                    'paragraphs' => [
                        'Investment financing does not always fit neatly into traditional bank guidelines. Many real estate investors are self-employed, own multiple properties, or earn income from different sources.',
                        'SkyCap Lending works with borrowers looking for realistic financing solutions for cash out refinance investment property opportunities. Our team focuses on keeping the process clear, responsive, and easier to navigate from start to finish.',
                    ],
                ],
            ],
            'related' => ['bridge-loans-raleigh' => 'Bridge Loans', 'short-term-rental-airbnb-investment-loans' => 'Short-Term Rental Loans', 'hard-money-real-estate-loans-raleigh-nc' => 'Hard Money Loans'],
        ],
        'fast-closing-mortgage-loans' => [
            'slug' => 'fast-closing-mortgage-loans',
            'label' => 'Fast Closing Mortgage',
            'kicker' => 'Quick Close Financing',
            'title' => 'Fast Closing Mortgage Loans',
            'intro' => 'Fast closing mortgage loans help buyers, investors, and refinancing borrowers move forward when delays could cost them the deal.',
            'meta_title' => 'Fast Closing Mortgage Loans | Quick Close Mortgage Loans',
            'meta_description' => 'Apply for flexible fast closing mortgage loans with SkyCap Lending. Get a fast mortgage approval loan and dependable quick close mortgage loans for purchases and refinancing.',
            'canonical' => 'https://skycaplending.com/fast-closing-mortgage-loans.php',
            'image' => 'images/builderimg.png',
            'image_alt' => 'Fast closing mortgage process',
            'sidebar_title' => 'Close With Less Waiting',
            'sidebar_text' => 'When a property timeline is tight, responsive lending and clear communication can make the difference.',
            'benefits_intro' => 'SkyCap Lending works with different borrower profiles that need faster decisions and fewer unnecessary delays.',
            'benefits' => [
                ['Homebuyers', 'Support for purchases where timing and communication matter.'],
                ['Real estate investors', 'Financing that keeps pace with investment transactions.'],
                ['Self-employed borrowers', 'Practical review for income that may not fit standard documentation.'],
                ['Refinance clients', 'Efficient handling for borrowers replacing existing loans.'],
                ['Tight closing deadlines', 'A focused process for borrowers working against firm dates.'],
            ],
            'sections' => [
                [
                    'heading' => 'Mortgage Financing Without the Usual Delays',
                    'paragraphs' => [
                        'Anyone who has purchased property before knows how frustrating delays can become during the mortgage process. A buyer may find the perfect home, submit an offer, and then spend weeks waiting for updates.',
                        'Some sellers will not wait around for financing issues to be sorted out. If another buyer can close sooner, the deal can shift quickly.',
                        'SkyCap Lending works with buyers who want financing handled with more urgency and better communication. Every situation is different, but most borrowers want fewer delays and clearer updates.',
                    ],
                ],
                [
                    'heading' => 'Fast Approvals for Different Borrowers',
                    'paragraphs' => [
                        'Not every borrower fits into the same category. Some clients have straightforward income documents, while others are self-employed or purchasing investment properties.',
                        'For clients looking for a fast mortgage approval loan, responsiveness matters just as much as the loan itself. Buyers want to know their lender is moving things forward instead of slowing everything down.',
                    ],
                ],
                [
                    'heading' => 'Quick Close Mortgage Loan Options',
                    'paragraphs' => [
                        'Many borrowers searching for quick close mortgage loans are simply looking for a smoother experience. They want financing that keeps pace with the transaction instead of creating additional obstacles.',
                        'At SkyCap Lending, we help borrowers navigate the mortgage process with fewer unnecessary delays so they can focus on closing and moving forward.',
                    ],
                ],
            ],
            'related' => ['bridge-loans-raleigh' => 'Bridge Loans', 'hard-money-real-estate-loans-raleigh-nc' => 'Hard Money Loans', 'no-income-verification-mortgage-loans' => 'No Income Verification'],
        ],
        'fix-and-flip-loans-raleigh' => [
            'slug' => 'fix-and-flip-loans-raleigh',
            'label' => 'Fix and Flip Loans',
            'kicker' => 'Renovation & Resale Financing',
            'title' => 'Fix and Flip Loans in Raleigh',
            'intro' => 'Fix and flip loans help Raleigh investors move quickly on renovation projects, distressed properties, auction deals, and short-term resale opportunities.',
            'meta_title' => 'Fix and Flip Loans Raleigh | Hard Money Fix and Flip Loans',
            'meta_description' => 'Apply for flexible fix and flip loans Raleigh investors trust. SkyCap Lending provides fix and flip loans in Raleigh and hard money fix and flip loans for renovation projects.',
            'canonical' => 'https://skycaplending.com/fix-and-flip-loans-raleigh.php',
            'image' => 'images/loan-sec/loan2.png',
            'image_alt' => 'Fix and flip renovation financing',
            'sidebar_title' => 'Fund the Project Faster',
            'sidebar_text' => 'Move from purchase to renovation with lending designed for investment properties and resale timelines.',
            'benefits_intro' => 'Hard money fix and flip loans are commonly used for short-term renovation projects where traditional banks move too slowly.',
            'benefits' => [
                ['Distressed property purchases', 'Financing for homes that may not qualify for conventional mortgage standards.'],
                ['Renovation projects', 'Capital for updates, repairs, and improvement plans.'],
                ['Auction deals', 'Support for investors competing on tight purchase timelines.'],
                ['Investment homes needing repairs', 'Programs for properties that need work before resale or refinance.'],
                ['Short-term resale opportunities', 'Financing built around project completion and exit strategy.'],
            ],
            'sections' => [
                [
                    'heading' => 'Financing for Renovation & Resale Projects',
                    'paragraphs' => [
                        'A lot of investors in Raleigh are still finding good opportunities in older homes. Some properties only need cosmetic updates, while others require major repairs before they can go back on the market.',
                        'Many investors run into delays with traditional lenders because the property condition does not meet normal mortgage requirements. Some banks also move too slowly for investment deals where timing matters.',
                        'SkyCap Lending works with investors looking for faster financing options for renovation projects and resale properties.',
                    ],
                ],
                [
                    'heading' => 'Hard Money Loans for Fix-and-Flip Investors',
                    'paragraphs' => [
                        'Every fix-and-flip project looks different. One investor may be updating kitchens and flooring in a small property, while another may be handling a full renovation on an older home.',
                        'Borrowers searching for fix and flip loans in Raleigh are usually looking for clear communication, quick decisions, and financing that actually works for investment properties.',
                    ],
                ],
                [
                    'heading' => 'Raleigh\'s Real Estate Market Continues to Grow',
                    'paragraphs' => [
                        'Raleigh continues attracting investors because of the city\'s population growth and active housing market. Older homes in established neighborhoods are still creating opportunities for buyers willing to renovate and resell properties.',
                        'SkyCap Lending focuses on helping investors close faster so renovation work can begin without unnecessary delays.',
                    ],
                ],
            ],
            'related' => ['hard-money-real-estate-loans-raleigh-nc' => 'Hard Money Loans', 'bridge-loans-raleigh' => 'Bridge Loans', 'cash-out-refinance-real-estate-investment-property' => 'Cash-Out Refinance'],
        ],
        'hard-money-real-estate-loans-raleigh-nc' => [
            'slug' => 'hard-money-real-estate-loans-raleigh-nc',
            'label' => 'Hard Money Loans',
            'kicker' => 'Investor Funding',
            'title' => 'Hard Money Real Estate Loans in Raleigh, NC',
            'intro' => 'Hard money real estate loans help Raleigh investors fund renovation projects, rental purchases, bridge situations, and time-sensitive opportunities.',
            'meta_title' => 'Hard Money Real Estate Loans Raleigh NC | SkyCap Lending',
            'meta_description' => 'Explore flexible hard money real estate loans Raleigh NC investors trust. SkyCap Lending offers financing as a trusted hard money lender Raleigh and provides small business hard money loans.',
            'canonical' => 'https://skycaplending.com/hard-money-real-estate-loans-raleigh-nc.php',
            'image' => 'images/loan-sec/loan2.png',
            'image_alt' => 'Hard money real estate loan consultation',
            'sidebar_title' => 'Funding for Real-World Deals',
            'sidebar_text' => 'When a property does not fit bank guidelines or the timeline is tight, hard money financing can keep the deal moving.',
            'benefits_intro' => 'Hard money financing is commonly used for investment and business scenarios where speed and flexibility are critical.',
            'benefits' => [
                ['Fix-and-flip projects', 'Short-term financing for purchase and renovation strategies.'],
                ['Rental property purchases', 'Funding for income-producing real estate opportunities.'],
                ['Renovation financing', 'Capital for properties needing updates before resale or refinance.'],
                ['Auction acquisitions', 'Support for time-sensitive auction and off-market deals.'],
                ['Bridge loan situations', 'Temporary funding when a long-term solution comes later.'],
            ],
            'sections' => [
                [
                    'heading' => 'Financing for Investors Who Need Flexibility',
                    'paragraphs' => [
                        'Not every real estate deal fits inside the rules of a traditional bank loan. Some investors are buying properties that need repairs. Others are working against tight closing deadlines and cannot afford to wait a month for approvals.',
                        'SkyCap Lending provides hard money real estate loans Raleigh NC investors use when they need funding that moves faster and works better for real-world investment deals.',
                        'As a hard money lender Raleigh investors work with for short-term financing, SkyCap Lending focuses on helping borrowers move through the process without unnecessary complications.',
                    ],
                ],
                [
                    'heading' => 'Hard Money Loans for Real Estate & Business Needs',
                    'paragraphs' => [
                        'Real estate investors often have financing needs that look different from a standard homebuyer. Some own multiple properties. Some are self-employed. Others are purchasing homes that need too much work to qualify for a traditional mortgage.',
                        'We also work with business owners looking for small business hard money loans when short-term funding is needed quickly. In some situations, waiting on conventional financing is not realistic.',
                    ],
                ],
                [
                    'heading' => 'A Lending Process Built Around Real Estate Investors',
                    'paragraphs' => [
                        'Raleigh continues to attract investors because of its population growth, active housing market, and expanding business environment.',
                        'SkyCap Lending works with investors searching for hard money real estate loans Raleigh NC who want direct communication, realistic loan options, and faster closings without the usual delays associated with traditional lending.',
                    ],
                ],
            ],
            'related' => ['fix-and-flip-loans-raleigh' => 'Fix and Flip Loans', 'bridge-loans-raleigh' => 'Bridge Loans', 'short-term-rental-airbnb-investment-loans' => 'Short-Term Rental Loans'],
        ],
        'no-income-verification-mortgage-loans' => [
            'slug' => 'no-income-verification-mortgage-loans',
            'label' => 'No Income Verification',
            'kicker' => 'Alternative Documentation',
            'title' => 'No Income Verification Mortgage Loans',
            'intro' => 'No income verification mortgage loans can help self-employed borrowers, business owners, contractors, freelancers, and investors whose finances do not fit a standard paycheck structure.',
            'meta_title' => 'No Income Verification Mortgage Loans | SkyCap Lending',
            'meta_description' => 'Explore flexible no income verification mortgage loans with SkyCap Lending. Learn more about getting a mortgage with no income verification for self-employed borrowers and investors.',
            'canonical' => 'https://skycaplending.com/no-income-verification-mortgage-loans.php',
            'image' => 'images/loan-sec/loan7.png',
            'image_alt' => 'No income verification mortgage options',
            'sidebar_title' => 'Qualify Beyond Tax Returns',
            'sidebar_text' => 'Explore practical financing options when strong finances are hard to document through traditional income paperwork.',
            'benefits_intro' => 'Depending on the loan program, lenders may review alternative financial information instead of standard employment documents alone.',
            'benefits' => [
                ['Bank deposits', 'Review of business or personal deposits that show real cash flow.'],
                ['Assets and reserves', 'Consideration of liquidity and financial stability.'],
                ['Property cash flow', 'Investment property income can support certain loan strategies.'],
                ['Credit history', 'A broader look at borrower responsibility and repayment behavior.'],
                ['Overall financial stability', 'Programs that consider the full financial picture.'],
            ],
            'sections' => [
                [
                    'heading' => 'A Different Option for Self-Employed Borrowers',
                    'paragraphs' => [
                        'Many people assume getting approved for a mortgage should be simple if they earn good money. In reality, borrowers who are self-employed or run their own business often run into problems during the approval process.',
                        'Someone may have steady deposits coming into their bank account every month, but after tax write-offs and business deductions, the income shown on paper looks much lower than expected.',
                        'At SkyCap Lending, we work with borrowers looking for no income verification mortgage loans because their income situation does not fit neatly into traditional lending guidelines.',
                    ],
                ],
                [
                    'heading' => 'Financing Based on More Than Tax Returns',
                    'paragraphs' => [
                        'A mortgage with no income verification may allow borrowers to qualify using alternative financial information rather than standard employment documents alone.',
                        'This type of financing can help borrowers who are financially responsible but whose tax returns do not accurately reflect their earning ability.',
                    ],
                ],
                [
                    'heading' => 'A More Practical Lending Experience',
                    'paragraphs' => [
                        'A lot of borrowers become discouraged after being turned away by traditional lenders. In many cases, the issue is not lack of income; it is simply the way income is documented.',
                        'SkyCap Lending works with borrowers searching for no income verification mortgage solutions who want a lending process that feels more realistic and less restrictive.',
                    ],
                ],
            ],
            'related' => ['fast-closing-mortgage-loans' => 'Fast Closing Mortgage', 'bridge-loans-raleigh' => 'Bridge Loans', 'cash-out-refinance-real-estate-investment-property' => 'Cash-Out Refinance'],
        ],
    ];
}

function render_service_page(string $key): void
{
    $pages = service_pages();

    if (!isset($pages[$key])) {
        http_response_code(404);
        $page = 'loan-programs';
        $metaTitle = 'Loan Program Not Found | Sky Capital';
        $metaDescription = 'The requested SkyCap Lending loan program page could not be found.';
        include __DIR__ . '/header.php';
        echo '<main><section class="inner-hero"><div class="container"><p class="inner-kicker">Loan Programs</p><h1>Page not found.</h1><p>Please return to our loan programs page to explore available financing options.</p></div></section></main>';
        include __DIR__ . '/footer.php';
        return;
    }

    $data = $pages[$key];
    $page = 'loan-programs';
    $metaTitle = $data['meta_title'];
    $metaDescription = $data['meta_description'];
    $canonicalUrl = $data['canonical'];

    include __DIR__ . '/header.php';
    ?>
<main>
  <section class="inner-hero">
    <div class="container">
      <div class="inner-hero-grid">
        <div>
          <p class="inner-kicker"><img src="images/bannericon.png" alt=""> <?php echo service_page_escape($data['kicker']); ?></p>
          <h1><?php echo service_page_escape($data['title']); ?></h1>
          <p><?php echo service_page_escape($data['intro']); ?></p>
        </div>
        <img src="<?php echo service_page_escape($data['image']); ?>" class="inner-hero-img" alt="<?php echo service_page_escape($data['image_alt']); ?>">
      </div>
    </div>
  </section>

  <section class="inner-section">
    <div class="container">
      <div class="service-content-grid">
        <article class="service-article">
          <?php foreach ($data['sections'] as $section): ?>
            <div class="service-section-block">
              <h2><?php echo service_page_escape($section['heading']); ?></h2>
              <?php foreach ($section['paragraphs'] as $paragraph): ?>
                <p><?php echo service_page_escape($paragraph); ?></p>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </article>

        <aside class="service-sidebar">
          <div class="service-sidebar-card">
            <h3><?php echo service_page_escape($data['sidebar_title']); ?></h3>
            <p><?php echo service_page_escape($data['sidebar_text']); ?></p>
            <a class="service-btn" href="contact.php">Start a Conversation <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          <div class="service-related">
            <h3>Related Financing</h3>
            <?php foreach ($data['related'] as $slug => $label): ?>
              <?php $href = $slug === 'dscr-loans' ? 'loan-programs.php' : service_page_url($slug); ?>
              <a href="<?php echo service_page_escape($href); ?>"><?php echo service_page_escape($label); ?> <i class="fa-solid fa-arrow-right"></i></a>
            <?php endforeach; ?>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="inner-section soft">
    <div class="container">
      <div class="inner-head">
        <h2>How This Financing Helps</h2>
        <p><?php echo service_page_escape($data['benefits_intro']); ?></p>
      </div>
      <div class="service-benefit-grid">
        <?php foreach ($data['benefits'] as $index => $benefit): ?>
          <div class="service-benefit">
            <span><?php echo str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
            <h3><?php echo service_page_escape($benefit[0]); ?></h3>
            <p><?php echo service_page_escape($benefit[1]); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="loan-cta-sec">
    <div class="container">
      <div class="loan-cta-box">
        <div class="loan-cta-content">
          <h2>Ready to Discuss Your Scenario?</h2>
          <p>Tell us about the property, timeline, and financing goal. We will help you understand the cleanest path forward.</p>
        </div>
        <div class="loan-cta-actions">
          <a href="contact.php" class="loan-cta-btn">Contact Us</a>
          <a href="tel:9197205875" class="loan-cta-btn">(919) 720-5875</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php
    include __DIR__ . '/footer.php';
}
