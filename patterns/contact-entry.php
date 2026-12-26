<?php
/**
 * Title: Book a free class or ask a coach: Surgehall Athletic Club: Claim a free class
 * Slug: surgehall/contact-entry
 * Categories: surgehall
 */
?>
<!-- wp:html -->
<section class="section" aria-labelledby="entry-title">
      <div class="wrap contact">
        <form class="entry" aria-labelledby="entry-title" data-slapform-success="Entry received. A coach will email you a time within one business day, so start hydrating." action="{theme:if:slapform_form_id}https://api.slapform.com/{theme:config:slapform_form_id}{theme:endif}" method="POST" data-slapform>
<input class="slap-honey" type="text" name="slap_honey" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="entry__top">
            <span>Surgehall, Denver</span>
            <strong>0000</strong>
            <span>Entry form</span>
          </div>
          <div class="entry__body">
            <h2 id="entry-title">Claim a free class</h2>
            <p class="muted">Three fields, no contract talk. We will match you to a class and a coach.</p>
            <label for="contact-name">Your name</label>
            <input id="contact-name" name="name" type="text" autocomplete="name" required>
            <label for="contact-email">Your email</label>
            <input id="contact-email" name="email" type="email" autocomplete="email" required placeholder="you@example.com">
            <label for="contact-message">What do you want to train?</label>
            <textarea id="contact-message" name="message" rows="6" required placeholder="I run twice a week and want to try Ignite on a Tuesday evening."></textarea>
            <button class="btn" type="submit">Send my entry <span class="arr" aria-hidden="true">&rarr;</span></button>
            <p class="entry__status" role="status"></p>
          </div>
        </form>

        <div class="contact__side">
          <div class="visit-card">
            <h2>Find the floor</h2>
            <dl>
              <dt>Address</dt><dd>1180 Foundry Lane, Denver, CO 80216. The red loading door in RiNo, two blocks from the 38th and Blake station.</dd>
              <dt>Front desk</dt><dd>Mon to Fri 5:30 AM to 9 PM. Sat and Sun 7:30 AM to 6 PM.</dd>
              <dt>Phone</dt><dd><a href="tel:+17205550147">720 555 0147</a></dd>
              <dt>Email</dt><dd><a href="mailto:support@dreamrdesign.com">support@dreamrdesign.com</a></dd>
              <dt>Parking</dt><dd>Free in the Foundry Lane lot after 5 PM. Bike racks by the front door.</dd>
            </dl>
          </div>
          <div class="first-class">
            <h2>Your first class, in order</h2>
            <ol class="steps">
              <li class="z1"><strong>Arrive 10 minutes early</strong><span>The front desk signs you in and hands you a towel.</span></li>
              <li class="z2"><strong>Strap on</strong><span>A coach fits your heart-rate strap and finds you on the zone screen.</span></li>
              <li class="z4"><strong>Train</strong><span>Every move is scaled to you. Your zone, not the room's.</span></li>
              <li class="z5"><strong>Read your report</strong><span>Your minutes in each zone land in your inbox before you reach the car.</span></li>
            </ol>
          </div>
        </div>
      </div>
    </section>
<!-- /wp:html -->
