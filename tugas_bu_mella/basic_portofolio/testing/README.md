# Portfolio — Rahmatullah Sastra Ardiansyah (React, tanpa npm)

Versi ini pakai **React beneran**, tapi tanpa Node.js/npm/build tool sama sekali.
React & ReactDOM dimuat lewat CDN, dan semua komponen ditulis dengan
`React.createElement()` biasa (bukan JSX), jadi bisa langsung dibuka lewat
`index.html` — baik dengan cara dobel-klik di komputer, maupun setelah
di-upload ke Netlify/hosting statis manapun. Tidak perlu Babel, tidak perlu
build step.

## Cara pakai

1. Taruh foto kamu di `img/home.jpeg` dan `img/aboutme.jpeg`
2. Dobel-klik `index.html` — langsung terbuka dan berfungsi penuh
3. Untuk publish: upload seluruh folder ini ke Netlify (drag & drop di
   app.netlify.com/drop), Vercel, GitHub Pages, atau hosting statis lain

## Struktur file

```
index.html          ← memuat React/Tailwind/FontAwesome dari CDN + semua js/
css/
  style.css          ← animasi & token warna tambahan di luar Tailwind
js/
  data.js            ← SEMUA teks & data (nama, bio, skill, dll) — edit di sini
  SectionHeading.js  ← komponen kecil pembantu (judul section)
  Navbar.js          ← nav bergaya tab file
  Hero.js            ← panel "profile.json" + kartu foto home.jpeg
  About.js           ← "README.md" + foto aboutme.jpeg
  Skills.js          ← "skills.json"
  Education.js       ← "education.log"
  Experience.js      ← "experience.sh"
  Footer.js          ← "contact.env"
  App.js             ← merangkai semua komponen + render ke #root
img/
  home.jpeg          ← taruh foto kamu di sini
  aboutme.jpeg       ← taruh foto kamu di sini
```

## Kenapa tidak pakai JSX?

Karena JSX butuh Babel untuk diterjemahkan ke JavaScript biasa. Kalau
Babel-nya memuat file `.jsx` terpisah lewat atribut `src=`, browser akan
memblokirnya (error CORS) begitu file dibuka langsung lewat `file://`
(dobel-klik). Supaya beneran bisa dibuka langsung tanpa server dan tetap
filenya terpisah rapi, semua komponen ditulis pakai `React.createElement()`
polos — sedikit lebih panjang dari JSX, tapi 100% jalan di mana saja tanpa
build step apa pun.

## Ganti konten

Cukup edit `js/data.js` — semua teks (nama, sekolah, bio, kontak, skill,
riwayat pendidikan, pengalaman kerja, tautan sosial media) ada di sana.

## Ganti warna / font

Warna & font diatur di dua tempat:
- `index.html` bagian `tailwind.config` (warna dasar seperti `keyword`, `string`, `func`, `tag`, `paper`, `ink`, dan `fontFamily`)
- `css/style.css` (animasi, grid tekstur, dsb — beberapa warna di sini ditulis manual sebagai hex karena CSS murni, bukan Tailwind)
