<?php
// Shared page footer (from templates/base.html).
$me = $me ?? current_user();
?>
</main>
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-col footer-brand">
      <a class="logo" href="index.php">🌍 NativeGo</a>
      <p>Connecting tourists with verified local providers across Kenya — guides, captains, instructors and hosts, booked directly.</p>
      <p>Made in Kenya 🇰🇪</p>
    </div>
    <div class="footer-col">
      <h4>Explore</h4>
      <a href="discover.php">Discover providers</a>
      <a href="destinations.php">Destinations</a>
      <a href="faq.php">FAQ</a>
      <a href="contact.php">Contact</a>
      <a href="for-providers.php">Become a provider</a>
      <?php if ($me && $me['role'] === 'tourist'): ?>
      <a href="favorites.php">My favorites</a>
      <a href="my-requests.php">My bookings</a>
      <?php endif; ?>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <a href="about.php">About us</a>
      <a href="about.php#how">How it works</a>
      <a href="safety.php">Trust &amp; Safety</a>
      <a href="contact.php">Contact us</a>
    </div>
    <div class="footer-col">
      <h4>Legal</h4>
      <a href="privacy.php">Privacy Policy</a>
      <a href="terms.php">Terms of Service</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 NativeGo · All rights reserved</span>
    <span><a href="privacy.php">Privacy</a><a href="terms.php">Terms</a></span>
  </div>
</footer>
<script>
(function(){
  var bar = document.getElementById('topbar');
  function onScroll(){ bar.classList.toggle('scrolled', window.scrollY > 12); }
  window.addEventListener('scroll', onScroll, {passive:true}); onScroll();
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!reduce && 'IntersectionObserver' in window){
    var io = new IntersectionObserver(function(es){
      es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('visible'); io.unobserve(e.target); } });
    }, {threshold:.12});
    document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function(el){ el.classList.add('visible'); });
  }
})();
</script>
</body></html>
