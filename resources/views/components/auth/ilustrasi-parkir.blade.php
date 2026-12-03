{{--
    Ilustrasi dekoratif panel login & registrasi: satu SUV (md ke atas).
    Warna hex khusus ilustrasi ini; semua id berawalan "suv-" agar tidak bentrok.
    Kotak atap & kaca (x 100-560, y 50-150) jadi titik asal butiran di resources/js/rakit-logo.js.
--}}
<svg {{ $attributes }} aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 360" width="800" height="360">
  <defs>
    <linearGradient id="suv-badan" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#FFFFFF"/>
      <stop offset="0.6" stop-color="#FFF8E1"/>
      <stop offset="1" stop-color="#E4D9B8"/>
    </linearGradient>
    <linearGradient id="suv-kaca" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#A6ABF5"/>
      <stop offset="1" stop-color="#3A39A6"/>
    </linearGradient>
    <linearGradient id="suv-cladding" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#3C3BAA"/>
      <stop offset="1" stop-color="#14127A"/>
    </linearGradient>
    <radialGradient id="suv-velg" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#FFFFFF"/>
      <stop offset="1" stop-color="#C5C8F4"/>
    </radialGradient>
    <path id="suv-bentuk" d="M24 306 L20 236 Q18 200 28 168 L40 130 Q48 88 74 72 L120 64 L470 60 Q500 60 520 78 L604 150 Q612 156 624 158 L724 172 Q766 180 772 228 L774 306 Z"/>
    <clipPath id="suv-klip"><use href="#suv-bentuk"/></clipPath>
    <symbol id="suv-roda" viewBox="-70 -70 140 140" overflow="visible">
      <circle r="66" fill="#0B0A55"/>
      <circle r="58" fill="#17157F"/>
      <circle r="44" fill="url(#suv-velg)"/>
      <g fill="#14127A">
        <g id="suv-jari"><path d="M-5 -6 L-7 -40 Q0 -43 7 -40 L5 -6 Z"/></g>
        <use href="#suv-jari" transform="rotate(72)"/>
        <use href="#suv-jari" transform="rotate(144)"/>
        <use href="#suv-jari" transform="rotate(216)"/>
        <use href="#suv-jari" transform="rotate(288)"/>
      </g>
      <circle r="12" fill="#14127A"/>
      <circle r="5" fill="#FFF8E1"/>
    </symbol>
  </defs>

  <ellipse cx="400" cy="340" rx="372" ry="12" fill="#000" opacity=".30"/>

  <use href="#suv-bentuk" fill="url(#suv-badan)"/>
  <g clip-path="url(#suv-klip)">
    <rect x="0" y="262" width="800" height="50" fill="url(#suv-cladding)"/>
    <circle cx="200" cy="274" r="86" fill="#0B0A55"/>
    <circle cx="640" cy="274" r="86" fill="#0B0A55"/>
    <path d="M114 274 A86 86 0 0 1 286 274" fill="none" stroke="#2F2E9C" stroke-width="12"/>
    <path d="M554 274 A86 86 0 0 1 726 274" fill="none" stroke="#2F2E9C" stroke-width="12"/>
    <path d="M30 176 Q330 160 722 176" stroke="#14127A" stroke-width="3" fill="none" opacity=".35"/>
    <path d="M30 182 Q330 166 722 182" stroke="#fff" stroke-width="3" fill="none" opacity=".55"/>
    <path d="M104 152 L104 262 M278 152 L278 262 M526 152 L526 262" stroke="#14127A" stroke-width="2.5" opacity=".6"/>
    <rect x="690" y="290" width="90" height="16" rx="6" fill="#B9BCEB"/>
    <rect x="18" y="292" width="70" height="14" rx="6" fill="#B9BCEB"/>
  </g>
  <use href="#suv-bentuk" fill="none" stroke="#14127A" stroke-width="3.5" stroke-linejoin="round"/>

  <path d="M104 152 L116 102 Q120 92 134 92 L266 90 L270 152 Z" fill="url(#suv-kaca)" stroke="#14127A" stroke-width="3" stroke-linejoin="round"/>
  <path d="M288 90 L462 88 Q474 88 482 96 L556 152 L288 152 Z" fill="url(#suv-kaca)" stroke="#14127A" stroke-width="3" stroke-linejoin="round"/>
  <path d="M308 98 L376 97 L340 148 L306 148 Z" fill="#fff" opacity=".2"/>
  <path d="M138 100 L196 99 L172 148 L134 148 Z" fill="#fff" opacity=".16"/>
  <path d="M270 90 L288 90 L288 152 L270 152 Z" fill="#14127A"/>

  <path d="M112 54 L470 49" stroke="#B9BCEB" stroke-width="5" stroke-linecap="round"/>
  <path d="M140 54 L140 62 M270 52 L270 61 M400 50 L400 60" stroke="#B9BCEB" stroke-width="4" stroke-linecap="round"/>

  <rect x="132" y="166" width="30" height="7" rx="3.5" fill="#14127A"/>
  <rect x="302" y="166" width="34" height="7" rx="3.5" fill="#14127A"/>
  <path d="M566 156 L592 152 Q606 152 604 166 L578 170 Z" fill="#14127A"/>

  <path d="M708 178 Q752 184 768 208 L722 206 Z" fill="#FFE9A0" stroke="#14127A" stroke-width="3" stroke-linejoin="round"/>
  <path d="M716 196 L756 202" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
  <rect x="728" y="216" width="46" height="26" rx="7" fill="#14127A"/>
  <path d="M736 224 L766 224 M736 230 L766 230 M736 236 L766 236" stroke="#6F72D6" stroke-width="2" stroke-linecap="round"/>
  <circle cx="748" cy="270" r="7" fill="#FFE9A0" stroke="#14127A" stroke-width="2.5"/>

  <path d="M22 172 L36 170 L38 218 L20 218 Z" fill="#FF5A5F" stroke="#14127A" stroke-width="3" stroke-linejoin="round"/>
  <rect x="26" y="276" width="14" height="8" rx="3" fill="#FF5A5F"/>

  <use href="#suv-roda" x="134" y="208" width="132" height="132"/>
  <use href="#suv-roda" x="574" y="208" width="132" height="132"/>
</svg>
