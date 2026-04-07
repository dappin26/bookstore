# Landing Page Toko Buku Online

## 📋 Deskripsi

Landing page modern dan profesional untuk website toko buku online dengan desain yang responsif, animasi halus, dan user experience yang optimal.

## 🎨 Desain & Tema Warna

### Palet Warna

-   **Primary Color**: `#1e3c72` (Biru Tua)
-   **Primary Light**: `#2a5298` (Biru Sedang)
-   **Secondary Color**: `#3498db` (Biru Cerah)
-   **Accent Color**: `#e74c3c` (Merah)
-   **Success Color**: `#27ae60` (Hijau)
-   **Background**: `#f8f9fa` (Abu-abu Terang)
-   **White**: `#ffffff`

Tema warna telah disesuaikan dengan layout admin dan pelanggan untuk konsistensi visual di seluruh aplikasi.

## ✨ Fitur Utama

### 1. **Navbar**

-   Fixed position dengan scroll effect
-   Responsive mobile menu
-   Link navigasi dengan animasi hover
-   Tombol Login dan Daftar yang prominent
-   Mobile toggle button untuk layar kecil

### 2. **Hero Section**

-   Judul besar: "Temukan Buku Favoritmu!"
-   Subjudul deskriptif
-   Dua CTA buttons:
    -   "Jelajahi Buku" (scroll smooth ke katalog)
    -   "Daftar Sekarang" (redirect ke registrasi)
-   Ilustrasi SVG custom dengan animasi
-   Background pattern halus
-   Animation: fadeInUp untuk konten, fadeIn untuk ilustrasi

### 3. **Search & Filter Section**

-   Search bar dengan placeholder yang jelas
-   Animated focus states
-   Filter kategori (Semua, Novel, Komik, Pendidikan, Bisnis, Teknologi)
-   Hover effect pada tombol filter
-   Active state dengan warna primary

### 4. **Katalog Buku**

-   Grid responsif dengan auto-fill
-   **Skeleton Loading**: Animasi shimmer saat loading data
-   **Book Cards** dengan:
    -   Cover image dengan lazy loading
    -   Badge untuk status (Bestseller, New, Popular)
    -   Judul dengan text clamp (max 2 lines)
    -   Author name
    -   Price formatting (Rp xxx.xxx)
    -   2 tombol aksi: "Detail" dan "Beli"
-   **Hover Effects**:
    -   Card elevation (translateY -8px)
    -   Cover image scale (1.05)
    -   Box shadow intensitas bertambah
-   **Staggered Animation**: Delay berbeda untuk setiap kartu

### 5. **Modal Login**

-   Muncul saat user belum login mencoba beli buku
-   Animasi scale + fade untuk open/close
-   Icon dengan gradient background
-   2 tombol: Login dan Daftar
-   Close button dengan rotate animation
-   Backdrop blur effect
-   Click outside to close

### 6. **Features Section**

-   6 keunggulan dengan icon dan deskripsi:
    1. Proses Cepat
    2. Banyak Pilihan
    3. Aman & Terpercaya
    4. Responsif
    5. Harga Kompetitif
    6. Customer Support
-   Icon dengan circular gradient background
-   Hover effect: translateY + icon scale & rotate
-   **Staggered reveal animation** saat scroll

### 7. **About Section**

-   Background gradient (primary color)
-   Text putih dengan opacity
-   Centered layout
-   Scroll reveal animation

### 8. **Footer**

-   4 kolom informasi:
    -   Brand & sosial media
    -   Link cepat
    -   Bantuan
    -   Kontak
-   Social media links dengan hover animation
-   Copyright section
-   Link dengan icon dan hover effect (translateX)

## 🎭 Animasi & Micro-Interactions

### Animasi Halaman

1. **Skeleton Loading**

    - Shimmer effect untuk loading state
    - Pulse animation untuk container

2. **Scroll Reveal**

    - Intersection Observer API
    - FadeInUp animation untuk section
    - Threshold 0.1 dengan root margin

3. **Hover Effects**

    - Book card: translateY(-8px) + shadow
    - Buttons: scale(1.03) + translateY(-2px)
    - Feature icons: scale(1.1) + rotate(5deg)
    - Social links: translateY(-3px)

4. **Click Animations**

    - Button active: scale(0.98)
    - Modal close: rotate(90deg)

5. **Transition**
    - Cubic bezier: `cubic-bezier(0.4, 0, 0.2, 1)`
    - Duration: 0.3s untuk smooth transition

### JavaScript Interactions

1. **Search Functionality**

    - Real-time filtering
    - Enter key support
    - Skeleton loading saat filter

2. **Category Filter**

    - Active state management
    - Smooth transition antar kategori

3. **Smooth Scroll**

    - Scroll behavior: smooth
    - Programmatic scroll untuk CTA button

4. **Mobile Menu**

    - Toggle animation
    - Auto-close saat klik link
    - ARIA attributes untuk accessibility

5. **Navbar Scroll Effect**
    - Shadow intensitas bertambah saat scroll
    - Threshold: 50px

## 📱 Responsive Design

### Breakpoints

-   **Desktop**: > 768px (full layout)
-   **Mobile**: ≤ 768px (stacked layout)

### Mobile Adaptations

-   Navbar menu: fixed position, slide-down animation
-   Hero: single column, illustration di atas
-   Search: full-width, stacked buttons
-   Book grid: min 250px kolom
-   Features: single column
-   Footer: single column

## ♿ Accessibility

### Implementasi WCAG

1. **Semantic HTML**

    - Proper heading hierarchy (h1 → h2 → h3)
    - Section elements
    - Nav dengan role="navigation"
    - Footer element

2. **ARIA Attributes**

    - `aria-label` untuk icon buttons
    - `aria-labelledby` untuk modal
    - `aria-modal="true"` untuk modal
    - `aria-expanded` untuk mobile toggle

3. **Keyboard Navigation**

    - Focus styles visible (outline + offset)
    - Tab order yang logis
    - Enter key untuk search
    - Escape key untuk close modal (bisa ditambahkan)

4. **Alt Text**

    - Alt attribute untuk semua images
    - Loading="lazy" untuk performance

5. **Contrast Ratio**

    - Primary text: #2c3e50 on white (pass AA)
    - Button text: white on primary (pass AAA)
    - Link hover: sufficient contrast

6. **Screen Reader Support**
    - `.sr-only` class untuk hidden text
    - Descriptive link text
    - Proper label associations

## 🔧 Integrasi Backend

### Data Structure (Sample)

```javascript
{
    id: 1,
    title: "Book Title",
    author: "Author Name",
    price: 125000,
    cover: "image-url",
    category: "novel",
    badge: "Bestseller"
}
```

### Laravel Integration Points

1. **Authentication Check**

    ```php
    {{ auth()->check() ? 'true' : 'false' }}
    ```

2. **Routes**

    - `route('pelanggan.login')`
    - `route('register')`
    - `/pelanggan/buku/{id}` untuk detail
    - `/pelanggan/keranjang/tambah` untuk checkout

3. **API Endpoints** (untuk produksi)
    - GET `/api/books` - List all books
    - GET `/api/books?category=novel` - Filter by category
    - GET `/api/books?search=query` - Search books
    - POST `/api/cart/add` - Add to cart

## 📦 File Structure

```
resources/views/
├── welcome.blade.php         # Landing page utama
├── landing.blade.php         # Template alternatif
└── auth/
    ├── login-pelanggan.blade.php
    └── register.blade.php
```

## 🚀 Performance Optimizations

1. **Image Loading**

    - Lazy loading dengan `loading="lazy"`
    - Intersection Observer untuk dynamic images
    - Optimized SVG untuk ilustrasi

2. **CSS**

    - CSS Variables untuk theming
    - Minimal animations untuk better performance
    - Hardware acceleration (transform, opacity)

3. **JavaScript**
    - Event delegation
    - Debouncing untuk scroll events (bisa ditambahkan)
    - Intersection Observer API (modern & efficient)

## 📝 TODO / Future Enhancements

1. **Backend Integration**

    - Connect to real API endpoints
    - Dynamic book data dari database
    - Authentication state management

2. **Additional Features**

    - Pagination untuk katalog
    - Wishlist functionality
    - Book rating & reviews
    - Advanced filters (price range, rating)
    - Sort options (newest, price, popularity)

3. **SEO Optimization**

    - Meta tags untuk social sharing
    - Structured data (JSON-LD)
    - Sitemap generation
    - Canonical URLs

4. **Progressive Enhancement**
    - Service Worker untuk offline support
    - Push notifications
    - Add to home screen prompt

## 🎯 Browser Support

-   Chrome (latest)
-   Firefox (latest)
-   Safari (latest)
-   Edge (latest)
-   Mobile browsers (iOS Safari, Chrome Mobile)

## 📞 Kontak & Support

-   WhatsApp: +62 838 7867 8160
-   Email: info@tokobuku.com
-   Location: Jakarta, Indonesia

---

**Developed with ❤️ for Toko Buku Online**
