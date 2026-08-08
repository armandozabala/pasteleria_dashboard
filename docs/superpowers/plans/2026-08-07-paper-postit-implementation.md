# Paper Post-it Design Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Transform the app's visual design to a post-it-notes-on-cork-board aesthetic, keeping the violet/fuchsia/lavender color palette and switching to handwritten fonts.

**Architecture:** All changes are purely CSS/config — no logic or views (except the layout file for fonts). `app.css` is the single source of truth for component styles. `tailwind.config.js` extends the palette and swaps fonts. `app.blade.php` adds the Google Fonts import.

**Tech Stack:** Laravel Mix, Tailwind CSS v3, Alpine.js (no changes), Google Fonts (Caveat + Patrick Hand)

## Global Constraints

- Never modify PDF views: `resources/views/ventas/pdf.blade.php`, `resources/views/recetas/pdf.blade.php`, `resources/views/reportes/pdf.blade.php`
- Never modify the cupcake loader CSS (`.loader-container`, `.loader-cupcake`, all `.cupcake-*` and `.frosting-*` rules)
- Keep sidebar dark theme (`from-violet-900 via-fuchsia-900 to-purple-900`) — only add texture overlay
- Minimum body font size: 13px (Patrick Hand is slightly large by nature, so 14px body is fine)
- Build command: `npm run dev` (compiles once via Laravel Mix)
- Local server: `php artisan serve` → `http://127.0.0.1:8000`
- Branch: `experimental/paper-postit-design` (already created)

---

### Task 1: Fonts — Tailwind Config + Google Fonts

**Files:**
- Modify: `tailwind.config.js`
- Modify: `resources/views/layouts/app.blade.php`
- Modify: `resources/css/app.css` (only the `@import` line at the top)

**Interfaces:**
- Produces: `font-sans` → Patrick Hand, `font-display` → Caveat, `postit-yellow` color token available in Tailwind

- [ ] **Step 1: Update `tailwind.config.js` — fonts and postit-yellow color**

Replace the `fontFamily` block and add `postit-yellow` inside `colors`:

```js
// tailwind.config.js
colors: {
    // ... existing colors (brand, cream, accent, sky, pastry) unchanged ...
    'postit-yellow': '#fef9c3',
},
fontFamily: {
    sans: ['Patrick Hand', ...defaultTheme.fontFamily.sans],
    display: ['Caveat', 'serif'],
},
```

- [ ] **Step 2: Replace Google Fonts @import in `app.css`**

Change line 1 from:
```css
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=DM+Serif+Display:ital@0;1&display=swap');
```
To:
```css
@import url('https://fonts.googleapis.com/css2?family=Caveat:wght@400;500;600;700&family=Patrick+Hand&display=swap');
```

- [ ] **Step 3: Remove redundant preconnect in `app.blade.php` and confirm fonts load**

`app.blade.php` currently has two `<link rel="preconnect">` tags for Google Fonts — keep them as-is (they still apply for any Google Fonts URL).

No other change needed in `app.blade.php` for fonts — the `@import` in `app.css` handles loading.

- [ ] **Step 4: Build and verify fonts load**

```bash
cd /Users/arzabala/Documents/proyecto/pasteleria-laravel
npm run dev
php artisan serve
```

Open `http://127.0.0.1:8000` in browser (you need to be logged in — use any existing user).
Expected: body text renders in Patrick Hand, headings in Caveat. If fonts look the same, hard-refresh (Cmd+Shift+R / Ctrl+Shift+R) to clear cached CSS.

- [ ] **Step 5: Commit**

```bash
git add resources/css/app.css tailwind.config.js
git commit -m "feat(design): swap fonts to Caveat + Patrick Hand, add postit-yellow token"
```

---

### Task 2: Cork Board Background + Main Content Wrapper

**Files:**
- Modify: `resources/css/app.css` — `@layer base` body rule
- Modify: `resources/views/layouts/app.blade.php` — main content wrapper div

**Interfaces:**
- Consumes: Task 1 (font variables in Tailwind)
- Produces: `body` has cork board texture; main content area looks like a big post-it pad

- [ ] **Step 1: Replace `body` rule in `@layer base` in `app.css`**

Find the current `body` rule inside `@layer base` and replace it entirely:

```css
body {
    background-color: #c8a97a;
    background-image:
        repeating-radial-gradient(circle at 1px 1px, rgba(0,0,0,0.07) 1px, transparent 0),
        repeating-radial-gradient(circle at 9px 9px, rgba(255,255,255,0.05) 1px, transparent 0);
    background-size: 4px 4px, 18px 18px;
    @apply text-gray-700 font-sans antialiased min-h-screen;
}
```

- [ ] **Step 2: Add `.paper-wrapper` component class in `app.css`**

Inside `@layer components`, add after `.page-subtitle`:

```css
.paper-wrapper {
    background-color: #faf0f7;
    border-radius: 4px;
    box-shadow: 3px 3px 10px rgba(0,0,0,0.22), -1px -1px 5px rgba(0,0,0,0.06);
    overflow: hidden;
    position: relative;
}

/* Subtle top tape strip */
.paper-wrapper::before {
    content: '';
    display: block;
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 20px;
    background-color: rgba(168, 85, 247, 0.25);
    border-radius: 0 0 4px 4px;
    z-index: 1;
}
```

- [ ] **Step 3: Update main content wrapper in `app.blade.php`**

Find this line (line ~63):
```html
<div class="bg-white/70 backdrop-blur-xl rounded-2xl lg:rounded-3xl shadow-lg p-4 lg:p-8 min-h-full border border-white/90 overflow-x-hidden">
```

Replace with:
```html
<div class="paper-wrapper p-4 lg:p-8 min-h-full overflow-x-hidden">
```

- [ ] **Step 4: Build and verify**

```bash
npm run dev
```

Reload browser. Expected: cork-brown textured background behind a large lavender post-it block that contains all page content. The tape strip at the top of the wrapper is subtle — a faint violet rectangle.

- [ ] **Step 5: Commit**

```bash
git add resources/css/app.css resources/views/layouts/app.blade.php
git commit -m "feat(design): cork board body background + paper-wrapper for main content"
```

---

### Task 3: Post-it Cards + Stat Cards

**Files:**
- Modify: `resources/css/app.css` — `.card`, `.card-body`, `.card-header`, `.stat-card`, add `.postit-*` helpers

**Interfaces:**
- Consumes: Task 1 (postit-yellow token), Task 2 (paper-wrapper aesthetic established)
- Produces: `.card` and `.stat-card` look like individual post-its; `.postit-lavender/violet/fuchsia/yellow` helper classes for manual color assignment

- [ ] **Step 1: Replace `.card` rules in `app.css`**

Find and replace the entire `.card`, `.card-body`, `.card-header` block:

```css
.card {
    background-color: #faf0f7;
    border-radius: 4px;
    box-shadow: 3px 3px 8px rgba(0,0,0,0.18), -1px -1px 4px rgba(0,0,0,0.05);
    border: none;
    overflow: hidden;
}

.card-body {
    @apply p-6;
}

.card-header {
    @apply px-6 py-4;
    border-bottom: 1px solid rgba(212, 184, 150, 0.5);
    background: transparent;
}
```

- [ ] **Step 2: Replace `.stat-card` rule in `app.css`**

Find and replace the entire `.stat-card` block:

```css
.stat-card {
    background-color: #f3e8ff;
    border-radius: 4px;
    box-shadow: 3px 3px 8px rgba(0,0,0,0.18), -1px -1px 4px rgba(0,0,0,0.05);
    border: none;
    @apply p-6;
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}

.stat-card:nth-child(odd) {
    transform: rotate(0.8deg);
}

.stat-card:nth-child(even) {
    transform: rotate(-1.2deg);
}

.stat-card:hover {
    box-shadow: 5px 5px 16px rgba(0,0,0,0.22), -2px -2px 6px rgba(0,0,0,0.06);
    transform: rotate(0deg) translateY(-2px);
}
```

- [ ] **Step 3: Add post-it color helper classes inside `@layer components`**

Add after `.stat-card:hover`:

```css
/* Post-it color variants — apply to .card or .stat-card */
.postit-lavender { background-color: #faf0f7 !important; }
.postit-violet   { background-color: #f3e8ff !important; }
.postit-fuchsia  { background-color: #fae8ff !important; }
.postit-yellow   { background-color: #fef9c3 !important; }
```

- [ ] **Step 4: Build and verify**

```bash
npm run dev
```

Navigate to the Dashboard (`/dashboard`). Expected:
- Stat cards visible as slightly rotated post-its in violet tones
- Any `.card` components look square and flat with paper shadow
- Hovering a stat-card straightens it slightly and lifts it

- [ ] **Step 5: Commit**

```bash
git add resources/css/app.css
git commit -m "feat(design): post-it style for cards and stat-cards with rotation"
```

---

### Task 4: Buttons — Hand-Drawn Style

**Files:**
- Modify: `resources/css/app.css` — `.btn` base and all variants

**Interfaces:**
- Consumes: Task 1 (brand-500, accent colors via Tailwind)
- Produces: All buttons have irregular border-radius, offset shadow, and stamp-press hover effect

- [ ] **Step 1: Replace `.btn` base rule**

Find and replace the `.btn` rule:

```css
.btn {
    @apply inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2;
    border-width: 2px;
    border-style: solid;
    border-radius: 2px 5px 3px 4px / 4px 2px 5px 3px;
    box-shadow: 2px 2px 0 rgba(0,0,0,0.18);
}

.btn:hover {
    box-shadow: 1px 1px 0 rgba(0,0,0,0.18);
    transform: translate(1px, 1px);
}

.btn:active {
    box-shadow: none;
    transform: translate(2px, 2px);
}
```

- [ ] **Step 2: Replace all `.btn-*` variant rules**

```css
.btn-primary {
    @apply bg-brand-500 text-white border-brand-700 focus:ring-brand-400;
}

.btn-primary:hover {
    @apply bg-brand-600;
}

.btn-secondary {
    @apply bg-cream-100 text-pastry-dark border-cream-400 focus:ring-brand-400;
}

.btn-secondary:hover {
    @apply bg-cream-200;
}

.btn-danger {
    @apply bg-red-500 text-white border-red-700 focus:ring-red-400;
}

.btn-danger:hover {
    @apply bg-red-600;
}

.btn-success {
    @apply bg-emerald-500 text-white border-emerald-700 focus:ring-emerald-400;
}

.btn-success:hover {
    @apply bg-emerald-600;
}

.btn-info {
    @apply bg-sky-500 text-white border-sky-700 focus:ring-sky-400;
}

.btn-info:hover {
    @apply bg-sky-600;
}
```

- [ ] **Step 3: Build and verify**

```bash
npm run dev
```

Navigate to any page with buttons (e.g., `/recetas` or `/materiales`). Expected:
- Buttons have slightly wobbly/irregular corners
- Clicking a button produces a visible "stamp" press (shifts 2px down-right)
- All color variants present (check `/recetas/create` for primary + secondary)

- [ ] **Step 4: Commit**

```bash
git add resources/css/app.css
git commit -m "feat(design): hand-drawn stamp style for all button variants"
```

---

### Task 5: Forms — Underline Inputs

**Files:**
- Modify: `resources/css/app.css` — `.form-label`, `.form-input`, `.form-select`, `.money-input`, `.money-input-wrapper`

**Interfaces:**
- Consumes: Task 1 (brand-500 = `#a855f7`, Patrick Hand font)
- Produces: All form fields rendered as underline-only, warm off-white background, italic placeholder

- [ ] **Step 1: Replace `.form-label` rule**

```css
.form-label {
    @apply block text-sm font-semibold text-pastry-dark mb-1 font-display;
}
```

- [ ] **Step 2: Replace `.form-input` rule**

```css
.form-input {
    @apply w-full transition-colors;
    background-color: #fffef5;
    border: none;
    border-bottom: 2px solid #d4b896;
    border-radius: 0;
    padding: 0.5rem 0.25rem;
    box-shadow: none;
    outline: none;
}

.form-input:focus {
    border-bottom-color: #a855f7;
    box-shadow: none;
    background-color: #fffef5;
    outline: none;
}

.form-input::placeholder {
    font-style: italic;
    color: #9ca3af;
}
```

- [ ] **Step 3: Replace `.form-select` rule**

```css
.form-select {
    @apply w-full transition-colors;
    background-color: #fffef5;
    border: none;
    border-bottom: 2px solid #d4b896;
    border-radius: 0;
    padding: 0.5rem 0.25rem;
    box-shadow: none;
    outline: none;
}

.form-select:focus {
    border-bottom-color: #a855f7;
    box-shadow: none;
    outline: none;
}
```

- [ ] **Step 4: Replace `.money-input` and related rules**

```css
.money-input-wrapper {
    @apply relative;
}

.money-input-wrapper .currency-symbol {
    @apply absolute left-1 top-1/2 -translate-y-1/2 text-gray-500 font-medium pointer-events-none select-none;
}

.money-input {
    @apply w-full transition-colors;
    background-color: #fffef5;
    border: none;
    border-bottom: 2px solid #d4b896;
    border-radius: 0;
    padding: 0.5rem 0.25rem 0.5rem 1.5rem;
    text-align: right;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
    box-shadow: none;
    outline: none;
}

.money-input:focus {
    border-bottom-color: #a855f7;
    box-shadow: none;
    background-color: #fefff5;
    outline: none;
}

.money-input::placeholder {
    @apply text-gray-400 font-normal;
    font-style: italic;
}

.money-input-sm {
    @apply text-sm py-1.5;
}

.money-input-lg {
    @apply text-lg py-3 font-bold;
}

.money-display {
    background-color: #f0fdf4;
    border-bottom-color: #86efac;
    color: #15803d;
    font-weight: 700;
}
```

- [ ] **Step 5: Build and verify**

```bash
npm run dev
```

Navigate to `/materiales/create` or `/recetas/create`. Expected:
- All text inputs show only a bottom border line (no box)
- Warm off-white background (`#fffef5`)
- On focus, bottom border turns violet (`#a855f7`)
- Placeholders appear italic
- Money inputs still left-align the `$` symbol correctly

- [ ] **Step 6: Commit**

```bash
git add resources/css/app.css
git commit -m "feat(design): underline-only inputs with warm paper background"
```

---

### Task 6: Tables — Lined Paper Style

**Files:**
- Modify: `resources/css/app.css` — `.table-container`, `.table`, `.report-table`

**Interfaces:**
- Consumes: Task 1 (Caveat font for headers via `font-display`)
- Produces: Tables look like lined paper from a notebook, headers in Caveat

- [ ] **Step 1: Replace `.table-container` rule**

```css
.table-container {
    @apply overflow-x-auto;
    border-radius: 4px;
    border: 1px solid #d4b896;
    background-image: repeating-linear-gradient(
        to bottom,
        transparent 0px,
        transparent 47px,
        rgba(168, 85, 247, 0.08) 47px,
        rgba(168, 85, 247, 0.08) 48px
    );
}
```

- [ ] **Step 2: Replace `.table th` and `.table td` rules**

```css
.table {
    @apply min-w-full divide-y divide-cream-300;
}

.table th {
    @apply px-4 py-3 text-sm font-semibold text-pastry-dark uppercase tracking-wider text-left align-middle font-display;
    background-color: #faf0f7;
    border-bottom: 2px solid #d4b896;
}

.table td {
    @apply px-4 py-3 text-sm text-gray-700 whitespace-nowrap align-middle;
    background: transparent;
}

.table tbody tr {
    @apply hover:bg-cream-100/60;
}
```

- [ ] **Step 3: Replace `.report-table` rules**

```css
.report-table {
    @apply w-full border-collapse;
}

.report-table thead {
    @apply sticky top-0 z-10;
}

.report-table th {
    @apply px-4 py-3 text-sm font-semibold text-pastry-dark uppercase tracking-wider text-left font-display;
    background-color: #faf0f7;
    border-bottom: 2px solid #d4b896;
    vertical-align: middle;
}

.report-table th[class*="text-center"] { text-align: center; }
.report-table th[class*="text-right"]  { text-align: right; }

.report-table td {
    @apply px-4 py-3 text-sm text-gray-700;
    border-bottom: 1px solid rgba(212, 184, 150, 0.4);
    vertical-align: middle;
}

.report-table td[class*="text-center"] { text-align: center; }
.report-table td[class*="text-right"]  { text-align: right; }

.report-table tbody tr {
    @apply hover:bg-cream-100/50;
}
```

- [ ] **Step 4: Build and verify**

```bash
npm run dev
```

Navigate to `/materiales` or `/ventas`. Expected:
- Table headers render in Caveat (larger, handwritten-looking)
- Faint horizontal violet lines run through table rows (the lined-paper effect)
- Outer border of the table container is a warm kraft brown (`#d4b896`)

- [ ] **Step 5: Commit**

```bash
git add resources/css/app.css
git commit -m "feat(design): lined-paper table style with Caveat headers"
```

---

### Task 7: Navbar + Sidebar Paper Touches

**Files:**
- Modify: `resources/css/app.css` — add `header` override + `.sidebar-aside::before` texture

**Interfaces:**
- Consumes: Tasks 1–6 (full aesthetic established)
- Produces: Navbar looks like a strip of thick paper; sidebar keeps dark theme but has a subtle paper grain overlay

- [ ] **Step 1: Add navbar override in `app.css`**

Add at the bottom of `@layer components` (before the closing `}`):

```css
/* Navbar — paper strip override */
header.fixed.top-0 {
    background-color: #faf0f7 !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border-bottom: 2px solid #d4b896 !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
```

- [ ] **Step 2: Add sidebar paper grain overlay in `app.css`**

Add inside `@layer components` (after the navbar rule):

```css
/* Sidebar — keep dark gradient, add paper grain on top */
.sidebar-aside {
    position: relative;
}

.sidebar-aside::after {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background-image:
        repeating-radial-gradient(circle at 2px 2px, rgba(255,255,255,0.04) 1px, transparent 0);
    background-size: 6px 6px;
}

/* Ensure nav content sits above the texture overlay */
.sidebar-aside > * {
    position: relative;
    z-index: 1;
}
```

- [ ] **Step 3: Update `.sidebar-link-dark.active` to look like a pinned post-it**

Find and replace the `.sidebar-link-dark.active` rule:

```css
.sidebar-link-dark.active {
    background-color: rgba(250, 232, 255, 0.22);
    @apply text-white;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15), 1px 1px 4px rgba(0,0,0,0.3);
    border-radius: 2px 5px 3px 4px / 4px 2px 5px 3px;
}

.sidebar-link-dark.active:hover {
    background-color: rgba(250, 232, 255, 0.28);
}
```

- [ ] **Step 4: Build and verify**

```bash
npm run dev
```

Open any authenticated page. Expected:
- Navbar is soft lavender (`#faf0f7`) with a warm kraft bottom border
- Sidebar keeps its violet/fuchsia dark gradient with a very subtle grain texture
- Active sidebar links have a faint post-it glow instead of a solid gradient band

- [ ] **Step 5: Final smoke test — check all main routes**

Visit each of these routes and confirm no visual regressions:
- `/dashboard` — stat cards rotated, cork background visible, fonts handwritten
- `/materiales` — lined paper table, Caveat headers
- `/recetas/create` — underline inputs, warm off-white fields
- `/ventas` — tables + buttons working
- Mobile: resize to 375px width and verify bottom nav still functional

- [ ] **Step 6: Final commit**

```bash
git add resources/css/app.css
git commit -m "feat(design): paper-grain sidebar + kraft paper navbar strip"
```

---

## Summary of Files Modified

| File | Changes |
|------|---------|
| `tailwind.config.js` | `fontFamily.sans` → Patrick Hand, `fontFamily.display` → Caveat, add `postit-yellow` |
| `resources/css/app.css` | Replace `@import`, body, card, stat-card, btn, form-input, form-select, money-input, table, navbar, sidebar rules |
| `resources/views/layouts/app.blade.php` | Main content wrapper class → `.paper-wrapper` |

Total commits expected: 7 (one per task).
