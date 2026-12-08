# PinjamIn Design Direction

## Identity
- Product: PinjamIn, sistem informasi peminjaman barang sekolah.
- Audience: siswa dan administrator sekolah.
- Voice: jelas, tenang, profesional, membantu.
- Direction: **Minimalist Dark SaaS** - monochrome, bersih, tegas, profesional, tanpa dekorasi berlebihan.

## Visual Language
- Palette (monochrome):
  - Background `#09090B`
  - Surface `#111113`
  - Surface alt `#17171A`
  - Surface raised `#1C1C20`
  - Text `#F4F4F5`
  - Text muted `#A1A1AA`
  - Text dim `#8A8A93`
  - Border `#27272A`
  - Border strong `#3F3F46`
  - Accent / primary `#FAFAFA` (putih, dengan teks gelap pada tombol utama)
- Semantic status (muted, used sparingly for status only): danger `#F08080`, warning `#DEBB6A`, info `#9BB6D6`. Success/approved uses neutral white, not green.
- Typography: **Plus Jakarta Sans** untuk seluruh teks, navigasi, tombol, dan heading. **JetBrains Mono** hanya untuk kode/ID. Tidak menggunakan banyak keluarga font.
- Layout: structured, generous spacing, clear hierarchy, minimal card noise. Data tables remain readable and functional.
- Surfaces: dark charcoal dengan subtle borders. No gradients berlebihan, no glassmorphism stacks, no decorative glows, no neon.
- Imagery/icons: functional Bootstrap Icons only where relevant; status uses text + color, bukan warna saja. Icon statistik monochrome.

## Dials
- Dial: ENERGY 1 / RHYTHM 2 / MOTION 1
- ENERGY 1: calm, professional, trustworthy.
- RHYTHM 2: consistent structure with deliberate breaks (hero/stat/data sections vary by content).
- MOTION 1: hover/focus transitions only; no decorative animation loops.

## Component Principles
- Buttons: solid white primary (dark text) for main action, neutral outline for secondary. No arrow decoration by default.
- Status: badges use muted semantic backgrounds and clear text; status never color-only.
- Forms: visible labels, dark inputs, clear focus ring, helpful validation, accessible controls. Select arrows must stay visible on dark surfaces.
- Tables: clean header, row hover, adequate spacing, responsive horizontal scroll only when needed.
- Auth: split layout with institutional brand panel and an elegant dark form card; mobile collapses cleanly with a compact brand header.
- Sidebar: minimal dark rail with grouped navigation and a clear active state.
- Header: sticky, blurred dark surface with page title and account menu.

## Avoid
- Green/neon hues, excessive gradients, too many colors.
- Crowded cards, heavy shadows, unnecessary animation, generic free-dashboard look.
- Too many decorative elements.

## Accessibility & Quality
- WCAG AA contrast for text and controls.
- Keyboard focus visible on all interactive elements.
- Responsive at mobile/tablet/desktop without horizontal overflow.
- All interactive elements have real behavior.
