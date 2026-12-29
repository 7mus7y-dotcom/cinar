<?php
// Original travel-poster artwork. No archival photograph is embedded.
$year = $args['year'];
$night = in_array( $year, array( 1959, 2008 ), true );
?>
<svg class="postcard" aria-hidden="true" viewBox="0 0 720 480" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <pattern id="windows-<?php echo (int) $year; ?>" width="56" height="30" patternUnits="userSpaceOnUse">
      <rect width="56" height="30" fill="#f9edce"/>
      <path fill="#2a514f" d="M3 2h50v25H3z"/>
      <path fill="#73908a" d="M5 3h16v20H5zM26 3h3v20h-3z"/>
      <path stroke="#ecd6ab" stroke-width="3" d="M0 20h56"/>
    </pattern>
  </defs>
  <rect width="720" height="480" fill="<?php echo $night ? '#234344' : ( 2025 === $year ? '#e4a57e' : '#bed4c7' ); ?>"/>
  <circle cx="<?php echo 2025 === $year ? 365 : 535; ?>" cy="<?php echo 2025 === $year ? 280 : 138; ?>" r="<?php echo 2025 === $year ? 138 : 84; ?>" fill="#fff0c6"/>
  <path d="M0 307Q125 248 269 301T565 294L720 259V360H0" fill="#77938a"/>
  <path d="M0 336H720V480H0" fill="#397275"/>
  <path d="M0 345h260m190 0h270M22 372h146m130-9h243m90 21h85M64 403h236m201-6h101M0 440h145m92-17h189m98 29h175" stroke="#aad1bf" stroke-width="3"/>
  <?php if ( in_array( $year, array( 1958, 1987 ), true ) ) : ?>
    <g transform="translate(90 128) skewY(-4)">
      <path fill="#e6c79a" d="M-34 34 0 0v217l-34-5zM0 0h448v219H0z"/>
      <path fill="#f9edce" d="M0 0h448v35H0zM35-12h182V0H35z"/>
      <text x="354" y="25" font-family="Georgia, serif" font-size="28" font-style="italic" fill="#163e39">Çınar</text>
      <path fill="url(#windows-<?php echo (int) $year; ?>)" d="M0 30h448v150H0z"/>
      <path fill="#244a45" d="M7 184h433v35H7z"/>
      <?php for ( $x = 20; $x < 440; $x += 56 ) : ?>
        <rect x="<?php echo (int) $x; ?>" y="182" width="6" height="38" fill="#fff1d3"/>
      <?php endfor; ?>
    </g>
    <?php if ( 1987 === $year ) : ?>
      <g transform="translate(425 128) rotate(9)">
        <path d="M0 0h225v290H0z" fill="#fff4db"/>
        <text x="20" y="50" font-family="serif" font-size="34" fill="#1e3534">15.05.1987</text>
        <path stroke="#244a45" stroke-width="5" d="M16 69h192M16 77h192M16 96h118"/>
        <path fill="#b76849" d="M16 112h192v65H16z"/>
        <?php for ( $y = 192; $y < 270; $y += 11 ) : ?>
          <path transform="translate(16 <?php echo (int) $y; ?>)" stroke="#48706d" stroke-width="4" d="M0 0h88m12 0h92"/>
        <?php endfor; ?>
      </g>
    <?php else : ?>
      <path d="M270 480 391 343h35L394 480" fill="#efd3a5"/>
      <path d="M0 361 242 341l-31-15H0M720 350l-246-32 83-14 163 7" fill="#254739"/>
      <path fill="#fff6dd" d="M600 378h65l-12 9h-42zM632 318v55h-31zM637 332v41h23z"/>
    <?php endif; ?>
  <?php elseif ( 1959 === $year ) : ?>
    <g fill="none" stroke="#edcd8d" stroke-width="4" transform="translate(309 216) rotate(22)">
      <circle r="160"/><ellipse rx="80" ry="160"/><path d="M-160 0h320M0-160v320M-138-80h276M-138 80h276"/>
      <path d="M-184 0a184 184 0 0 0 368 0M-193 0h386"/>
    </g>
    <path stroke="#f7dfac" stroke-width="14" d="M309 392v39m-83 3h166"/>
  <?php elseif ( 1960 === $year ) : ?>
    <g fill="#173c39">
      <rect x="197" y="189" width="254" height="145" rx="18"/>
      <path d="M453 235l104-50v156l-104-50zM193 214h-45v23h45zM316 324l-94 156h23l80-131 80 131h23l-94-156z"/>
      <?php foreach ( array( 252, 398 ) as $x ) : ?>
        <g transform="translate(<?php echo (int) $x; ?> 130)">
          <circle r="70"/><circle r="9" fill="#f8dfae"/>
          <?php for ( $angle = 0; $angle < 360; $angle += 72 ) : ?>
            <circle transform="rotate(<?php echo (int) $angle; ?>)" cy="-40" r="17" fill="#ebcd97"/>
          <?php endfor; ?>
        </g>
      <?php endforeach; ?>
      <path stroke="#f6dc9d" stroke-width="5" d="M222 222h90m-90 14h90"/>
    </g>
  <?php elseif ( 2008 === $year ) : ?>
    <g transform="translate(343 210) rotate(-16)">
      <path d="M-94-75Q0-182 94-75V124Q0 222-94 124Z" fill="#c38754" stroke="#ffe3a4" stroke-width="6"/>
      <circle cy="-134" r="47" fill="none" stroke="#f6da9f" stroke-width="9"/>
      <text y="52" font-family="serif" font-size="115" text-anchor="middle" fill="#fff1d0">50</text>
      <path d="M-48 80h96" stroke="#ffe3a4" stroke-width="3"/>
    </g>
  <?php else : ?>
    <path fill="#f7d8a1" d="M230 342h280l-60 10H290zm70 21h120l26 7H270zm-15 24h160l-42 8h-89zm46 28h80l-7 4h-91z"/>
    <path d="M0 480V377l80-17 56-18 6-43h9l8 42 54 19 29 40 57 19 15 61Z" fill="#203e3b"/>
  <?php endif; ?>
  <path d="M60 74q15-5 27 6 9-15 26-14m16 30q14-4 22 6 9-13 22-12" fill="none" stroke="<?php echo $night ? '#ffebc0' : '#21423d'; ?>" stroke-width="3"/>
  <rect x="10" y="10" width="700" height="460" fill="none" stroke="#fcf1d8" stroke-width="2" opacity=".7"/>
</svg>
