<?php /** Ad Blocking: names this radio refuses to look up, for the devices on its Wi-Fi only. */ ?>
<div data-render="errors"></div>
<div class="grid cols-2">
  <section class="card">
    <h2>Ad blocking</h2>
    <div data-render="adblock"></div>
    <p class="note">Only devices on this access point's Wi-Fi are affected: the radio's DNS answers a listed name, and every name under it, as if it did not exist. While it is on, every DNS question a device here asks is answered by this radio, whichever resolver the device meant to ask, and DNS over TLS is refused so the device falls back to plain DNS. The rest of the fleet, and this Pi itself, look names up as before.</p>
  </section>
  <section class="card"><h2>What was asked</h2><div data-render="requests"></div></section>
</div>
<div class="grid cols-2" style="margin-top:18px">
  <section class="card">
    <h2>Never block</h2>
    <div data-render="adblock-allow"></div>
  </section>
  <section class="card">
    <h2>Devices that skip ad blocking</h2>
    <div data-render="adblock-exempt"></div>
  </section>
</div>
<section class="card" style="margin-top:18px">
  <h2>What it cannot do</h2>
  <ul class="limits">
    <li><b>YouTube's ads.</b> YouTube sends its ads from the same servers as its videos, so a blocklist of names cannot remove them without stopping the videos. Ads in the YouTube app, on a TV or on youtube.com still play.</li>
    <li><b>Streaming apps' own ads.</b> Disney+, Hulu, Prime Video, Netflix and the other ad plans serve their ads from their own servers, and some apps will not play a show when those are blocked. Their ads still play, and the names those apps need are on the never-block list so they keep working.</li>
    <li><b>Ads from a site's own servers.</b> Ads in the Facebook, Instagram, TikTok, X and Twitch feeds come from the same names as the posts, so they still show.</li>
    <li><b>DNS hidden in HTTPS.</b> A browser or app that sends its DNS inside HTTPS to a resolver the fleet does not know looks like any other web traffic. The fleet blocks the well-known DNS-over-HTTPS resolvers, but a new one can get through.</li>
    <li><b>Who looked up what.</b> This page counts DNS questions. It never records which device asked for which name, and neither does the AP.</li>
  </ul>
</section>
