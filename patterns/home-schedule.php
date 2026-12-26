<?php
/**
 * Title: Home: Book the slot before it books out.
 * Slug: surgehall/home-schedule
 * Categories: surgehall
 */
?>
<!-- wp:html -->
<section class="section" id="schedule" aria-labelledby="schedule-title">
      <div class="wrap">
        <div class="section-head">
          <p class="kicker">This week on the floor</p>
          <h2 id="schedule-title">Book the slot before it <span class="slant">books out.</span></h2>
        </div>
        <div class="board" data-tabs>
          <div class="tabs" role="tablist" aria-label="Day of the week" hidden>
            <button class="tab" type="button" role="tab" id="tab-mon" aria-controls="day-mon" aria-selected="true">Mon</button>
            <button class="tab" type="button" role="tab" id="tab-tue" aria-controls="day-tue" aria-selected="false" tabindex="-1">Tue</button>
            <button class="tab" type="button" role="tab" id="tab-wed" aria-controls="day-wed" aria-selected="false" tabindex="-1">Wed</button>
            <button class="tab" type="button" role="tab" id="tab-thu" aria-controls="day-thu" aria-selected="false" tabindex="-1">Thu</button>
            <button class="tab" type="button" role="tab" id="tab-fri" aria-controls="day-fri" aria-selected="false" tabindex="-1">Fri</button>
            <button class="tab" type="button" role="tab" id="tab-sat" aria-controls="day-sat" aria-selected="false" tabindex="-1">Sat</button>
            <button class="tab" type="button" role="tab" id="tab-sun" aria-controls="day-sun" aria-selected="false" tabindex="-1">Sun</button>
          </div>
          <div class="day" role="tabpanel" id="day-mon" aria-labelledby="tab-mon" tabindex="0">
            <h3>Monday</h3>
            <ul class="slots">
              <li class="slot z5"><time>6:00 AM</time><span class="slot__class">Ignite</span><span class="slot__coach">Dani Reyes</span><span class="spots spots--low">3 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z3"><time>12:15 PM</time><span class="slot__class">Iron</span><span class="slot__coach">Marcus Obi</span><span class="spots">9 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>5:30 PM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots spots--low">2 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z2"><time>7:00 PM</time><span class="slot__class">Flow</span><span class="slot__coach">Jess Albright</span><span class="spots">11 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-tue" aria-labelledby="tab-tue" tabindex="0">
            <h3>Tuesday</h3>
            <ul class="slots">
              <li class="slot z3"><time>6:00 AM</time><span class="slot__class">Iron</span><span class="slot__coach">Kofi Mensah</span><span class="spots">6 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>9:30 AM</time><span class="slot__class">Row</span><span class="slot__coach">Theo Lindqvist</span><span class="spots">8 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z5"><time>5:30 PM</time><span class="slot__class">Ignite</span><span class="slot__coach">Dani Reyes</span><span class="spots spots--low">Waitlist</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Join</a></li>
              <li class="slot z4"><time>7:00 PM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots">5 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-wed" aria-labelledby="tab-wed" tabindex="0">
            <h3>Wednesday</h3>
            <ul class="slots">
              <li class="slot z4"><time>6:00 AM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots spots--low">4 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z5"><time>12:15 PM</time><span class="slot__class">Ignite</span><span class="slot__coach">Kofi Mensah</span><span class="spots">10 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z3"><time>5:30 PM</time><span class="slot__class">Iron</span><span class="slot__coach">Marcus Obi</span><span class="spots spots--low">3 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z2"><time>7:00 PM</time><span class="slot__class">Flow</span><span class="slot__coach">Jess Albright</span><span class="spots">14 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-thu" aria-labelledby="tab-thu" tabindex="0">
            <h3>Thursday</h3>
            <ul class="slots">
              <li class="slot z5"><time>6:00 AM</time><span class="slot__class">Ignite</span><span class="slot__coach">Dani Reyes</span><span class="spots spots--low">1 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z2"><time>9:30 AM</time><span class="slot__class">Flow</span><span class="slot__coach">Jess Albright</span><span class="spots">12 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>5:30 PM</time><span class="slot__class">Row</span><span class="slot__coach">Theo Lindqvist</span><span class="spots">7 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z3"><time>7:00 PM</time><span class="slot__class">Iron</span><span class="slot__coach">Kofi Mensah</span><span class="spots">5 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-fri" aria-labelledby="tab-fri" tabindex="0">
            <h3>Friday</h3>
            <ul class="slots">
              <li class="slot z4"><time>6:00 AM</time><span class="slot__class">Row</span><span class="slot__coach">Theo Lindqvist</span><span class="spots">9 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>12:15 PM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots">6 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z5"><time>5:30 PM</time><span class="slot__class">Ignite</span><span class="slot__coach">Dani Reyes</span><span class="spots spots--low">4 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z3"><time>6:45 PM</time><span class="slot__class">Iron</span><span class="slot__coach">Marcus Obi</span><span class="spots">8 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-sat" aria-labelledby="tab-sat" tabindex="0">
            <h3>Saturday</h3>
            <ul class="slots">
              <li class="slot z5"><time>8:00 AM</time><span class="slot__class">Big Room Ignite</span><span class="slot__coach">Dani Reyes and Kofi Mensah</span><span class="spots spots--low">Waitlist</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Join</a></li>
              <li class="slot z3"><time>9:15 AM</time><span class="slot__class">Iron</span><span class="slot__coach">Marcus Obi</span><span class="spots spots--low">2 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>10:30 AM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots">7 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z2"><time>11:45 AM</time><span class="slot__class">Flow</span><span class="slot__coach">Jess Albright</span><span class="spots">15 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
          <div class="day" role="tabpanel" id="day-sun" aria-labelledby="tab-sun" tabindex="0">
            <h3>Sunday</h3>
            <ul class="slots">
              <li class="slot z4"><time>9:00 AM</time><span class="slot__class">Row</span><span class="slot__coach">Theo Lindqvist</span><span class="spots">10 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z2"><time>10:15 AM</time><span class="slot__class">Flow</span><span class="slot__coach">Jess Albright</span><span class="spots">13 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z4"><time>4:00 PM</time><span class="slot__class">Ride</span><span class="slot__coach">Priya Nandakumar</span><span class="spots">6 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
              <li class="slot z5"><time>5:15 PM</time><span class="slot__class">Ignite</span><span class="slot__coach">Kofi Mensah</span><span class="spots">5 left</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book</a></li>
            </ul>
          </div>
        </div>
      </div>
    </section>
<!-- /wp:html -->
