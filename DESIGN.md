# DESIGN.md — Website Arafaire Employment Agency (Laravel + PHP)

Panduan design system untuk membangun website agar tampil sama dengan Company Profile PDF (PJB/LPA/2026/159).
Konsep: **Homey (hangat), Ceria (segar), Trusted (profesional & terpercaya)**.

---

## 1. Stack & Struktur

- Laravel (Blade template) + PHP
- CSS: Tailwind CSS (disarankan) atau plain CSS dengan CSS variables (tersedia di bawah)
- Font: Google Fonts
- Struktur view:

```
resources/views/
├── layouts/app.blade.php
├── components/
│   ├── navbar.blade.php
│   ├── footer.blade.php
│   ├── section-title.blade.php
│   ├── service-card.blade.php
│   ├── step-card.blade.php
│   ├── value-card.blade.php
│   └── hex-image.blade.php
├── home.blade.php          (one-page: semua section)
└── partials/
    ├── hero.blade.php
    ├── about.blade.php
    ├── vision-mission.blade.php
    ├── services.blade.php
    ├── process.blade.php
    ├── why-us.blade.php
    ├── commitment.blade.php
    ├── values.blade.php
    └── contact.blade.php
public/assets/{images,icons}/
```

---

## 2. Color Palette

| Token | Hex | Pemakaian |
|---|---|---|
| `--c-primary` | `#1D7364` | Warna utama: header section, tombol, panel hijau |
| `--c-primary-dark` | `#24413E` | Judul, footer, shape gelap, teks heading |
| `--c-primary-soft` | `#2E8B7A` | Hover, segitiga/shape sekunder |
| `--c-brand` | `#1A9B64` | Aksen logo, ikon, highlight ceria |
| `--c-mint` | `#A8D5B5` | Lingkaran ikon, badge, background kartu |
| `--c-mint-light` | `#E3F2E8` | Background section alternatif, pill label |
| `--c-bg` | `#FAFAF8` | Background utama (off-white hangat) |
| `--c-white` | `#FFFFFF` | Kartu, frame foto |
| `--c-text` | `#24413E` | Teks utama |
| `--c-text-muted` | `#5F7A75` | Teks sekunder |
| `--c-gold` | `#C9A24B` | (Opsional) aksen emas tipis seperti meja/dekor, untuk kesan "trusted" |

Aturan: dominan hijau tua + off-white; mint untuk kesan ceria; jangan pakai warna di luar palette ini.

### CSS Variables (`resources/css/app.css`)

```css
:root {
  --c-primary: #1D7364;
  --c-primary-dark: #24413E;
  --c-primary-soft: #2E8B7A;
  --c-brand: #1A9B64;
  --c-mint: #A8D5B5;
  --c-mint-light: #E3F2E8;
  --c-bg: #FAFAF8;
  --c-white: #FFFFFF;
  --c-text: #24413E;
  --c-text-muted: #5F7A75;
  --c-gold: #C9A24B;

  --radius-sm: 12px;
  --radius-md: 20px;
  --radius-lg: 32px;
  --radius-pill: 999px;

  --shadow-soft: 0 10px 30px rgba(36, 65, 62, .12);
  --shadow-card: 0 6px 18px rgba(36, 65, 62, .10);
}
```

### Tailwind (`tailwind.config.js`)

```js
export default {
  content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
  theme: {
    extend: {
      colors: {
        primary: { DEFAULT: "#1D7364", dark: "#24413E", soft: "#2E8B7A" },
        brand: "#1A9B64",
        mint: { DEFAULT: "#A8D5B5", light: "#E3F2E8" },
        cream: "#FAFAF8",
        gold: "#C9A24B",
      },
      fontFamily: {
        heading: ["Outfit", "sans-serif"],
        body: ["Plus Jakarta Sans", "sans-serif"],
      },
      borderRadius: { xl2: "20px", xl3: "32px" },
      boxShadow: {
        soft: "0 10px 30px rgba(36,65,62,.12)",
        card: "0 6px 18px rgba(36,65,62,.10)",
      },
    },
  },
};
```

---

## 3. Typography

- **Heading**: `Outfit` (700–800), UPPERCASE untuk judul section (mirip "COMPANY PROFILE", "ABOUT US"), warna `--c-primary-dark`.
- **Body**: `Plus Jakarta Sans` (400–600), warna `--c-text`.
- Tagline logo: letter-spacing lebar (`0.2em`), uppercase, ukuran kecil.

```html
<!-- layouts/app.blade.php (di <head>) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
```

| Elemen | Ukuran desktop | Mobile |
|---|---|---|
| H1 (hero) | 64–72px / 800 | 38px |
| H2 (judul section) | 44–52px / 800 | 30px |
| H3 (judul kartu) | 20–24px / 700 | 18px |
| Body | 16–18px | 16px |

---

## 4. Bahasa Bentuk (Shape Language)

Ini kunci agar terlihat seperti PDF:

1. **Panel diagonal / chevron**: blok hijau dengan sisi miring (clip-path) sebagai background teks atau header.
2. **Frame foto hexagon/chevron**: foto dibingkai bentuk hexagon memanjang dengan border putih tebal + lapisan hijau di belakangnya.
3. **Pill label**: judul kecil berbentuk kapsul membulat (contoh "OUR VISION", tombol "PJB/LPA/2026/159").
4. **Header section melengkung**: banner hijau dengan sudut kanan-bawah membulat besar (judul putih).
5. **Dot pattern**: grid titik kecil di sudut sebagai dekorasi.
6. **Garis gelombang tipis (wave lines)**: SVG line halus di pojok header.
7. **Kartu bulat** (radius 20–32px) dengan ikon di dalam lingkaran mint.
8. **Segitiga hijau** di pojok bawah/atas sebagai shape dekoratif.

### Utility CSS

```css
/* Panel hijau diagonal (sisi kanan miring) */
.panel-diagonal {
  background: var(--c-primary);
  color: #fff;
  clip-path: polygon(0 0, 92% 0, 100% 100%, 0 100%);
  padding: 48px 64px 48px 32px;
}

/* Frame foto hexagon memanjang */
.hex-frame {
  position: relative;
  padding: 10px;
  background: #fff;
  clip-path: polygon(12% 0, 100% 0, 100% 100%, 12% 100%, 0 50%);
}
.hex-frame img {
  width: 100%; height: 100%; object-fit: cover;
  clip-path: polygon(12% 0, 100% 0, 100% 100%, 12% 100%, 0 50%);
}
.hex-wrap {                     /* lapisan hijau di belakang frame */
  position: relative;
}
.hex-wrap::before {
  content: "";
  position: absolute; inset: -14px -14px -14px 0;
  background: var(--c-primary-dark);
  clip-path: polygon(12% 0, 100% 0, 100% 100%, 12% 100%, 0 50%);
  z-index: 0;
}
.hex-wrap > * { position: relative; z-index: 1; }

/* Banner judul section */
.section-banner {
  background: var(--c-primary);
  color: #fff;
  border-bottom-right-radius: var(--radius-lg);
  padding: 40px 64px;
}
.section-banner h2 { color: #fff; text-transform: uppercase; }

/* Pill label */
.pill {
  display: inline-block;
  background: var(--c-primary);
  color: #fff;
  font-weight: 700;
  padding: 12px 36px;
  border-radius: var(--radius-sm);
  box-shadow: var(--shadow-soft);
}
.pill--soft { background: var(--c-mint-light); color: var(--c-primary-dark); border-radius: var(--radius-pill); }

/* Dot pattern dekorasi */
.dots {
  width: 120px; height: 120px;
  background-image: radial-gradient(var(--c-primary) 1.5px, transparent 1.5px);
  background-size: 14px 14px;
  opacity: .35;
}

/* Kartu */
.card {
  background: #fff;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-card);
  padding: 28px;
  transition: transform .25s ease, box-shadow .25s ease;
}
.card:hover { transform: translateY(-6px); box-shadow: var(--shadow-soft); }

/* Lingkaran ikon */
.icon-circle {
  width: 84px; height: 84px; border-radius: 50%;
  background: var(--c-mint-light);
  display: grid; place-items: center;
  color: var(--c-primary-dark);
}

/* Tombol */
.btn {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 14px 32px; border-radius: var(--radius-pill);
  font-weight: 700; transition: .2s;
}
.btn-primary { background: var(--c-primary); color: #fff; }
.btn-primary:hover { background: var(--c-primary-dark); }
.btn-outline { border: 2px solid var(--c-primary); color: var(--c-primary); }
.btn-outline:hover { background: var(--c-primary); color: #fff; }
```

---

## 5. Layout Global (`layouts/app.blade.php`)

```blade
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Arafaire Employment Agency — Connecting Talent, Building Futures')</title>
  <meta name="description" content="Brunei-based employment agency: domestic helpers, elderly care assistants, skilled & general workers.">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-primary-dark font-body antialiased">
  @include('components.navbar')
  <main>@yield('content')</main>
  @include('components.footer')
</body>
</html>
```

Container: `max-w-7xl mx-auto px-6 lg:px-10`. Jarak antar section: `py-20 lg:py-28`. Background section selang-seling: `bg-cream` ↔ `bg-mint-light/40`.

---

## 6. Section per Section (mengikuti halaman PDF)

### 6.1 Navbar
- Background putih/krem, sticky, shadow tipis saat scroll.
- Kiri: logo (rumah/gunung hijau + 3 orang) + teks "ARAFAIRE / Employment Agency".
- Menu: Home, About, Services, Process, Why Us, Contact. Aktif: warna `primary`, garis bawah mint.
- Kanan: tombol **"WhatsApp Us"** (`btn-primary`) → `https://wa.me/6738927926`.
- Mobile: hamburger, menu slide-down.

### 6.2 Hero (halaman 1 PDF)
- Kiri: logo besar, judul **COMPANY PROFILE → "Connecting Talent. Building Futures. Creating Opportunities."**, pill nomor lisensi `PJB/LPA/2026/159`, 2 tombol (`Our Services`, `Contact Us`).
- Kanan: foto interior lobby di dalam `hex-frame` + `hex-wrap`.
- Dekorasi: segitiga hijau pojok bawah, dot pattern pojok kiri-atas, wave lines kanan-atas.

```blade
<section class="relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-6 lg:px-10 grid lg:grid-cols-2 gap-12 items-center py-20">
    <div>
      <img src="{{ asset('assets/images/logo.png') }}" class="h-16 mb-8" alt="Arafaire">
      <h1 class="font-heading font-extrabold text-5xl lg:text-7xl uppercase leading-[1.05]">Connecting<br>Talent</h1>
      <p class="mt-6 text-lg text-primary-dark/80 max-w-lg">Reliable recruitment for households, families and businesses in Brunei.</p>
      <span class="pill mt-8">PJB/LPA/2026/159</span>
      <div class="mt-10 flex gap-4">
        <a href="#services" class="btn btn-primary">Our Services</a>
        <a href="#contact" class="btn btn-outline">Contact Us</a>
      </div>
    </div>
    <div class="hex-wrap h-[420px]">
      <div class="hex-frame h-full"><img src="{{ asset('assets/images/lobby.jpg') }}" alt="Arafaire office"></div>
    </div>
  </div>
</section>
```

### 6.3 About Us (hal. 3)
- Kiri: `panel-diagonal` hijau berisi 3 paragraf (teks putih, rata justify).
- Kanan: foto resepsionis dalam `hex-frame`.
- Konten: Brunei-based, didirikan 2023, resmi berlisensi 28 Oktober 2026; melayani household, family, bisnis; layanan dari seleksi kandidat → dokumen → kedatangan → aftercare.

### 6.4 Vision & Mission (hal. 4)
- Dua blok vertikal, masing-masing diawali `pill` ("OUR VISION" / "OUR MISSION") lalu paragraf.
- Kanan: foto laptop/notebook branding di `hex-frame`.

### 6.5 Services (hal. 5)
- Judul: "Recruitment Services" (pill gelap dengan ikon) lalu grid 4 kartu:
  Domestic Helper · Elderly Care Assistants · Skilled & General Workers · Documentation & Visa.
- Judul: "Our Support Services" grid 4 kartu:
  Interview Support · Arrival Arrangements · Aftercare Support · Pre-Placement Briefing (2–3 hari).
- Kartu: `icon-circle` mint di atas, label pill mint-light, deskripsi singkat. Grid `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6`.

```blade
{{-- components/service-card.blade.php --}}
@props(['icon', 'title', 'text'])
<div class="card text-center">
  <div class="icon-circle mx-auto mb-5">{!! $icon !!}</div>
  <span class="pill pill--soft mb-3">{{ $title }}</span>
  <p class="text-sm text-primary-dark/80">{{ $text }}</p>
</div>
```

### 6.6 Recruitment Process (hal. 6)
- Banner pill "YOUR RECRUITMENT PROCESS" + subjudul "A simple step-by-step journey from your enquiry to aftercare".
- 6 langkah horizontal (desktop) / vertikal (mobile), tiap kartu border hijau tipis radius besar, label "STEP n" pill di atas, ikon, judul, deskripsi. Panah bulat hijau (`›`) di antara kartu.
- Langkah: 1 Understands Your Needs → 2 Find Suitable Candidates → 3 Interview & Selection → 4 Documentation & Visa → 5 Arrival Arrangement → 6 Aftercare Support.

### 6.7 Why Choose Arafaire (hal. 7)
- Judul besar, daftar 8 poin: ikon centang hijau bulat + **judul tebal** + deskripsi. Layout 2 kolom di desktop.
- Dekorasi: segitiga hijau di kiri-atas & kanan-atas.

### 6.8 Our Commitment (hal. 8)
- Dua blok teks dengan ikon jabat tangan: "Building Connections, Trust & Lasting Relationships" dan "Here For You, Every Step of the Way".
- Kanan: foto kantor di `hex-frame`.

### 6.9 Core Values (hal. 9)
- `section-banner` hijau dengan judul putih.
- 4 nilai (Integrity, Trust, Professionalism, Reliability) di sekeliling diagram lingkaran/cincin 4 segmen (segmen aktif hijau, lainnya abu muda `#E8E8E8`). Di mobile: 4 kartu biasa.

### 6.10 Contact (hal. 10)
- Kiri: strip hijau vertikal dengan ikon (telepon, Instagram, Facebook, TikTok, lokasi), lalu daftar kontak:
  - Call/WhatsApp: **+673 8927926**
  - Instagram: **Arafaire_Employment_Agency**
  - Facebook: **Arafaire Employment Agency**
  - TikTok: **Arafaire Employment Agency**
  - Alamat: Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei Muara BE1318, Brunei Darussalam
- Kanan: foto di `hex-frame` + (opsional) Google Maps embed + form enquiry.

### 6.11 Footer
- Background `--c-primary-dark`, teks putih/mint, logo versi putih, tagline, menu cepat, kontak, ikon sosial, copyright "© 2026 Arafaire Employment Agency. Licensed No. PJB/LPA/2026/159".

---

## 7. Form Enquiry (Laravel)

Route & controller:

```php
// routes/web.php
Route::get('/', fn () => view('home'))->name('home');
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
```

```php
// app/Http/Controllers/EnquiryController.php
public function store(Request $request)
{
    $data = $request->validate([
        'name'    => 'required|string|max:100',
        'phone'   => 'required|string|max:30',
        'service' => 'required|in:domestic_helper,elderly_care,skilled_worker,other',
        'message' => 'nullable|string|max:1000',
    ]);

    Enquiry::create($data); // atau kirim Mail / redirect ke WhatsApp

    return back()->with('success', 'Thank you! We will contact you shortly.');
}
```

Field form: radius 14px, border `--c-mint`, focus ring `--c-primary`. Tombol submit `btn-primary`. Pesan sukses: kotak `mint-light` dengan ikon centang.

---

## 8. Animasi & Interaksi (ceria tapi tetap profesional)

- Fade-up saat scroll (AOS atau IntersectionObserver), durasi 600ms, easing `ease-out`.
- Hover kartu: naik 6px + shadow membesar.
- Ikon: sedikit "bounce" saat hover.
- Hindari animasi berlebihan; tidak ada warna neon.

```js
// resources/js/app.js
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => e.isIntersecting && e.target.classList.add('is-visible'));
}, { threshold: .15 });
document.querySelectorAll('[data-reveal]').forEach(el => io.observe(el));
```

```css
[data-reveal] { opacity: 0; transform: translateY(24px); transition: .6s ease-out; }
[data-reveal].is-visible { opacity: 1; transform: none; }
```

---

## 9. Responsive

| Breakpoint | Aturan |
|---|---|
| ≥1024px | Layout 2 kolom, hex-frame di kanan, grid 4 kolom |
| 640–1023px | Grid 2 kolom, hex-frame di bawah teks |
| <640px | 1 kolom, panel diagonal jadi blok biasa (hilangkan clip-path), tombol full-width |

Padding mobile section: `py-14 px-5`. Gambar `loading="lazy"`.

---

## 10. Aset yang Perlu Disiapkan

- Logo (PNG transparan + versi putih untuk footer) → `public/assets/images/`
- Foto: lobby, resepsionis, laptop branding, kantor (ambil dari PDF/asli perusahaan)
- Ikon (SVG, line-style, warna `primary-dark`): rumah, lansia, helm pekerja, dokumen+centang, chat, pesawat, tangan+hati, papan briefing, jabat tangan, perisai
- Favicon dari logo

---

## 11. SEO & Aksesibilitas

- `<title>` & meta description per halaman, Open Graph image (logo + hero).
- Alt text semua gambar; kontras teks putih di atas `#1D7364` sudah lolos AA.
- Tombol WhatsApp floating (kanan bawah, hijau `#25D366` boleh dikecualikan dari palette).
- Struktur heading: 1 H1, section = H2.

---

## 12. Checklist Kualitas

- [ ] Hanya memakai palette di bagian 2
- [ ] Judul section uppercase, Outfit bold
- [ ] Minimal 1 `hex-frame` foto per section bertema foto
- [ ] Dot pattern & segitiga dekorasi tidak menutupi teks
- [ ] Semua kartu radius ≥ 20px dan ada hover
- [ ] Konten kontak identik dengan PDF
- [ ] Tampil rapi di 375px, 768px, 1280px

---

## 13. Prompt Cepat untuk Developer / AI Coding Assistant

> Buat website Laravel (Blade + Tailwind) one-page untuk "Arafaire Employment Agency" mengikuti DESIGN.md ini. Gunakan palette hijau tua/teal + mint + off-white, font Outfit & Plus Jakarta Sans, bentuk panel diagonal, frame foto hexagon, pill label, dot pattern, dan kartu membulat. Section: Hero, About, Vision & Mission, Services (4 recruitment + 4 support), Process 6 langkah, Why Choose, Commitment, Core Values, Contact + form enquiry, Footer. Konten teks ambil dari company profile (PJB/LPA/2026/159). Responsive dan ada animasi reveal ringan.
