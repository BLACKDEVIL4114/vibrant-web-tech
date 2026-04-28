# Design System Specification: The Intellectual Lens

## 1. Overview & Creative North Star
The "Creative North Star" for this design system is **The Intellectual Lens**. In an educational context, we move away from the cluttered, "dashboard-heavy" look of legacy LMS platforms. Instead, we treat information as a curated editorial experience. 

The design system is built on the interplay of **clarity and depth**. By leveraging glassmorphism, intentional asymmetry, and high-contrast typography, we create an environment that feels both high-tech and human-centric. We break the rigid, boxy "template" look by allowing elements to overlap, using floating glass panels to signify focus, and utilizing large-scale typography to establish an authoritative voice.

---

## 2. Colors & Surface Philosophy

The color palette is rooted in a sophisticated interpretation of the brand’s orange and natural tones, balanced by a deep, scholarly green.

### Tonal Hierarchy
- **Primary (`#984800`)**: Used for high-emphasis actions and branding.
- **Primary Container (`#df7421`)**: Used for hero backgrounds or large decorative elements to provide warmth.
- **Secondary (`#126d32`)**: Represents growth and progress; used for success states and completion indicators.
- **Surface & Background (`#f9f9f9`)**: A clean, off-white canvas that prevents eye strain during long study sessions.

### The "No-Line" Rule
To maintain a premium editorial feel, **1px solid borders are prohibited for sectioning.** Boundaries must be defined through:
1.  **Background Shifts:** A `surface-container-low` section sitting on a `surface` background.
2.  **Tonal Transitions:** Using subtle shifts in the surface-container tiers (Lowest to Highest) to define hierarchy.

### The Glass & Gradient Rule
Floating elements (modals, dropdowns, navigation bars) should utilize **Glassmorphism**. 
- **Recipe:** `Surface` color at 70% opacity + `backdrop-filter: blur(20px)`.
- **Gradients:** Use subtle linear gradients (e.g., `primary` to `primary-container`) on CTAs to give them a "light-catching" quality that flat colors lack.

---

## 3. Typography: Editorial Authority

We use a duo-font system to balance character with legibility.

- **Headlines (Plus Jakarta Sans):** A modern, geometric sans-serif that feels premium and tech-forward. Use `display-lg` (3.5rem) for hero sections to create an immediate impact.
- **Body & Labels (Inter):** The workhorse of the system. Chosen for its exceptional readability at small sizes and high x-height, essential for long-form educational content.

**Hierarchy as Identity:** 
Create "Visual Tension" by pairing massive headlines (`headline-lg`) with much smaller, tracked-out labels (`label-md`). This contrast mimics high-end magazines and removes the "generic software" feel.

---

## 4. Elevation & Depth: Tonal Layering

We reject traditional drop shadows in favor of **Ambient Tonal Layering**.

- **The Layering Principle:** Depth is achieved by stacking surface-container tiers. 
    - *Level 0 (Base):* `surface`
    - *Level 1 (Section):* `surface-container-low`
    - *Level 2 (Card):* `surface-container-lowest` (This creates a soft "lift" effect organically).
- **Ambient Shadows:** When a floating effect is required (e.g., a "Course in Progress" pop-over), use a shadow with a 32px blur and 4% opacity. The shadow color must be a tinted version of `on-surface` (dark brown/grey) rather than pure black.
- **The Ghost Border:** If a divider is required for accessibility, use the `outline-variant` token at 15% opacity. Never use 100% opaque lines.

---

## 5. Components

### Buttons
- **Primary:** Gradient fill (`primary` to `primary_container`), `md` roundedness, white text. No border.
- **Secondary (Glass):** Semi-transparent `surface_container_highest` with a `backdrop-blur`.
- **Tertiary:** Text-only with an animated underline transition on hover.

### Educational Cards
- **Structure:** Use `surface-container-lowest` on a `surface-container-low` background. 
- **Details:** Forbid divider lines. Use `body-md` for descriptions and `label-sm` for metadata (e.g., "12 Lessons"), separated by 24px of vertical white space.

### Progress Indicators
- Use a thick (8px) track. The background is `surface-container-highest`, and the fill is a gradient from `secondary` to `secondary_fixed_dim`. 

### Input Fields
- **Style:** Underline-only or "Glass-fill" (semi-transparent white). 
- **State:** On focus, the label should shift to `primary` color and the background blur should intensify.

### Course Navigation List
- No dividers. Active items are indicated by a `primary_fixed` background with a subtle "inner glow" glass effect.

---

## 6. Do's and Don'ts

### Do:
- **Do** use generous white space. If a layout feels crowded, double the padding.
- **Do** use overlapping elements. A course image can "break the container" and overlap a headline to create a 3D editorial effect.
- **Do** use smooth, eased transitions (Cubic Bezier: 0.4, 0, 0.2, 1). Elements should "drift" into place, not snap.

### Don't:
- **Don't** use 1px black borders or harsh drop shadows.
- **Don't** use pure black (#000000) for text. Use `on-surface` (#1a1c1c) for a softer, more professional look.
- **Don't** use standard "Select" dropdowns. Design custom glassmorphic overlays that animate from the trigger point.
- **Don't** align everything to a rigid center. Use intentional asymmetry—place a headline on the left and a supporting "Glass" card slightly offset to the right.

---

## 7. Animation Principles
Every interaction must feel "liquid." 
- **Hover States:** Instead of a simple color change, use a subtle scale-up (1.02x) and an increase in the `backdrop-blur` value.
- **Page Transitions:** Content should fade in while sliding up by 20px to give the impression of a rising tide of information.