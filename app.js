const MENU_DATA = [
  {
    id: "cafe-caliente",
    title: "Café",
    items: [
      { id: "ristretto", name: "Ristretto", price: 2 },
      { id: "espresso", name: "Espresso", price: 2 },
      { id: "lungo", name: "Lungo", price: 2 },
      { id: "guayoyo", name: "Guayoyo", price: 1.5 },
      { id: "americano", name: "Americano", price: 2 },
      { id: "macchiato", name: "Macchiato", price: 2.5 },
      { id: "latte", name: "Latte", price: 3 },
      { id: "latte-vainilla", name: "Latte vainilla", price: 3.5 },
      { id: "latte-macchiato", name: "Latte Macchiato", price: 3 },
      { id: "capuccino", name: "Capuccino", price: 3 },
      { id: "mocaccino", name: "Mocaccino", price: 3.5 },
      { id: "bombon", name: "Bombon", price: 5 },
      { id: "toddy", name: "Toddy", price: 4 },
    ],
  },
  {
    id: "cafe-frio",
    title: "Café Frío",
    items: [
      { id: "parchita-coffee", name: "Parchita coffee", price: 4 },
      { id: "orange-coffee", name: "Orange coffee", price: 4 },
      { id: "aerocano", name: "Aerocano", price: 4 },
      { id: "latte-vainilla-frio", name: "Latte vainilla frío", price: 5 },
      { id: "frapumoca", name: "Frapumoca", price: 4 },
      {
        id: "caramel-macchiato-frio",
        name: "Caramel Macchiato frío",
        price: 5,
      },
      { id: "frapucchino", name: "Frapucchino", price: 7 },
      { id: "frapucchino-samba", name: "Frapucchino de Samba", price: 8 },
      { id: "frapucchino-oreo", name: "Frapucchino de Oreo", price: 8 },
      { id: "toddy-frio", name: "Toddy frío", price: 6.5 },
    ],
  },
  {
    id: "infusiones",
    title: "Infusiones",
    items: [
      { id: "manzanilla", name: "Manzanilla", price: 1.5 },
      { id: "frutos-rojos", name: "Frutos Rojos", price: 1.5 },
      { id: "te-verde", name: "Té verde", price: 1.5 },
      { id: "te-negro", name: "Té Negro", price: 1.5 },
    ],
  },
  {
    id: "bebidas-frias",
    title: "Bebidas Frías",
    items: [
      { id: "jugo-parchita", name: "Jugo de parchita (Batido)", price: 5 },
      { id: "jugo-melon", name: "Jugo de melón (Batido)", price: 5 },
      { id: "jugo-fresa", name: "Jugo de fresa (Batido)", price: 5 },
      { id: "jugo-patilla", name: "Jugo de patilla (Batido)", price: 5 },
      { id: "jugo-lechosa", name: "Jugo de lechosa (Batido)", price: 5 },
      { id: "jugo-pina", name: "Jugo de piña (Batido)", price: 5 },
      { id: "limonada", name: "Limonada", price: 6 },
      { id: "merengada-pina", name: "Merengada de piña", price: 7 },
      { id: "merengada-fresa", name: "Merengada de fresa", price: 7 },
      { id: "merengada-melon", name: "Merengada de melón", price: 7 },
      { id: "merengada-lechosa", name: "Merengada de lechosa", price: 7 },
      { id: "merengada-samba", name: "Merengada de Samba", price: 8 },
      { id: "merengada-oreo", name: "Merengada de Oreo", price: 8 },
    ],
  },
  {
    id: "bubble-tea",
    title: "Bubble Tea",
    items: [
      { id: "bubble-tea", name: "Bubble tea", cn: "珍珠奶茶", price: 6 },
      {
        id: "bubble-tea-verde",
        name: "Bubble tea de té verde",
        cn: "柠檬清茶",
        price: 6,
      },
      { id: "boya-tea", name: "Boya tea", cn: "伯牙绝弦", price: 6 },
      { id: "guihua-tea", name: "Guihua tea", cn: "桂馥兰香", price: 6 },
      { id: "fusion-tea", name: "Fusion tea", cn: "烧仙草奶茶", price: 7 },
      {
        id: "super-fruta-tea",
        name: "Super fruta tea",
        cn: "超级水果茶",
        price: 7,
      },
      { id: "matcha", name: "Matcha", cn: "抹茶奶茶", price: 7 },
      {
        id: "fresa-tea-coco",
        name: "Fresa tea con coco",
        cn: "草莓椰椰",
        price: 7,
      },
      {
        id: "mango-tea-coco",
        name: "Mango tea con coco",
        cn: "芒果椰椰",
        price: 7,
      },
      {
        id: "yogurt-tea-fresa",
        name: "Yogurt tea con fresa",
        cn: "草莓益生菌",
        price: 7,
      },
      {
        id: "yogurt-tea-parchita",
        name: "Yogurt tea con parchita",
        cn: "百香果益生菌",
        price: 7,
      },
      { id: "uva-tea", name: "Uva tea", cn: "多肉葡萄", price: 7 },
      { id: "naranja-tea", name: "Naranja tea", cn: "满杯香橙", price: 7 },
      { id: "lemon-tea", name: "Lemon tea", cn: "柠檬茶", price: 4.5 },
      {
        id: "lemon-tea-parchita",
        name: "Lemon tea con parchita",
        cn: "百香柠檬茶",
        price: 5,
      },
    ],
  },
  {
    id: "desayunos",
    title: "Desayunos",
    items: [
      {
        id: "arepas",
        name: "Arepas",
        variants: [
          { label: "Carne Mechada", price: 3.5 },
          { label: "Pollo", price: 3.5 },
          { label: "Jamón y queso", price: 3 },
        ],
      },
      {
        id: "sandwich-deli",
        name: "Sandwich Deli",
        variants: [
          { label: "Con huevo", price: 4 },
          { label: "Con pollo", price: 5 },
        ],
      },
      {
        id: "empanada",
        name: "Empanada",
        variants: [
          { label: "Carne mechada", price: 3 },
          { label: "Pollo", price: 3 },
          { label: "Jamón y queso", price: 2.5 },
        ],
      },
    ],
  },
  {
    id: "entradas",
    title: "Entradas",
    items: [
      {
        id: "ensalada-cesar",
        name: "Ensalada César",
        variants: [
          { label: "Clásica", price: 8 },
          { label: "Con pollo", price: 9.5 },
        ],
      },
      { id: "tequenos", name: "Tequeños", price: 5 },
      { id: "tortilla", name: "Tortilla", price: 5 },
      { id: "club-house", name: "Club house", price: 9 },
      { id: "hamburguesa-crispi", name: "Hamburguesa Crispi", price: 8 },
      {
        id: "hamburguesa-cf",
        name: "Hamburguesa Coffee Factory",
        desc: "Lleva pan de molde de mantequilla con carne de 200gm, tocineta, queso amarillo, jamón y cebolla caramelizada.",
        price: 10,
      },
      { id: "hamburguesa-clasica", name: "Hamburguesa clásica", price: 7 },
      { id: "papas-fritas", name: "Papas fritas", price: 5 },
      { id: "nuggets", name: "Nuggets", price: 12 },
    ],
  },
  {
    id: "comida-china",
    title: "Comida China",
    items: [
      { id: "croquetas-pulpo", name: "Croquetas de pulpo", price: 14 },
      { id: "enrollado-pollo", name: "Enrollado de pollo", price: 8 },
      { id: "cajita-crocante", name: "Cajita crocante", price: 9.5 },
      { id: "cajita-mixta", name: "Cajita mixta", price: 9.5 },
      { id: "cajita-batata", name: "Cajita de batata", price: 5 },
      { id: "croquetas-curri", name: "Croquetas curri", price: 8 },
      { id: "maiz-guangdong", name: "Maíz de guangdong", price: 8 },
      { id: "liangban", name: "Liangban", price: 9.5 },
      { id: "liangban-pollo", name: "Liangban de pollo", price: 8.5 },
      { id: "sopa-wonton", name: "Sopa wonton", price: 8 },
      {
        id: "sopa-wonton-pescado",
        name: "Sopa wonton de pescado",
        desc: "Wonton de pescado, masa de pescado rellena de cerdo y sopa de vegetales.",
        price: 12,
      },
      {
        id: "sopa-pasta-carne",
        name: "Sopa de pasta con carne",
        desc: "Pasta de salsa blanca de res guisada y sopa con lechuga.",
        price: 10,
      },
      {
        id: "sopa-pasta",
        name: "Sopa de pasta",
        desc: "Pasta blanca gruesa con carne de cerdo y sopa de vegetales.",
        price: 10,
      },
      { id: "sopa-pasta-pato", name: "Sopa de pasta con pato", price: 12 },
      {
        id: "sopa-picante",
        name: "Sopa picante",
        desc: "Sopa de res al curry.",
        price: 12,
      },
      {
        id: "sopa-pasta-picante",
        name: "Sopa de pasta picante",
        desc: "Bowl de fideos picantes con cerdo, vegetales y huevo frito.",
        price: 12,
      },
      { id: "pasta-salsa-xo", name: "Pasta con salsa xo", price: 9.5 },
      {
        id: "ravioli-cerdo",
        name: "Ravioli relleno de carne/cerdo",
        desc: "Raviolis rellenos de carne de cerdo y cebollín.",
        variants: [
          { label: "Pequeño (P)", price: 8 },
          { label: "Grande (G)", price: 10 },
        ],
      },
      {
        id: "raviolis-maiz",
        name: "Raviolis de maíz",
        desc: "Dumplings rellenos de carne de cerdo con maíz y zanahoria.",
        price: 8,
      },
      {
        id: "pasta-salteada",
        name: "Pasta salteada",
        desc: "Fideos de arroz salteados con carne de res.",
        price: 10,
      },
      { id: "arroz-chino", name: "Arroz chino", price: 5 },
      {
        id: "pollo-broster",
        name: "Pollo broster",
        variants: [
          { label: "8 piezas", price: 10 },
          { label: "12 piezas", price: 13 },
        ],
      },
      { id: "cotufa-pollo", name: "Cotufa de pollo", price: 7 },
    ],
  },
];

/* Motivos vectoriales en sus posiciones laterales originales para escritorio (1440x900) */
const DESKTOP_MOTIFS = {
  coffeeBeans: `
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
  `,
  teaCup: `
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
  `,
  icedCoffee: `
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
  `,
  bubbleTeaCup: `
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
  `,
  bobaPearls: `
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
  `,
  empanadas: `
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
  `,
  burgerAndFries: `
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
  `,
  chineseFood: `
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
  `,
};

/* Motivos adaptados al encuadre vertical del teléfono (430x900) con mayor contraste */
const MOBILE_MOTIFS = {
  coffeeBeans: `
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
  `,
  teaCup: `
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
  `,
  teaCupTop: `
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
  `,
  icedCoffee: `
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
  `,
  bubbleTeaCup: `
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
  `,
  bobaPearls: `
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
  `,
  empanadas: `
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
  `,
  burgerAndFries: `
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
  `,
  chineseFood: `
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
  `,
};

const DESKTOP_BACKGROUNDS = {
  "cafe-caliente": DESKTOP_MOTIFS.coffeeBeans + DESKTOP_MOTIFS.teaCup,
  "cafe-frio": DESKTOP_MOTIFS.coffeeBeans + DESKTOP_MOTIFS.icedCoffee,
  infusiones: DESKTOP_MOTIFS.teaCup,
  "bebidas-frias": DESKTOP_MOTIFS.icedCoffee,
  "bubble-tea": DESKTOP_MOTIFS.bubbleTeaCup + DESKTOP_MOTIFS.bobaPearls,
  desayunos: DESKTOP_MOTIFS.empanadas,
  entradas: DESKTOP_MOTIFS.burgerAndFries,
  "comida-china": DESKTOP_MOTIFS.chineseFood,
};

const MOBILE_BACKGROUNDS = {
  "cafe-caliente": MOBILE_MOTIFS.coffeeBeans + MOBILE_MOTIFS.teaCup,
  "cafe-frio": MOBILE_MOTIFS.coffeeBeans + MOBILE_MOTIFS.icedCoffee,
  infusiones: MOBILE_MOTIFS.teaCupTop,
  "bebidas-frias": MOBILE_MOTIFS.icedCoffee,
  "bubble-tea": MOBILE_MOTIFS.bubbleTeaCup + MOBILE_MOTIFS.bobaPearls,
  desayunos: MOBILE_MOTIFS.empanadas,
  entradas: MOBILE_MOTIFS.burgerAndFries,
  "comida-china": MOBILE_MOTIFS.chineseFood,
};

let currentBgRenderKey = null;
let activeBgSlot = "A";

function isMobileViewport() {
  const w = Math.min(
    window.innerWidth || 9999,
    document.documentElement.clientWidth || 9999,
  );
  return w < 960;
}

function updateCategoryBackground(categoryId) {
  const mobile = isMobileViewport();
  const bgMap = mobile ? MOBILE_BACKGROUNDS : DESKTOP_BACKGROUNDS;
  const targetCat = bgMap[categoryId] ? categoryId : "cafe-caliente";
  document.body.dataset.category = targetCat;

  const renderKey = (mobile ? "m:" : "d:") + targetCat;
  if (currentBgRenderKey === renderKey) return;
  currentBgRenderKey = renderKey;

  const slotA = document.getElementById("bgSlotA");
  const slotB = document.getElementById("bgSlotB");
  if (!slotA || !slotB) return;

  const nextSlot = activeBgSlot === "A" ? slotB : slotA;
  const prevSlot = activeBgSlot === "A" ? slotA : slotB;
  const viewBox = mobile ? "0 0 430 900" : "0 0 1440 900";

  nextSlot.innerHTML = `
    <svg class="bg-art-scene" width="100%" height="100%" viewBox="${viewBox}" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
      ${bgMap[targetCat]}
    </svg>
  `;

  nextSlot.classList.add("active");
  prevSlot.classList.remove("active");
  activeBgSlot = activeBgSlot === "A" ? "B" : "A";
}

/* Sincroniza el fondo fijo con la sección visible mientras se baja por "Todo el menú" */
function syncScrollCategoryBackground() {
  if (activeCategory !== "all") {
    updateCategoryBackground(activeCategory);
    return;
  }

  const sections = Array.from(
    document.querySelectorAll("#menuContainer .menu-section"),
  );
  if (sections.length === 0) {
    updateCategoryBackground("cafe-caliente");
    return;
  }

  if (window.scrollY < 80) {
    updateCategoryBackground(sections[0].dataset.catId);
    return;
  }

  const atBottom =
    window.innerHeight + window.scrollY >=
    document.documentElement.scrollHeight - 40;
  if (atBottom) {
    updateCategoryBackground(sections[sections.length - 1].dataset.catId);
    return;
  }

  const triggerY = window.innerHeight * 0.38;
  let visibleCatId = sections[0].dataset.catId;

  for (const sec of sections) {
    const rect = sec.getBoundingClientRect();
    if (rect.top <= triggerY) {
      visibleCatId = sec.dataset.catId;
    } else {
      break;
    }
  }

  updateCategoryBackground(visibleCatId);
}

let scrollTicking = false;
window.addEventListener(
  "scroll",
  () => {
    if (!scrollTicking) {
      window.requestAnimationFrame(() => {
        syncScrollCategoryBackground();
        scrollTicking = false;
      });
      scrollTicking = true;
    }
  },
  { passive: true },
);

window.addEventListener(
  "resize",
  () => {
    syncScrollCategoryBackground();
  },
  { passive: true },
);

window.addEventListener("load", () => {
  syncScrollCategoryBackground();
});

let bcvRate = null;
let bcvSourceLabel = "Consultando API oficial...";
let bcvStatus = "loading";
let activeCategory = "all";
let searchQuery = "";
const selectedVariants = {};
const cart = new Map();

function formatUsd(val) {
  return "$" + Number(val).toFixed(2);
}

function formatBs(usdVal) {
  if (!bcvRate || bcvRate <= 0) return "Bs. --";
  const bs = usdVal * bcvRate;
  return (
    "Bs. " +
    bs.toLocaleString("es-VE", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    })
  );
}

function updateBcvBadgeUI() {
  const dot = document.getElementById("bcvDot");
  const rateText = document.getElementById("bcvRateText");
  const sourceText = document.getElementById("bcvSourceText");

  dot.className =
    "bcv-dot" +
    (bcvStatus === "online"
      ? " online"
      : bcvStatus === "manual"
        ? " manual"
        : "");

  if (bcvRate && bcvRate > 0) {
    rateText.textContent =
      "Tasa BCV: Bs. " +
      bcvRate.toLocaleString("es-VE", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
  } else {
    rateText.textContent = "Tasa BCV: Sin conexión";
  }
  sourceText.textContent = bcvSourceLabel;
}

async function fetchBcvRate() {
  bcvStatus = "loading";
  bcvSourceLabel = "Consultando API oficial...";
  updateBcvBadgeUI();

  const endpoints = [
    {
      url: "https://ve.dolarapi.com/v1/dolares/oficial",
      parse: (data) => ({
        rate: Number(data.promedio),
        date: data.fechaActualizacion
          ? new Date(data.fechaActualizacion).toLocaleDateString("es-VE")
          : "Hoy",
      }),
    },
    {
      url: "https://pydolarve.org/api/v1/dollar?page=bcv",
      parse: (data) => {
        const usd = data && data.monitors && data.monitors.usd;
        return usd
          ? { rate: Number(usd.price), date: usd.last_update || "BCV" }
          : null;
      },
    },
  ];

  for (const ep of endpoints) {
    try {
      const res = await fetch(ep.url, { cache: "no-store" });
      if (!res.ok) continue;
      const json = await res.json();
      const parsed = ep.parse(json);
      if (parsed && parsed.rate > 0) {
        bcvRate = parsed.rate;
        bcvStatus = "online";
        bcvSourceLabel = "Oficial BCV • " + parsed.date;
        localStorage.setItem("cf_last_bcv_rate", String(bcvRate));
        updateBcvBadgeUI();
        renderAll();
        return;
      }
    } catch (e) {}
  }

  const cached = Number(localStorage.getItem("cf_last_bcv_rate"));
  if (cached > 0) {
    bcvRate = cached;
    bcvStatus = "manual";
    bcvSourceLabel = "Última tasa guardada (toca ✎ para editar)";
  } else {
    bcvRate = null;
    bcvStatus = "error";
    bcvSourceLabel = "Toca ✎ para ingresar tasa manual";
  }
  updateBcvBadgeUI();
  renderAll();
}

function getCartKey(item, variantIndex) {
  return item.variants ? item.id + "__" + variantIndex : item.id;
}

function addItemToCart(item, variantIndex) {
  const key = getCartKey(item, variantIndex);
  const variant = item.variants ? item.variants[variantIndex] : null;
  const price = variant ? variant.price : item.price;

  if (cart.has(key)) {
    cart.get(key).qty += 1;
  } else {
    cart.set(key, {
      key,
      name: item.name,
      variantLabel: variant ? variant.label : null,
      price,
      qty: 1,
    });
  }
  renderAll();
}

function changeCartQty(key, delta) {
  if (!cart.has(key)) return;
  const entry = cart.get(key);
  entry.qty += delta;
  if (entry.qty <= 0) {
    cart.delete(key);
  }
  renderAll();
}

function clearCart() {
  cart.clear();
  renderAll();
}

function renderCategoriesNav() {
  const nav = document.getElementById("catNav");
  const allBtn = document.createElement("button");
  allBtn.className = "cat-pill" + (activeCategory === "all" ? " active" : "");
  allBtn.textContent = "Todo el menú";
  allBtn.onclick = () => {
    activeCategory = "all";
    renderAll();
  };

  nav.innerHTML = "";
  nav.appendChild(allBtn);

  MENU_DATA.forEach((cat) => {
    const btn = document.createElement("button");
    btn.className = "cat-pill" + (activeCategory === cat.id ? " active" : "");
    btn.textContent = cat.title;
    btn.onclick = () => {
      activeCategory = cat.id;
      renderAll();
    };
    nav.appendChild(btn);
  });
}

function renderMenu() {
  const container = document.getElementById("menuContainer");
  const summary = document.getElementById("filterSummary");
  const q = searchQuery.trim().toLowerCase();

  let visibleCount = 0;
  let html = "";

  MENU_DATA.forEach((cat) => {
    if (activeCategory !== "all" && activeCategory !== cat.id) return;

    const filteredItems = cat.items.filter((item) => {
      if (!q) return true;
      const inName = item.name.toLowerCase().includes(q);
      const inCn = item.cn && item.cn.toLowerCase().includes(q);
      const inDesc = item.desc && item.desc.toLowerCase().includes(q);
      const inVar =
        item.variants &&
        item.variants.some((v) => v.label.toLowerCase().includes(q));
      return inName || inCn || inDesc || inVar;
    });

    if (filteredItems.length === 0) return;
    visibleCount += filteredItems.length;

    html +=
      '<div class="menu-section" id="sec-' +
      cat.id +
      '" data-cat-id="' +
      cat.id +
      '">';
    html +=
      '<div class="section-header"><h2 class="section-title">' +
      cat.title +
      '</h2><div class="double-rule"></div></div>';
    html += '<div class="items-grid">';

    filteredItems.forEach((item) => {
      const vIdx = selectedVariants[item.id] || 0;
      const currentPrice = item.variants
        ? item.variants[vIdx].price
        : item.price;
      const key = getCartKey(item, vIdx);
      const inCartEntry = cart.get(key);
      const qty = inCartEntry ? inCartEntry.qty : 0;

      html += '<article class="item-card ' + (qty > 0 ? "in-cart" : "") + '">';
      html += "<div>";
      html += '<div class="item-top">';
      html += '<div><div class="item-name">' + item.name + "</div>";
      if (item.cn) html += '<span class="item-cn">' + item.cn + "</span>";
      if (item.desc) html += '<p class="item-desc">' + item.desc + "</p>";
      html += "</div>";
      html +=
        '<div class="price-block"><span class="price-usd">' +
        formatUsd(currentPrice) +
        '</span><span class="price-bs">' +
        formatBs(currentPrice) +
        "</span></div>";
      html += "</div>";

      if (item.variants) {
        html += '<div class="variants-row">';
        item.variants.forEach((v, idx) => {
          html +=
            '<button class="variant-chip ' +
            (idx === vIdx ? "selected" : "") +
            '" data-action="variant" data-item="' +
            item.id +
            '" data-vidx="' +
            idx +
            '">' +
            v.label +
            " • " +
            formatUsd(v.price) +
            "</button>";
        });
        html += "</div>";
      }
      html += "</div>";

      html += '<div class="item-actions">';
      if (qty > 0) {
        html +=
          '<span class="item-subtotal-hint">Subtotal: ' +
          formatUsd(currentPrice * qty) +
          "</span>";
        html += '<div class="qty-stepper">';
        html +=
          '<button class="qty-btn minus" data-action="dec" data-key="' +
          key +
          '">−</button>';
        html += '<span class="qty-val">' + qty + "</span>";
        html +=
          '<button class="qty-btn" data-action="inc" data-key="' +
          key +
          '">+</button>';
        html += "</div>";
      } else {
        html +=
          '<span class="item-subtotal-hint">' +
          (item.variants ? item.variants[vIdx].label : "Por unidad") +
          "</span>";
        html +=
          '<button class="add-btn" data-action="add" data-item="' +
          item.id +
          '" data-vidx="' +
          vIdx +
          '">+ Agregar</button>';
      }
      html += "</div></article>";
    });

    html += "</div></div>";
  });

  if (visibleCount === 0) {
    const safeQuery = searchQuery
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
    container.innerHTML =
      '<div class="empty-search-msg">No se encontraron platillos con "<strong>' +
      safeQuery +
      '</strong>".</div>';
  } else {
    container.innerHTML = html;
  }

  summary.textContent = q
    ? "Mostrando " + visibleCount + " resultado(s)"
    : activeCategory === "all"
      ? "Mostrando todo el menú (" + visibleCount + " platillos)"
      : "Categoría filtrada (" + visibleCount + " platillos)";

  // Agrega un contador discreto en cada encabezado de categoría visible
  container.querySelectorAll(".menu-section").forEach((sec) => {
    const header = sec.querySelector(".section-header");
    const count = sec.querySelectorAll(".item-card").length;
    if (header && count > 0) {
      const badge = document.createElement("span");
      badge.className = "section-count";
      badge.textContent = count + (count === 1 ? " opción" : " opciones");
      header.appendChild(badge);
    }
  });

  syncScrollCategoryBackground();
}

function buildCartHTML() {
  if (cart.size === 0) {
    return '<div class="cart-empty">Aún no has seleccionado platillos.<br>Pulsa <strong>+ Agregar</strong> en cualquier opción del menú para calcular el total en USD y Bolívares.</div>';
  }

  let totalUsd = 0;
  let html = '<div class="cart-list">';

  cart.forEach((entry) => {
    const subUsd = entry.price * entry.qty;
    totalUsd += subUsd;
    html += '<div class="cart-row">';
    html +=
      '<div class="cart-row-info"><div class="cart-row-name">' +
      entry.name +
      "</div>";
    html +=
      '<div class="cart-row-meta">' +
      (entry.variantLabel ? entry.variantLabel + " • " : "") +
      formatUsd(entry.price) +
      " c/u</div></div>";
    html += '<div class="qty-stepper">';
    html +=
      '<button class="qty-btn minus" data-action="dec" data-key="' +
      entry.key +
      '">−</button>';
    html += '<span class="qty-val">' + entry.qty + "</span>";
    html +=
      '<button class="qty-btn" data-action="inc" data-key="' +
      entry.key +
      '">+</button>';
    html += "</div>";
    html +=
      '<div class="cart-row-prices"><div class="cart-row-usd">' +
      formatUsd(subUsd) +
      '</div><div class="cart-row-bs">' +
      formatBs(subUsd) +
      "</div></div>";
    html += "</div>";
  });

  html += "</div>";
  html += '<div class="totals-box">';
  html +=
    '<div class="total-line main-usd"><span>Total USD</span><span>' +
    formatUsd(totalUsd) +
    "</span></div>";
  html +=
    '<div class="total-line main-bs"><span>Total Bolívares</span><span>' +
    formatBs(totalUsd) +
    "</span></div>";
  html +=
    '<div class="total-rate-note">' +
    (bcvRate
      ? "Calculado a tasa Bs. " +
        bcvRate.toLocaleString("es-VE", {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2,
        }) +
        " / USD"
      : "Configura una tasa BCV para ver el total en Bs.") +
    "</div>";
  html += "</div>";
  return html;
}

function renderCart() {
  const cartHtml = buildCartHTML();
  document.getElementById("desktopCartContent").innerHTML = cartHtml;
  document.getElementById("mobileCartContent").innerHTML = cartHtml;

  const hasItems = cart.size > 0;
  document
    .getElementById("desktopClearBtn")
    .classList.toggle("is-hidden", !hasItems);
  document
    .getElementById("mobileClearBtn")
    .classList.toggle("is-hidden", !hasItems);

  let totalCount = 0;
  let totalUsd = 0;
  cart.forEach((entry) => {
    totalCount += entry.qty;
    totalUsd += entry.price * entry.qty;
  });

  document.getElementById("mobileCountBadge").textContent = totalCount;
  document.getElementById("mobileTotalUsd").textContent = formatUsd(totalUsd);
  document.getElementById("mobileTotalBs").textContent = formatBs(totalUsd);
  document.getElementById("mobileBarHint").textContent =
    totalCount > 0
      ? totalCount + " artículo(s) • Toca para ver desglose"
      : "Toca los platos para sumar";

  const desktopCountEl = document.getElementById("desktopCartCount");
  const mobileModalCountEl = document.getElementById("mobileModalCartCount");
  const countLabel = totalCount + (totalCount === 1 ? " ítem" : " ítems");

  if (desktopCountEl) {
    desktopCountEl.textContent = countLabel;
    desktopCountEl.classList.toggle("is-hidden", totalCount === 0);
  }
  if (mobileModalCountEl) {
    mobileModalCountEl.textContent = countLabel;
    mobileModalCountEl.classList.toggle("is-hidden", totalCount === 0);
  }
}

function renderAll() {
  renderCategoriesNav();
  renderMenu();
  renderCart();
}

function findItemById(id) {
  for (const cat of MENU_DATA) {
    const found = cat.items.find((i) => i.id === id);
    if (found) return found;
  }
  return null;
}

document.addEventListener("click", (e) => {
  const target = e.target.closest("[data-action]");
  if (!target) return;

  const action = target.dataset.action;
  if (action === "variant") {
    selectedVariants[target.dataset.item] = Number(target.dataset.vidx);
    renderMenu();
  } else if (action === "add") {
    const item = findItemById(target.dataset.item);
    if (item) addItemToCart(item, Number(target.dataset.vidx));
  } else if (action === "inc") {
    changeCartQty(target.dataset.key, 1);
  } else if (action === "dec") {
    changeCartQty(target.dataset.key, -1);
  }
});

const searchInput = document.getElementById("searchInput");
const clearSearchBtn = document.getElementById("clearSearchBtn");

searchInput.addEventListener("input", (e) => {
  searchQuery = e.target.value;
  clearSearchBtn.classList.toggle("visible", searchQuery.length > 0);
  renderMenu();
});

clearSearchBtn.addEventListener("click", () => {
  searchQuery = "";
  searchInput.value = "";
  clearSearchBtn.classList.remove("visible");
  renderMenu();
});

document.getElementById("desktopClearBtn").addEventListener("click", clearCart);
document.getElementById("mobileClearBtn").addEventListener("click", clearCart);

const cartModal = document.getElementById("cartModal");
document
  .getElementById("mobileBar")
  .addEventListener("click", () => cartModal.classList.add("open"));
document
  .getElementById("closeCartModalBtn")
  .addEventListener("click", () => cartModal.classList.remove("open"));
cartModal.addEventListener("click", (e) => {
  if (e.target === cartModal) cartModal.classList.remove("open");
});

// --- Configuración manual de tasa BCV ---
const rateModal = document.getElementById("rateModal");
const manualRateInput = document.getElementById("manualRateInput");
const bcvEditBtn = document.getElementById("bcvEditBtn");
const closeRateModalBtn = document.getElementById("closeRateModalBtn");
const saveManualRateBtn = document.getElementById("saveManualRateBtn");
const resetApiRateBtn = document.getElementById("resetApiRateBtn");

function openRateModal() {
  if (!rateModal || !manualRateInput) return;
  manualRateInput.value = bcvRate && bcvRate > 0 ? String(bcvRate) : "";
  rateModal.classList.add("open");
  manualRateInput.focus();
}

function closeRateModal() {
  if (rateModal) rateModal.classList.remove("open");
}

if (bcvEditBtn) bcvEditBtn.addEventListener("click", openRateModal);
if (closeRateModalBtn)
  closeRateModalBtn.addEventListener("click", closeRateModal);
if (rateModal) {
  rateModal.addEventListener("click", (e) => {
    if (e.target === rateModal) closeRateModal();
  });
}

if (saveManualRateBtn) {
  saveManualRateBtn.addEventListener("click", () => {
    const parsed = Number(String(manualRateInput.value).replace(",", "."));
    if (!Number.isFinite(parsed) || parsed <= 0) {
      manualRateInput.focus();
      return;
    }
    bcvRate = parsed;
    bcvStatus = "manual";
    bcvSourceLabel = "Tasa manual configurada";
    localStorage.setItem("cf_last_bcv_rate", String(bcvRate));
    updateBcvBadgeUI();
    renderAll();
    closeRateModal();
  });
}

if (resetApiRateBtn) {
  resetApiRateBtn.addEventListener("click", () => {
    closeRateModal();
    fetchBcvRate();
  });
}

renderAll();
fetchBcvRate();
