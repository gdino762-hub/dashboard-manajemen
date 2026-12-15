# DESIGN.md

This document is a mandatory design specification for every UI and
frontend task in this project. It is intentionally strict. Do not treat
it as inspiration or optional advice.

## 1. Authority and priority

Follow this priority order:

1.  The user's latest explicit instruction.
2.  A design reference, screenshot, mockup, or approved Figma file
    supplied by the user.
3.  This `DESIGN.md`.
4.  Existing project conventions, provided they do not conflict with the
    above.

Do not invent a new visual direction. Do not change this design system
because a different style seems more modern, attractive, or fashionable.

**Never change a design token, font, color, radius, spacing scale,
shadow, or component style without explicit user approval.**

If a user request conflicts with this file, explain the conflict briefly
and ask which instruction takes priority. Do not silently choose.

## 2. Required workflow before UI work

Before making any UI change:

1.  Inspect the project structure, framework, current pages, components,
    stylesheets, and installed dependencies.
2.  Read this file and any applicable project instructions.
3.  Find the existing design tokens and reusable components.
4.  Identify the exact scope of the requested change.
5.  Preserve existing behavior and layout outside that scope.
6.  If the user has not specified an essential visual decision and no
    approved reference or existing system resolves it, ask one concise
    question before implementing.

Do not perform a full redesign when the user requested a small change.

## 3. Fixed typography system

Use **Inter** as the only font family for the interface.

``` css
:root {
  --font-family: "Inter", sans-serif;
}
```

Rules:

-   Use Inter for headings, body text, navigation, buttons, forms,
    tables, and labels.
-   Do not mix in another font for decoration.
-   Do not use a display font, serif font, handwritten font, or
    monospace font for ordinary UI.
-   Monospace is permitted only for code, terminal output, and technical
    identifiers.
-   Do not use artificial letter spacing, all-caps text, or extremely
    thin font weights as decoration.
-   Use the following type scale unless the user or an approved
    reference explicitly requires otherwise.

  -------------------------------------------------------------------------
  Token                           Size               Weight Typical use
  --------------- -------------------- -------------------- ---------------
  `--text-xs`                     12px                  400 Metadata,
                                                            helper text

  `--text-sm`                     14px                  400 Secondary text,
                                                            labels

  `--text-base`                   16px                  400 Body text,
                                                            inputs

  `--text-lg`                     18px                  500 Emphasized body
                                                            text

  `--text-xl`                     20px                  600 Small section
                                                            heading

  `--text-2xl`                    24px                  600 Section heading

  `--text-3xl`                    30px                  600 Page heading

  `--text-4xl`                    36px                  650 Large page
                                                            heading, only
                                                            when
                                                            appropriate
  -------------------------------------------------------------------------

Use comfortable line height: approximately 1.5 for body text and
1.2--1.3 for headings. Do not make every heading large or bold.

If Inter is not already available, check the project's existing
font-loading approach. Do not add a new dependency or remote font
service without approval. Use a sans-serif fallback until the user
approves a font-loading change.

## 4. Fixed color system

Use this restrained neutral-and-blue palette as the project default. Do
not invent, rotate, or randomly select colors.

``` css
:root {
  /* Brand */
  --color-primary: #2563EB;
  --color-primary-hover: #1D4ED8;
  --color-primary-pressed: #1E40AF;
  --color-on-primary: #FFFFFF;

  /* Neutral surfaces */
  --color-background: #FFFFFF;
  --color-surface: #F8FAFC;
  --color-surface-raised: #FFFFFF;
  --color-border: #E2E8F0;

  /* Text */
  --color-text: #0F172A;
  --color-text-secondary: #475569;
  --color-text-muted: #64748B;
  --color-text-disabled: #94A3B8;

  /* Status */
  --color-success: #15803D;
  --color-warning: #B45309;
  --color-danger: #B91C1C;
  --color-info: #0369A1;

  /* Focus */
  --color-focus: #2563EB;
}
```

Color rules:

-   Blue is the only default brand/accent color.
-   Neutral colors provide the majority of the interface.
-   Use status colors only to communicate actual success, warning,
    error, or information states.
-   Do not use status colors as decorative accents.
-   Do not add gradients, neon colors, random accent colors, or
    multi-color palettes.
-   Do not use colored text where neutral text is clearer.
-   Do not use color alone to communicate meaning; pair it with text, an
    icon, or another clear indicator.
-   Maintain readable contrast for text and controls.
-   Hover, pressed, disabled, and focus states must use the defined
    palette or a clearly derived shade; do not introduce unrelated
    colors.

### Dark mode

Do not create a dark theme unless the user explicitly requests it or the
existing product already has an approved dark theme. If one exists,
inspect and preserve its established tokens. Do not automatically invert
colors or invent a second palette.

## 5. Fixed spacing and sizing system

Use a 4px base spacing scale. Prefer these tokens:

``` css
:root {
  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-5: 20px;
  --space-6: 24px;
  --space-8: 32px;
  --space-10: 40px;
  --space-12: 48px;
  --space-16: 64px;
}
```

Rules:

-   Use the scale consistently for gaps, padding, and margins.
-   Do not add arbitrary spacing values when a token is suitable.
-   Do not compress content to make a layout look dense.
-   Do not add large empty areas merely for visual effect.
-   Page width and content density must follow the actual task and
    existing project layout.

## 6. Fixed shape and elevation system

Use these defaults:

``` css
:root {
  --radius-sm: 4px;
  --radius-md: 8px;
  --radius-lg: 12px;
  --radius-pill: 9999px;

  --shadow-sm: 0 1px 2px rgb(15 23 42 / 0.06);
  --shadow-md: 0 4px 12px rgb(15 23 42 / 0.08);
}
```

Rules:

-   Use small or medium radii for most controls and containers.
-   Reserve pill shapes for elements that are genuinely pill-shaped,
    such as compact status chips.
-   Do not make every element a rounded card.
-   Use shadows sparingly to show hierarchy, not as decoration.
-   Do not add glowing borders, glassmorphism, heavy blur, or layered
    shadows by default.
-   Do not add borders or divider lines unless they improve grouping,
    structure, or readability, or the user requests them.

## 7. Component rules

-   Reuse existing project components before creating new ones.
-   Keep buttons, inputs, navigation, cards, tables, and dialogs
    visually consistent.
-   Use clear primary, secondary, and destructive action styles.
-   Every visible interactive element must work.
-   Do not create decorative controls that look interactive.
-   Do not add UI libraries, icon packs, or animation dependencies
    without approval.
-   Use the project's existing icon library if one is already installed.
-   Do not use emoji as interface icons.
-   Do not replace supplied logos, images, or brand assets.

## 8. Layout rules

-   Build the layout around the user's actual task and content.
-   Make the primary action easy to identify.
-   Use consistent alignment and spacing.
-   Use cards only when they create a useful content grouping.
-   Do not force every section into a card.
-   Do not use the predictable AI landing-page formula (oversized hero,
    gradient background, three feature cards, testimonials, and repeated
    CTA) unless the product genuinely requires it.
-   Do not add sections, navigation items, dashboards, charts, metrics,
    or features that the user did not request.
-   Do not fabricate testimonials, customer logos, usage statistics,
    ratings, or business claims.

## 9. Anti-AI-slop rules

The following are prohibited by default:

-   Random gradients, glowing effects, glassmorphism, decorative blobs,
    and floating shapes.
-   Oversized headings unrelated to content hierarchy.
-   Excessive cards, pills, badges, icons, and nested containers.
-   Unnecessary animations, parallax, scroll effects, and autoplay
    media.
-   Generic marketing phrases and filler copy.
-   Repeated section patterns that do not fit the content.
-   Fake data or placeholder content presented as real.
-   Visual complexity added only to make the page look impressive.

A visual effect may be used only when the user requests it, an approved
reference contains it, or a specific usability need justifies it. When
in doubt, leave it out.

## 10. Responsive design

-   Support the project's required desktop, tablet, and mobile widths.
-   Do not simply shrink the desktop layout.
-   Reflow content in a sensible reading order.
-   Prevent horizontal overflow.
-   Keep controls usable with touch.
-   Check navigation, forms, tables, dialogs, and menus at narrow
    widths.
-   Preserve the same typography and color system across breakpoints.
-   Do not invent a separate mobile visual identity.

## 11. Accessibility and interaction

-   Use semantic HTML and correctly associated form labels.
-   Provide visible keyboard focus states.
-   Ensure sufficient contrast.
-   Provide hover, focus, active, disabled, loading, and error states
    where applicable.
-   Do not rely on hover alone.
-   Respect reduced-motion preferences.
-   Use meaningful alt text for informative images and empty alt text
    for decorative images.
-   Motion must communicate state or feedback; it must not obstruct the
    task.

## 12. Existing projects and approved references

For an existing product, its established and approved design system
takes precedence over the default tokens in this file. Do not overwrite
a mature existing design system with this default palette or type scale.

For a new project with no approved visual identity, use the fixed tokens
in this file.

When the user supplies a screenshot, mockup, or Figma reference:

-   Treat it as the source of truth for the requested area.
-   Match structure, hierarchy, proportions, and behavior.
-   Keep this file's tokens for details not specified by the reference.
-   If the reference clearly conflicts with a fixed token, ask before
    changing the token globally. A local, reference-specific exception
    may be made only for the requested area and must not silently alter
    the global system.

## 13. Change control

The agent must not independently change:

-   Font family or type scale.
-   Brand or status colors.
-   Spacing scale.
-   Border radii or shadows.
-   Global component styles.
-   Overall visual direction.
-   Dark-mode behavior.

A change to any of these requires explicit user approval. Do not
interpret a vague request such as "make it better" or "make it modern"
as permission to replace the design system. First explain the proposed
change and ask for approval.

## 14. Completion checklist

Before reporting a UI task as complete, verify:

-   [ ] The requested scope was followed.
-   [ ] No unapproved design direction or token was introduced.
-   [ ] Inter and the defined type scale were used.
-   [ ] The defined color palette was used.
-   [ ] Spacing, radii, and shadows follow the tokens.
-   [ ] Existing components and project conventions were reused.
-   [ ] No unnecessary sections, effects, dependencies, or fake content
    were added.
-   [ ] Mobile and desktop layouts were checked where possible.
-   [ ] Interactive elements work.
-   [ ] Accessibility basics were checked.
-   [ ] Only relevant files were changed.

If a check was not performed, say so. Never claim that a page was tested
when it was not.

## 15. Required final report

At the end of a design task, report briefly:

1.  What was changed.
2.  Which user instructions and references were followed.
3.  Whether the fixed design tokens were preserved.
4.  What screen sizes and interactions were actually tested.
5.  Any unresolved decision or limitation.

Do not use words such as "stunning," "beautiful," "modern," or
"professional" as a substitute for describing concrete implementation
decisions.

------------------------------------------------------------------------

**Non-negotiable rule:** The agent implements the user's design
direction. It does not create its own design direction without
permission.
