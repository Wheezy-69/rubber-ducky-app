## Rubber Ducky UI Theme Changes

This document explains the UI and styling changes made to introduce a light yellow/white theme and reusable components.

---

## Global theme (`resources/css/app.css`)

**What changed**

- Updated the brand color variables inside `@theme`:
  - `--color-duck-primary` → warm yellow (`#eab308`) as the main brand color.
  - `--color-duck-primary-soft` → very light yellow (`#fef9c3`) used for subtle surfaces and backgrounds.
  - `--color-duck-accent` → bright yellow (`#facc15`) for accents and hover states.
  - `--color-duck-surface` → `#ffffff` to favor a clean white surface.
- Switched the `body` background from a dark slate to a light gradient:
  - `bg-gradient-to-b from-yellow-50 via-white to-yellow-100`.
  - Text color changed to a dark slate (`text-slate-900`) for readability.
- Introduced reusable component classes under `@layer components`:
  - `btn-duck-primary`: primary yellow button used for main actions.
  - `btn-duck-ghost`: subtle white/yellow button for secondary actions (like the header navigation).
  - `card-duck`: soft white card with a light yellow border and subtle hover shadow.
  - `badge-duck-muted`: small badge style aligned with the yellow palette (not yet widely used, but available).

**Why**

- Move the entire app onto a consistent yellow/white palette that matches the “rubber duck” theme.
- Improve contrast and readability on light backgrounds.
- Centralize button/card styles so that future pages can reuse them without repeating Tailwind utility chains.

---

## Layout shell (`resources/views/layouts/app.blade.php`)

**Header**

- Background swapped to the brand yellow (`bg-duck-primary`) with dark text for contrast.
- Kept the duck icon badge but ensured it sits on `bg-duck-accent` with dark text.
- Updated the subtitle text to a softer slate color (`text-slate-800/80`) to read well on yellow.
- Navigation links:
  - `Home` now uses `btn-duck-ghost` for a light secondary button feel.
  - `Log problem` uses `btn-duck-primary` for a clear call to action.

**Main area**

- Left largely unchanged structurally, but benefits visually from the global light background and card components used by the child views.

**Footer**

- Background switched from dark slate to a soft yellow (`bg-duck-primary-soft/80`) with a light border.
- Text is now medium gray (`text-slate-700`/`text-slate-500`) to stay readable on the lighter background.

**Why**

- The shell now visually matches the new light theme instead of fighting against it with a dark header/footer.
- Primary navigation actions are clearly styled and consistent with the rest of the app.

---

## Duckies index (`resources/views/duckies/index.blade.php`)

**What changed**

- Page heading and subheading:
  - Heading uses `text-slate-900` for high contrast.
  - Supporting text uses `text-gray-700`.
- “Log new session” button:
  - Replaced the long Tailwind class chain (blue button) with `btn-duck-primary`.
- Empty state:
  - Container changed from a plain white box with shadow to `card-duck` for consistency.
  - Copy color updated to `text-gray-800` to sit better on the light card.
  - The “Log your first problem” button now uses `btn-duck-primary`.
- Entry list:
  - Each entry wrapper now uses `card-duck p-4` instead of a manual white box with shadow.

**Why**

- Aligns the list page visuals with the new theme and shared components.
- Reduces duplication of Tailwind utility strings in favor of semantic component classes.
- Makes the empty state and list entries feel like part of the same design system.

---

## Duckies create (`resources/views/duckies/create.blade.php`)

**What changed**

- Form container:
  - Switched from `bg-white shadow rounded-lg` to `card-duck` for a consistent card look.
- Headline and intro text:
  - Heading now uses `text-slate-900`.
  - Intro text uses `text-gray-700` to better match the light background.
- Form labels:
  - Updated label colors from `text-gray-700` to `text-gray-800` for a bit more contrast.
- Actions:
  - “Save session” button now uses `btn-duck-primary` instead of a blue button.
  - “Cancel and go back” link keeps a simple text style but with a slightly darker hover (`hover:text-gray-900`).

**Why**

- Keeps the create form visually in sync with the index page and the header/footer.
- Ensures inputs and labels remain easy to read on the new light theme.
- Reuses the shared button style for consistency and easier future maintenance.

---

## How to extend or adjust

- **Adding new primary actions**
  - Use `class="btn-duck-primary"` for any main call-to-action buttons.
- **Adding secondary/quiet actions**
  - Use `class="btn-duck-ghost"` for secondary buttons, especially in navigation or less-critical actions.
- **Creating new cards/sections**
  - Wrap content in a container with `class="card-duck p-4"` (or `p-6`) for a consistent card appearance.
- **Tweaking colors**
  - If you want to nudge the yellow hue or brightness, adjust the four `--color-duck-*` variables in `resources/css/app.css` and rebuild with Vite.

