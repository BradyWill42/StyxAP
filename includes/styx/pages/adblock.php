<?php /** Ad Blocking: names this radio refuses to look up, for the devices on its Wi-Fi only. */ ?>
<div data-render="errors"></div>
<div class="grid cols-2">
  <section class="card">
    <h2>Ad blocking</h2>
    <div data-render="adblock"></div>
    <p class="note">Only devices on this access point's Wi-Fi are affected: the radio's DNS answers a listed name, and every name under it, as if it did not exist. The rest of the fleet, and this Pi itself, look names up as before. A device that brings its own encrypted DNS, or asks a fleet resolver directly, is not covered.</p>
  </section>
  <section class="card"><h2>What was asked</h2><div data-render="requests"></div></section>
</div>
