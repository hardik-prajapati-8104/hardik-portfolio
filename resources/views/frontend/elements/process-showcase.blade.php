{{-- PROCESS SHOWCASE (section only, no header/footer). Use on any page:  @include('frontend.elements.process-showcase')
     Scroll-linked section: while you scroll, the active step changes on the left and the matching
     browser window changes on the right. Edit the four steps (name, text, link) and their windows below.
     On phones it turns into four normal stacked blocks. --}}
<link href="{{ url('public/assets/css/process-showcase.css') }}?v={{ @filemtime(public_path('assets/css/process-showcase.css')) }}" rel="stylesheet">

<section class="ps" id="how-it-works" aria-labelledby="psTitle">

  <header class="ps__head container-fluid page-pad">
    <h2 class="ps__title" id="psTitle" data-aos="fade-up">Clear steps. Clean code. <span>A website that works.</span></h2>
  </header>

  <!-- tall track = scroll distance; the grid inside sticks to the screen while you scroll through it -->
  <div class="ps__track" data-ps-track>
    <div class="ps__sticky">
      <div class="container-fluid page-pad">
        <div class="ps__grid">

          <!-- left: intro + the four steps -->
          <div class="ps__left">
            <p class="ps__intro" data-aos="fade-up">My process has four parts that work together, from the first sketch to long-term support.</p>

            <ol class="ps__list">
              <li class="ps__item is-active" data-ps-item>
                <button class="ps__btn" type="button" aria-current="true" data-aos="fade-up" data-aos-delay="80">Design</button>
                <div class="ps__more"><div>
                  <p>Clear, mobile-first layouts built around your brand and your customers, so visitors understand your business in seconds.</p>
                  <a class="ps__link" href="{{ url('services') }}">See more <svg viewBox="0 0 16 12" width="16" height="12" aria-hidden="true" focusable="false"><path d="M0 6h14M9 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div></div>
                <div class="ps__slot"></div>
              </li>

              <li class="ps__item" data-ps-item>
                <button class="ps__btn" type="button" data-aos="fade-up" data-aos-delay="160">Development</button>
                <div class="ps__more"><div>
                  <p>Clean Laravel and PHP code, tested on real devices and built to stay fast as your business grows.</p>
                  <a class="ps__link" href="{{ url('services') }}">See more <svg viewBox="0 0 16 12" width="16" height="12" aria-hidden="true" focusable="false"><path d="M0 6h14M9 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div></div>
                <div class="ps__slot"></div>
              </li>

              <li class="ps__item" data-ps-item>
                <button class="ps__btn" type="button" data-aos="fade-up" data-aos-delay="240">Launch</button>
                <div class="ps__more"><div>
                  <p>A smooth, secure go-live with SSL, backups and monitoring, so launch day is calm instead of stressful.</p>
                  <a class="ps__link" href="{{ url('services') }}">See more <svg viewBox="0 0 16 12" width="16" height="12" aria-hidden="true" focusable="false"><path d="M0 6h14M9 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div></div>
                <div class="ps__slot"></div>
              </li>

              <li class="ps__item" data-ps-item>
                <button class="ps__btn" type="button" data-aos="fade-up" data-aos-delay="320">Support</button>
                <div class="ps__more"><div>
                  <p>Updates, fixes and improvements after launch, with quick replies, so your site stays secure and up to date.</p>
                  <a class="ps__link" href="{{ url('services') }}">See more <svg viewBox="0 0 16 12" width="16" height="12" aria-hidden="true" focusable="false"><path d="M0 6h14M9 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                </div></div>
                <div class="ps__slot"></div>
              </li>
            </ol>
          </div>

          <!-- right: landscape stage; the four windows sit on top of it (moved under each step on phones) -->
          <div class="ps__stage" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="120" data-ps-stage>

            <!-- 1 / Design -->
            <div class="ps__panel ps__panel--design is-active" data-ps-panel aria-hidden="true">
              <div class="ps__win ps__win--dots">
                <div class="ps__bar"><i></i><i></i><i></i><span>Process: Design</span></div>
                <div class="ps__card">
                  <strong>What I design</strong>
                  <ul>
                    <li style="--i:0"><b></b>Layouts &amp; wireframes</li>
                    <li style="--i:1"><b></b>Typography</li>
                    <li style="--i:2"><b></b>Colour system</li>
                    <li style="--i:3"><b></b>Mobile screens</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- 2 / Development -->
            <div class="ps__panel ps__panel--dev" data-ps-panel aria-hidden="true">
              <div class="ps__win">
                <div class="ps__bar"><i></i><i></i><i></i><span>Process: Development</span></div>
                <div class="ps__code" aria-hidden="true">
                  <div class="ps__line ps__line--c" style="--i:0;--ch:17">// routes/web.php</div>
                  <div class="ps__line" style="--i:1;--ch:54"><em>Route</em>::<u>get</u>(<s>'/work'</s>, [<em>WorkController</em>::class, <s>'index'</s>]);</div>
                  <div class="ps__line" style="--i:2;--ch:39"><span>$work</span> = <em>Project</em>::<u>latest</u>()-&gt;<u>paginate</u>(<s>6</s>);</div>
                  <div class="ps__line ps__line--last" style="--i:3;--ch:37"><em>return</em> <u>view</u>(<s>'work'</s>, <u>compact</u>(<s>'work'</s>));</div>
                </div>
              </div>
            </div>

            <!-- 3 / Launch -->
            <div class="ps__panel ps__panel--launch" data-ps-panel aria-hidden="true">
              <div class="ps__pill">
                <div class="ps__pill-text">
                  <strong><span class="ps__t1">Deploying to production&hellip;</span><span class="ps__t2">Your site is live</span></strong>
                  <small>SSL &middot; Backups &middot; Monitoring</small>
                  <span class="ps__meter"><i></i></span>
                </div>
                <span class="ps__go"><svg class="ps__go-up" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><svg class="ps__go-ok" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
              </div>
            </div>

            <!-- 4 / Support -->
            <div class="ps__panel ps__panel--support" data-ps-panel aria-hidden="true">
              <div class="ps__win">
                <div class="ps__bar"><i></i><i></i><i></i><span>Process: Support</span></div>
                <div class="ps__feed">
                  <span class="ps__ok"><b></b>All systems running</span>
                  <ul>
                    <li style="--i:0"><b></b><span>Daily backup completed</span><small>2 min ago</small></li>
                    <li style="--i:1"><b></b><span>Security update applied</span><small>1 hour ago</small></li>
                    <li style="--i:2"><b></b><span>Contact form bug fixed</span><small>Yesterday</small></li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@once
  @push('scripts')
    <script src="{{ url('public/assets/js/process-showcase.js') }}?v={{ @filemtime(public_path('assets/js/process-showcase.js')) }}"></script>
  @endpush
@endonce
