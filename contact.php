<?php
$page = 'contact';
include 'includes/header.php';
?>
<main>
  <section class="inner-hero">
    <div class="container">
      <div class="inner-hero-grid">
        <div>
          <p class="inner-kicker"><img src="images/bannericon.png" alt=""> Contact</p>
          <h1>Start with a simple conversation.</h1>
          <p>Tell us what you are trying to buy, refinance, build, or solve. We will help you understand the next step.</p>
        </div>
        <img src="images/builderimg.png" class="inner-hero-img" alt="Mortgage office">
      </div>
    </div>
  </section>

  <section class="contact-sec">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5">
          <div class="contact-info">
            <p class="contact-mini-title"><span><img src="images/bannericon.png" class="img-fluid" alt="img"></span>Contact</p>
            <h2>Let's Find Your Loan</h2>
            <p class="contact-text">Whether you are purchasing, refinancing, or just exploring options, our team is ready to help with a free, no-pressure conversation.</p>
            <div class="contact-list">
              <div class="contact-item"><i class="fa-solid fa-building"></i><div><h5>Office:</h5><p>4242 Six Forks Rd, Suite 1550 Raleigh, NC 27609</p></div></div>
              <div class="contact-item"><i class="fa-solid fa-phone"></i><div><h5>Phone:</h5><p>(919) 720-5875</p></div></div>
              <div class="contact-item"><i class="fa-solid fa-envelope"></i><div><h5>Email:</h5><p>chris@skycapitalq.com</p></div></div>
              <div class="contact-item"><i class="fa-solid fa-clock"></i><div><h5>Hours:</h5><p>Mon-Fri 8:00 AM - 6:00 PM</p></div></div>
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
                <div class="col-md-6"><label for="contact_first_name">First Name</label><input id="contact_first_name" name="first_name" type="text" placeholder="Enter Your First Name ..." autocomplete="given-name"></div>
                <div class="col-md-6"><label for="contact_last_name">Last Name</label><input id="contact_last_name" name="last_name" type="text" placeholder="Enter Your Last Name ..." autocomplete="family-name"></div>
                <div class="col-md-6"><label for="contact_email">Email Address</label><input id="contact_email" name="email" type="email" placeholder="Enter Your Email Address ..." autocomplete="email"></div>
                <div class="col-md-6"><label for="contact_phone">Phone Number</label><input id="contact_phone" name="phone" type="tel" placeholder="Enter Your Phone Number ..." autocomplete="tel"></div>
                <div class="col-md-12"><label for="contact_loan_goal">Loan Goal</label><select id="contact_loan_goal" name="loan_goal"><option value="">Select A Goal ...</option><option value="Purchase">Purchase</option><option value="Refinance">Refinance</option><option value="Investment Property">Investment Property</option><option value="Construction">Construction</option><option value="Short-Term Rental & Airbnb Loans">Short-Term Rental & Airbnb Loans</option><option value="Bridge Loans">Bridge Loans</option><option value="Cash-Out Refinancing">Cash-Out Refinancing</option><option value="Fast Closing Mortgage Loans">Fast Closing Mortgage Loans</option><option value="Fix and Flip Loans">Fix and Flip Loans</option><option value="Hard Money Loans">Hard Money Loans</option><option value="No Income Verification Mortgage Loans">No Income Verification Mortgage Loans</option><option value="DSCR Loans">DSCR Loans</option></select></div>
                <div class="col-md-12"><label for="contact_message">Message</label><textarea id="contact_message" name="message" placeholder="Tell us what you need help with ..."></textarea></div>
                <div class="col-md-12"><button type="submit">Submit Request</button></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
