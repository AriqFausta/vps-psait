# Pagination Redesign - Modern SaaS Style

## Komponen yang Diupdate:

### 1. CSS (`styles.css`)
- Desain pill/button solid untuk active page
- Outlined button untuk halaman non-aktif
- Smooth hover effects dengan scale animation
- Soft shadows dan subtle styling
- Responsive design untuk mobile, tablet, desktop
- Animasi fade/slide pada pergantian halaman
- Font Poppins

### 2. JavaScript (`services-page.js` & `portfolio-page.js`)
- Icon chevron untuk Previous/Next (SVG inline)
- ARIA labels untuk accessibility
- Keyboard navigation support (arrow keys)
- Smooth page transition animations

### 3. HTML Structure
- Semantically correct pagination container
- ARIA attributes untuk screen readers
- Data attributes untuk styling states

## Design Specifications:

### Colors:
- Active: #1E3A8A (Deep Blue)
- Hover: #2563EB (Bright Blue)
- Background: #FFFFFF
- Border: #E5E7EB (Light Gray)
- Text: #374151 (Dark Gray)
- Disabled: #D1D5DB (Muted Gray)

### Spacing:
- Tombol: 10px - 12px padding (horizontal/vertical)
- Gap antar tombol: 8px - 10px
- Container padding: 20px - 24px

### Border Radius:
- 8px - 12px (pill shape untuk active, rounded untuk inactive)

### Animations:
- Hover scale: 1.05
- Transition duration: 200ms - 300ms
- Easing: ease-out / cubic-bezier(0.4, 0, 0.2, 1)

### Typography:
- Font: Poppins
- Size: 14px - 16px
- Weight: 500 (medium)

## States:
✓ Active (solid background, prominent color)
✓ Hover (scale animation, color change)
✓ Disabled (muted colors, no cursor)
✓ Focus (outline untuk keyboard navigation)
✓ Pressed (subtle shadow increase)
