<?php
/**
 * Motivos vectoriales por categoría (extraídos de la app original).
 * Devuelve los SVG y la combinación que corresponde a cada categoría.
 */

return [
    'motifs' => [
        'desktop' => [
        'coffeeBeans' => <<<'DESKTOP_SVG'
<g fill="#A8784C" opacity="0.50">
      <g transform="translate(85, 430) rotate(-32)">
        <ellipse cx="0" cy="0" rx="58" ry="86"/>
        <path d="M-4 -80 C-22 -28, 22 28, 4 80" stroke="#F5F1E7" stroke-width="7.5" fill="none" stroke-linecap="round"/>
      </g>
      <g transform="translate(-10, 325) rotate(28)">
        <ellipse cx="0" cy="0" rx="46" ry="68"/>
        <path d="M-3 -62 C-16 -20, 16 20, 3 62" stroke="#F5F1E7" stroke-width="6.5" fill="none" stroke-linecap="round"/>
      </g>
      <g transform="translate(135, 295) rotate(38)">
        <ellipse cx="0" cy="0" rx="28" ry="42"/>
        <path d="M-2 -38 C-10 -12, 10 12, 2 38" stroke="#F5F1E7" stroke-width="4.5" fill="none" stroke-linecap="round"/>
      </g>
    </g>
DESKTOP_SVG,
        'teaCup' => <<<'DESKTOP_SVG'
<g transform="translate(1155, 195)" opacity="0.50">
      <path d="M25 -15 C45 -45, 95 -40, 125 -85 C105 -45, 65 -35, 45 -10 Z" fill="#A8784C"/>
      <path d="M55 -10 C75 -32, 115 -28, 140 -62 C122 -30, 88 -24, 68 -5 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="92" rx="108" ry="20" fill="#A8784C"/>
      <ellipse cx="35" cy="89" rx="76" ry="11" fill="#F5F1E7"/>
      <path d="M-42 12 L112 12 C106 62, 82 88, 35 88 C-12 88, -36 62, -42 12 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="12" rx="77" ry="13" fill="#8F6038"/>
      <ellipse cx="35" cy="12" rx="64" ry="8" fill="#F5F1E7"/>
      <path d="M106 26 C142 22, 146 66, 96 68" stroke="#A8784C" stroke-width="11" fill="none" stroke-linecap="round"/>
      <path d="M-12 34 L42 34 M-6 46 L52 46 M2 58 L46 58" stroke="#F5F1E7" stroke-width="3.5" stroke-linecap="round"/>
    </g>
DESKTOP_SVG,
        'icedCoffee' => <<<'DESKTOP_SVG'
<g transform="translate(1165, 605) rotate(18)" opacity="0.48">
      <rect x="64" y="-75" width="14" height="85" rx="4" fill="#996B42"/>
      <ellipse cx="62" cy="12" rx="74" ry="16" fill="none" stroke="#8C5E36" stroke-width="6.5"/>
      <ellipse cx="62" cy="4" rx="64" ry="12" fill="none" stroke="#8C5E36" stroke-width="5.5"/>
      <path d="M-4 18 L128 18 L108 215 C106 228, 92 234, 62 234 C32 234, 18 228, 16 215 Z" fill="#B28154" stroke="#8C5E36" stroke-width="5.5"/>
      <rect x="18" y="45" width="34" height="32" rx="6" transform="rotate(-12 35 61)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="66" y="54" width="36" height="32" rx="6" transform="rotate(15 84 70)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="38" y="96" width="36" height="34" rx="6" transform="rotate(8 56 113)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="16" y="142" width="32" height="30" rx="6" transform="rotate(-18 32 157)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="64" y="146" width="34" height="32" rx="6" transform="rotate(14 81 162)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
    </g>
DESKTOP_SVG,
        'bubbleTeaCup' => <<<'DESKTOP_SVG'
<g transform="translate(95, 595) rotate(24)" opacity="0.52">
      <rect x="115" y="-95" width="26" height="125" rx="4" fill="#C4813D"/>
      <path d="M0 24 L190 24 L158 310 C155 326, 136 334, 95 334 C54 334, 35 326, 32 310 Z" fill="#F5F1E7" stroke="#877D72" stroke-width="9.5"/>
      <path d="M13 54 L177 54 L149 302 C147 314, 130 320, 95 320 C60 320, 43 314, 41 302 Z" fill="#D6B97E"/>
      <rect x="-12" y="4" width="214" height="22" rx="11" fill="#F5F1E7" stroke="#877D72" stroke-width="9.5"/>
      <circle cx="58" cy="235" r="12" fill="#543A2E"/>
      <circle cx="94" cy="246" r="12" fill="#543A2E"/>
      <circle cx="132" cy="238" r="12" fill="#543A2E"/>
      <circle cx="72" cy="272" r="12" fill="#543A2E"/>
      <circle cx="112" cy="275" r="12" fill="#543A2E"/>
      <circle cx="56" cy="300" r="11" fill="#543A2E"/>
      <circle cx="92" cy="304" r="12" fill="#543A2E"/>
      <circle cx="128" cy="300" r="11" fill="#543A2E"/>
    </g>
DESKTOP_SVG,
        'bobaPearls' => <<<'DESKTOP_SVG'
<g transform="translate(1030, 740)" opacity="0.50">
      <circle cx="135" cy="35" r="68" fill="#543A2E"/>
      <path d="M98 15 C106 2, 126 -4, 136 4 C124 14, 112 22, 98 15 Z" fill="#F5F1E7"/>
      <circle cx="92" cy="28" r="7" fill="#F5F1E7"/>
      <circle cx="265" cy="75" r="72" fill="#543A2E"/>
      <path d="M225 52 C234 38, 254 32, 265 40 C252 50, 240 58, 225 52 Z" fill="#F5F1E7"/>
      <circle cx="35" cy="115" r="72" fill="#543A2E"/>
      <path d="M-8 92 C2 76, 24 68, 36 78 C22 90, 8 100, -8 92 Z" fill="#F5F1E7"/>
      <circle cx="-14" cy="108" r="8" fill="#F5F1E7"/>
      <circle cx="205" cy="145" r="76" fill="#543A2E"/>
      <path d="M162 122 C172 106, 194 98, 206 108 C192 120, 178 130, 162 122 Z" fill="#F5F1E7"/>
      <circle cx="155" cy="138" r="8" fill="#F5F1E7"/>
      <circle cx="105" cy="155" r="82" fill="#543A2E"/>
      <path d="M58 130 C70 112, 94 104, 108 116 C92 128, 76 138, 58 130 Z" fill="#F5F1E7"/>
      <circle cx="52" cy="148" r="8" fill="#F5F1E7"/>
    </g>
DESKTOP_SVG,
        'empanadas' => <<<'DESKTOP_SVG'
<g opacity="0.52">
      <g transform="translate(80, 275) rotate(-52)">
        <path d="M-95 0 C-95 -62, 95 -62, 95 0 Z" fill="#B5895E"/>
        <path d="M-85 -4 C-85 -48, 85 -48, 85 -4" stroke="#855D38" stroke-width="3.5" stroke-dasharray="6 10" fill="none"/>
        <ellipse cx="-25" cy="-22" rx="8" ry="4" fill="#996F47"/>
        <ellipse cx="22" cy="-18" rx="10" ry="5" fill="#996F47"/>
      </g>
      <g transform="translate(105, 425) rotate(-65)">
        <path d="M-88 0 C-88 -58, 88 -58, 88 0 Z" fill="#B5895E"/>
        <path d="M-78 -4 C-78 -44, 78 -44, 78 -4" stroke="#855D38" stroke-width="3.5" stroke-dasharray="6 10" fill="none"/>
        <ellipse cx="10" cy="-20" rx="9" ry="4" fill="#996F47"/>
      </g>
    </g>
DESKTOP_SVG,
        'burgerAndFries' => <<<'DESKTOP_SVG'
<g opacity="0.50">
      <g transform="translate(1155, 345)">
        <path d="M-125 0 C-125 -82, 125 -82, 125 0 Z" fill="none" stroke="#AB7B4E" stroke-width="11.5" stroke-linejoin="round"/>
        <ellipse cx="-45" cy="-35" rx="6" ry="3.5" transform="rotate(-20 -45 -35)" fill="#AB7B4E"/>
        <ellipse cx="0" cy="-45" rx="6" ry="3.5" fill="#AB7B4E"/>
        <ellipse cx="48" cy="-32" rx="6" ry="3.5" transform="rotate(20 48 -32)" fill="#AB7B4E"/>
        <path d="M-135 20 Q-100 6 -65 20 T5 20 T75 20 T135 20" fill="none" stroke="#AB7B4E" stroke-width="10.5" stroke-linecap="round"/>
        <rect x="-128" y="36" width="256" height="24" rx="12" fill="none" stroke="#AB7B4E" stroke-width="10.5"/>
        <path d="M-118 74 L118 74 C118 98, -118 98, -118 74 Z" fill="none" stroke="#AB7B4E" stroke-width="11.5" stroke-linejoin="round"/>
      </g>
      <g transform="translate(1220, 745) rotate(-14)">
        <rect x="-55" y="-95" width="16" height="110" rx="5" transform="rotate(-14 -47 -40)" fill="#CBA973"/>
        <rect x="-32" y="-110" width="16" height="120" rx="5" transform="rotate(-6 -24 -50)" fill="#B8925C"/>
        <rect x="-8" y="-118" width="16" height="125" rx="5" fill="#D4B480"/>
        <rect x="16" y="-108" width="16" height="120" rx="5" transform="rotate(7 24 -48)" fill="#B8925C"/>
        <rect x="40" y="-92" width="16" height="105" rx="5" transform="rotate(15 48 -40)" fill="#CBA973"/>
        <path d="M-74 -22 C-28 -6, 28 -6, 74 -22 L56 125 L-56 125 Z" fill="#856142"/>
      </g>
    </g>
DESKTOP_SVG,
        'chineseFood' => <<<'DESKTOP_SVG'
<g opacity="0.50">
      <g transform="translate(185, 735)">
        <polygon points="-240,-135 -232,-147 215,125 211,131" fill="#B08358"/>
        <polygon points="-240,-135 -232,-147 -135,-88 -142,-77" fill="#825B38"/>
        <polygon points="-165,-165 -153,-173 145,185 139,189" fill="#B08358"/>
        <polygon points="-165,-165 -153,-173 -82,-88 -93,-80" fill="#825B38"/>
      </g>
      <g transform="translate(1185, 755) rotate(-12)">
        <rect x="10" y="-135" width="12" height="145" rx="3" transform="rotate(-6 16 -60)" fill="#543A2E"/>
        <rect x="34" y="-130" width="12" height="145" rx="3" transform="rotate(4 40 -60)" fill="#543A2E"/>
        <polygon points="-75,-20 75,-20 55,145 -55,145" fill="#A37449"/>
        <polygon points="-75,-20 -115,18 -68,58 -55,145" fill="#B88A5E"/>
        <polygon points="75,-20 115,18 68,58 55,145" fill="#8F623A"/>
        <path d="M-66 42 C-92 78, 12 108, 66 56" fill="none" stroke="#543A2E" stroke-width="6.5" stroke-linecap="round"/>
      </g>
    </g>
DESKTOP_SVG,
        ],
        'mobile' => [
        'coffeeBeans' => <<<'MOBILE_SVG'
<g fill="#A8784C" opacity="0.68" transform="translate(55, 290) scale(0.76)">
      <g transform="translate(0, 75) rotate(-32)">
        <ellipse cx="0" cy="0" rx="58" ry="86"/>
        <path d="M-4 -80 C-22 -28, 22 28, 4 80" stroke="#F5F1E7" stroke-width="7.5" fill="none" stroke-linecap="round"/>
      </g>
      <g transform="translate(-55, -25) rotate(28)">
        <ellipse cx="0" cy="0" rx="46" ry="68"/>
        <path d="M-3 -62 C-16 -20, 16 20, 3 62" stroke="#F5F1E7" stroke-width="6.5" fill="none" stroke-linecap="round"/>
      </g>
      <g transform="translate(55, -50) rotate(38)">
        <ellipse cx="0" cy="0" rx="28" ry="42"/>
        <path d="M-2 -38 C-10 -12, 10 12, 2 38" stroke="#F5F1E7" stroke-width="4.5" fill="none" stroke-linecap="round"/>
      </g>
    </g>
MOBILE_SVG,
        'teaCup' => <<<'MOBILE_SVG'
<g transform="translate(300, 645) scale(0.80)" opacity="0.68">
      <path d="M25 -15 C45 -45, 95 -40, 125 -85 C105 -45, 65 -35, 45 -10 Z" fill="#A8784C"/>
      <path d="M55 -10 C75 -32, 115 -28, 140 -62 C122 -30, 88 -24, 68 -5 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="92" rx="108" ry="20" fill="#A8784C"/>
      <ellipse cx="35" cy="89" rx="76" ry="11" fill="#F5F1E7"/>
      <path d="M-42 12 L112 12 C106 62, 82 88, 35 88 C-12 88, -36 62, -42 12 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="12" rx="77" ry="13" fill="#8F6038"/>
      <ellipse cx="35" cy="12" rx="64" ry="8" fill="#F5F1E7"/>
      <path d="M106 26 C142 22, 146 66, 96 68" stroke="#A8784C" stroke-width="11" fill="none" stroke-linecap="round"/>
      <path d="M-12 34 L42 34 M-6 46 L52 46 M2 58 L46 58" stroke="#F5F1E7" stroke-width="3.5" stroke-linecap="round"/>
    </g>
MOBILE_SVG,
        'teaCupTop' => <<<'MOBILE_SVG'
<g transform="translate(300, 265) scale(0.82)" opacity="0.68">
      <path d="M25 -15 C45 -45, 95 -40, 125 -85 C105 -45, 65 -35, 45 -10 Z" fill="#A8784C"/>
      <path d="M55 -10 C75 -32, 115 -28, 140 -62 C122 -30, 88 -24, 68 -5 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="92" rx="108" ry="20" fill="#A8784C"/>
      <ellipse cx="35" cy="89" rx="76" ry="11" fill="#F5F1E7"/>
      <path d="M-42 12 L112 12 C106 62, 82 88, 35 88 C-12 88, -36 62, -42 12 Z" fill="#A8784C"/>
      <ellipse cx="35" cy="12" rx="77" ry="13" fill="#8F6038"/>
      <ellipse cx="35" cy="12" rx="64" ry="8" fill="#F5F1E7"/>
      <path d="M106 26 C142 22, 146 66, 96 68" stroke="#A8784C" stroke-width="11" fill="none" stroke-linecap="round"/>
      <path d="M-12 34 L42 34 M-6 46 L52 46 M2 58 L46 58" stroke="#F5F1E7" stroke-width="3.5" stroke-linecap="round"/>
    </g>
MOBILE_SVG,
        'icedCoffee' => <<<'MOBILE_SVG'
<g transform="translate(305, 560) rotate(16) scale(0.82)" opacity="0.66">
      <rect x="64" y="-75" width="14" height="85" rx="4" fill="#996B42"/>
      <ellipse cx="62" cy="12" rx="74" ry="16" fill="none" stroke="#8C5E36" stroke-width="6.5"/>
      <ellipse cx="62" cy="4" rx="64" ry="12" fill="none" stroke="#8C5E36" stroke-width="5.5"/>
      <path d="M-4 18 L128 18 L108 215 C106 228, 92 234, 62 234 C32 234, 18 228, 16 215 Z" fill="#B28154" stroke="#8C5E36" stroke-width="5.5"/>
      <rect x="18" y="45" width="34" height="32" rx="6" transform="rotate(-12 35 61)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="66" y="54" width="36" height="32" rx="6" transform="rotate(15 84 70)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="38" y="96" width="36" height="34" rx="6" transform="rotate(8 56 113)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="16" y="142" width="32" height="30" rx="6" transform="rotate(-18 32 157)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
      <rect x="64" y="146" width="34" height="32" rx="6" transform="rotate(14 81 162)" fill="#9C6D43" stroke="#7D512B" stroke-width="3.5"/>
    </g>
MOBILE_SVG,
        'bubbleTeaCup' => <<<'MOBILE_SVG'
<g transform="translate(30, 515) rotate(18) scale(0.65)" opacity="0.68">
      <rect x="115" y="-95" width="26" height="125" rx="4" fill="#C4813D"/>
      <path d="M0 24 L190 24 L158 310 C155 326, 136 334, 95 334 C54 334, 35 326, 32 310 Z" fill="#F5F1E7" stroke="#877D72" stroke-width="9.5"/>
      <path d="M13 54 L177 54 L149 302 C147 314, 130 320, 95 320 C60 320, 43 314, 41 302 Z" fill="#D6B97E"/>
      <rect x="-12" y="4" width="214" height="22" rx="11" fill="#F5F1E7" stroke="#877D72" stroke-width="9.5"/>
      <circle cx="58" cy="235" r="12" fill="#543A2E"/>
      <circle cx="94" cy="246" r="12" fill="#543A2E"/>
      <circle cx="132" cy="238" r="12" fill="#543A2E"/>
      <circle cx="72" cy="272" r="12" fill="#543A2E"/>
      <circle cx="112" cy="275" r="12" fill="#543A2E"/>
      <circle cx="56" cy="300" r="11" fill="#543A2E"/>
      <circle cx="92" cy="304" r="12" fill="#543A2E"/>
      <circle cx="128" cy="300" r="11" fill="#543A2E"/>
    </g>
MOBILE_SVG,
        'bobaPearls' => <<<'MOBILE_SVG'
<g transform="translate(230, 645) scale(0.65)" opacity="0.68">
      <circle cx="135" cy="35" r="68" fill="#543A2E"/>
      <path d="M98 15 C106 2, 126 -4, 136 4 C124 14, 112 22, 98 15 Z" fill="#F5F1E7"/>
      <circle cx="92" cy="28" r="7" fill="#F5F1E7"/>
      <circle cx="265" cy="75" r="72" fill="#543A2E"/>
      <path d="M225 52 C234 38, 254 32, 265 40 C252 50, 240 58, 225 52 Z" fill="#F5F1E7"/>
      <circle cx="35" cy="115" r="72" fill="#543A2E"/>
      <path d="M-8 92 C2 76, 24 68, 36 78 C22 90, 8 100, -8 92 Z" fill="#F5F1E7"/>
      <circle cx="-14" cy="108" r="8" fill="#F5F1E7"/>
      <circle cx="205" cy="145" r="76" fill="#543A2E"/>
      <path d="M162 122 C172 106, 194 98, 206 108 C192 120, 178 130, 162 122 Z" fill="#F5F1E7"/>
      <circle cx="155" cy="138" r="8" fill="#F5F1E7"/>
      <circle cx="105" cy="155" r="82" fill="#543A2E"/>
      <path d="M58 130 C70 112, 94 104, 108 116 C92 128, 76 138, 58 130 Z" fill="#F5F1E7"/>
      <circle cx="52" cy="148" r="8" fill="#F5F1E7"/>
    </g>
MOBILE_SVG,
        'empanadas' => <<<'MOBILE_SVG'
<g opacity="0.68">
      <g transform="translate(55, 280) rotate(-52) scale(0.82)">
        <path d="M-95 0 C-95 -62, 95 -62, 95 0 Z" fill="#B5895E"/>
        <path d="M-85 -4 C-85 -48, 85 -48, 85 -4" stroke="#855D38" stroke-width="3.5" stroke-dasharray="6 10" fill="none"/>
        <ellipse cx="-25" cy="-22" rx="8" ry="4" fill="#996F47"/>
        <ellipse cx="22" cy="-18" rx="10" ry="5" fill="#996F47"/>
      </g>
      <g transform="translate(72, 415) rotate(-65) scale(0.82)">
        <path d="M-88 0 C-88 -58, 88 -58, 88 0 Z" fill="#B5895E"/>
        <path d="M-78 -4 C-78 -44, 78 -44, 78 -4" stroke="#855D38" stroke-width="3.5" stroke-dasharray="6 10" fill="none"/>
        <ellipse cx="10" cy="-20" rx="9" ry="4" fill="#996F47"/>
      </g>
    </g>
MOBILE_SVG,
        'burgerAndFries' => <<<'MOBILE_SVG'
<g opacity="0.68">
      <g transform="translate(320, 265) scale(0.75)">
        <path d="M-125 0 C-125 -82, 125 -82, 125 0 Z" fill="none" stroke="#AB7B4E" stroke-width="11.5" stroke-linejoin="round"/>
        <ellipse cx="-45" cy="-35" rx="6" ry="3.5" transform="rotate(-20 -45 -35)" fill="#AB7B4E"/>
        <ellipse cx="0" cy="-45" rx="6" ry="3.5" fill="#AB7B4E"/>
        <ellipse cx="48" cy="-32" rx="6" ry="3.5" transform="rotate(20 48 -32)" fill="#AB7B4E"/>
        <path d="M-135 20 Q-100 6 -65 20 T5 20 T75 20 T135 20" fill="none" stroke="#AB7B4E" stroke-width="10.5" stroke-linecap="round"/>
        <rect x="-128" y="36" width="256" height="24" rx="12" fill="none" stroke="#AB7B4E" stroke-width="10.5"/>
        <path d="M-118 74 L118 74 C118 98, -118 98, -118 74 Z" fill="none" stroke="#AB7B4E" stroke-width="11.5" stroke-linejoin="round"/>
      </g>
      <g transform="translate(340, 645) rotate(-14) scale(0.80)">
        <rect x="-55" y="-95" width="16" height="110" rx="5" transform="rotate(-14 -47 -40)" fill="#CBA973"/>
        <rect x="-32" y="-110" width="16" height="120" rx="5" transform="rotate(-6 -24 -50)" fill="#B8925C"/>
        <rect x="-8" y="-118" width="16" height="125" rx="5" fill="#D4B480"/>
        <rect x="16" y="-108" width="16" height="120" rx="5" transform="rotate(7 24 -48)" fill="#B8925C"/>
        <rect x="40" y="-92" width="16" height="105" rx="5" transform="rotate(15 48 -40)" fill="#CBA973"/>
        <path d="M-74 -22 C-28 -6, 28 -6, 74 -22 L56 125 L-56 125 Z" fill="#856142"/>
      </g>
    </g>
MOBILE_SVG,
        'chineseFood' => <<<'MOBILE_SVG'
<g opacity="0.68">
      <g transform="translate(95, 625) scale(0.66)">
        <polygon points="-240,-135 -232,-147 215,125 211,131" fill="#B08358"/>
        <polygon points="-240,-135 -232,-147 -135,-88 -142,-77" fill="#825B38"/>
        <polygon points="-165,-165 -153,-173 145,185 139,189" fill="#B08358"/>
        <polygon points="-165,-165 -153,-173 -82,-88 -93,-80" fill="#825B38"/>
      </g>
      <g transform="translate(335, 650) rotate(-12) scale(0.76)">
        <rect x="10" y="-135" width="12" height="145" rx="3" transform="rotate(-6 16 -60)" fill="#543A2E"/>
        <rect x="34" y="-130" width="12" height="145" rx="3" transform="rotate(4 40 -60)" fill="#543A2E"/>
        <polygon points="-75,-20 75,-20 55,145 -55,145" fill="#A37449"/>
        <polygon points="-75,-20 -115,18 -68,58 -55,145" fill="#B88A5E"/>
        <polygon points="75,-20 115,18 68,58 55,145" fill="#8F623A"/>
        <path d="M-66 42 C-92 78, 12 108, 66 56" fill="none" stroke="#543A2E" stroke-width="6.5" stroke-linecap="round"/>
      </g>
    </g>
MOBILE_SVG,
        ],
    ],
    'backgrounds' => [
        'desktop' => [
        'cafe-caliente' => ['coffeeBeans', 'teaCup'],
        'cafe-frio' => ['coffeeBeans', 'icedCoffee'],
        'infusiones' => ['teaCup'],
        'bebidas-frias' => ['icedCoffee'],
        'bubble-tea' => ['bubbleTeaCup', 'bobaPearls'],
        'desayunos' => ['empanadas'],
        'entradas' => ['burgerAndFries'],
        'comida-china' => ['chineseFood'],
        ],
        'mobile' => [
        'cafe-caliente' => ['coffeeBeans', 'teaCup'],
        'cafe-frio' => ['coffeeBeans', 'icedCoffee'],
        'infusiones' => ['teaCupTop'],
        'bebidas-frias' => ['icedCoffee'],
        'bubble-tea' => ['bubbleTeaCup', 'bobaPearls'],
        'desayunos' => ['empanadas'],
        'entradas' => ['burgerAndFries'],
        'comida-china' => ['chineseFood'],
        ],
    ],
];
