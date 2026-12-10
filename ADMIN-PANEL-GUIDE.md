# Krishna Outdoor — Admin Panel Guide

**Website:** krishnaoutdoor.in
**Admin Panel:** krishnaoutdoor.in/admin

This guide covers every feature in the admin panel. Use it to find where to edit any part of the website.

---

## Table of Contents

1. [Sidebar Menu Overview](#1-sidebar-menu-overview)
2. [Dashboard](#2-dashboard)
3. [Testimonials](#3-testimonials)
4. [Our Work (Campaigns)](#4-our-work-campaigns)
5. [Enquiries](#5-enquiries)
6. [Projects](#6-projects)
7. [Categories](#7-categories)
8. [Chats](#8-chats)
9. [Career](#9-career)
10. [Page Content (CMS)](#10-page-content-cms)
11. [SEO — SEO Meta (Per-Page SEO)](#11-seo--seo-meta-per-page-seo)
12. [SEO — SEO Settings (Site-Wide)](#12-seo--seo-settings-site-wide)
13. [SEO — Redirects](#13-seo--redirects)
14. [SEO — 404 Logs](#14-seo--404-logs)
15. [SEO — SEO Todos](#15-seo--seo-todos)
16. [Settings](#16-settings)
17. [Quick Reference: What to Edit Where](#17-quick-reference-what-to-edit-where)

---

## 1. Sidebar Menu Overview

When you log in to the admin panel, you will see these items in the left sidebar:

| Sidebar Item | What It Does |
|---|---|
| Dashboard | Overview of site stats |
| Testimonials | Add/edit/delete client testimonials |
| Our Work | Add/edit/delete campaign case studies |
| Enquiries | View form submissions from visitors |
| Admin Access | Manage admin users and permissions |
| Projects | Manage project entries |
| Categories | Manage media categories (Hoardings, Bus Ads, etc.) |
| Chats | View chatbot conversations |
| Career | Manage job listings and applications |
| Page Content | Edit headings (H1–H6), paragraphs, text blocks and internal links of any page |
| SEO | Submenu with: SEO Meta, SEO Settings, Redirects, 404 Logs, SEO Todos |
| Settings | Account settings, password, roles and permissions |

---

## 2. Dashboard

**Location:** Sidebar → Dashboard

Shows a summary of website activity.

---

## 3. Testimonials

**Location:** Sidebar → Testimonials

**What you can do:**
- View all client testimonials
- Add a new testimonial
- Edit an existing testimonial
- Delete a testimonial

**Fields when adding/editing:**

| Field | Required? | Description |
|---|---|---|
| Client Name | Yes | Name of the person giving the testimonial |
| Company Name | Optional | Their company name |
| Feedback / Testimonial | Yes | The testimonial text |
| Company Logo | Optional | Upload their company logo (png, jpg, jpeg, webp) |

**How to add a testimonial:**
1. Go to Sidebar → Testimonials
2. Click "Add Testimonial" (top right)
3. Fill in the fields
4. Click "Save"

---

## 4. Our Work (Campaigns)

**Location:** Sidebar → Our Work

This manages the campaign case studies shown on the "Our Work" page of the website. Each campaign gets its own detail page at `/projects/{campaign-name}`.

**What you can do:**
- View all campaigns in a table
- Add a new campaign
- Edit an existing campaign
- Delete a campaign
- Toggle campaign on/off (Status switch)
- **Edit SEO** for each campaign (title, description, etc.)

### Adding/Editing a Campaign

**Fields:**

| Field | Required? | Description |
|---|---|---|
| Campaign Name | Yes | Name of the campaign (e.g. "Kala-Kendra Bus Branding Campaign") |
| Tagline | Optional | Short tagline shown below the name |
| Media Type | Yes | Select: Transit, OOH, Print, etc. |
| City | Yes | City where the campaign ran |
| Paragraph | Optional | Description text for the case study page |
| Campaign Image | Yes (on create) | Main image for the campaign |
| Gallery Photos | Optional | Up to 8 extra photos shown on the case study page |

**How to add a campaign:**
1. Go to Sidebar → Our Work
2. Click "Add Campaign +" (top right)
3. Fill in all required fields
4. Upload the campaign image and optional gallery photos
5. Click "Save"

### Editing SEO for a Campaign

Each campaign has its own SEO settings (title, description, H1 heading, OG image, etc.).

**Two ways to access campaign SEO:**

**Way 1 — From the Campaign List (easiest):**
1. Go to Sidebar → Our Work
2. Find the campaign in the table
3. Click "Options" dropdown → "SEO Settings"
4. Edit the SEO fields (see [Section 11](#11-seo--seo-meta-per-page-seo) for field details)

**Way 2 — From the SEO section:**
1. Go to Sidebar → SEO → SEO Meta
2. Click the "Case Studies" tab at the top
3. Find your campaign and click "Edit"

---

## 5. Enquiries

**Location:** Sidebar → Enquiries

View all form submissions (enquiries, free site list requests, plan campaign requests) from website visitors. This is read-only — you cannot edit enquiries.

---

## 6. Projects

**Location:** Sidebar → Projects

Manage project entries. Similar to campaigns but for general projects.

---

## 7. Categories

**Location:** Sidebar → Categories

Manage media categories shown on the website (e.g. Hoardings, Bus Shelters, AMTS Bus, etc.).

Each category has:
- Name
- Parent category (optional, for sub-categories)
- Cover image / thumbnail
- Summary text

**SEO for categories:** Go to Sidebar → SEO → SEO Meta → "Categories" tab.

---

## 8. Chats

**Location:** Sidebar → Chats

View conversations from the website chatbot.

---

## 9. Career

**Location:** Sidebar → Career

View and manage career/job applications submitted through the careers page.

---

## 10. Page Content (CMS)

**Location:** Sidebar → Page Content

This is where you edit the **visible text** on any page of the website — headings (H1 to H6), paragraphs, text blocks, and internal links.

### How It Works

Every page has default text written in the code. The Page Content editor lets you override any heading or paragraph without changing the code. Your changes are saved in the database and applied automatically.

### What You Can Edit

The editor has four tabs at the top:

| Tab | What It Shows |
|---|---|
| Pages | All website pages (Home, About, Services, etc.) |
| Categories | Category pages |
| Case Studies | Campaign detail pages |
| Locations | Location pages |

### Editing a Page

1. Go to Sidebar → Page Content
2. Select the tab (Pages, Categories, etc.)
3. Find the page you want to edit
4. Click "Edit"

You will see four sections:

#### Section 1: Heading Structure
Shows the current heading hierarchy of the page (H1, H2, H3, etc.) as a tree. This is read-only — it helps you see how headings are organized.

#### Section 2: Headings & Paragraphs on the Page
This is where you edit the actual text. Each heading and paragraph appears in its own box.

- **H1** (red badge): The main page heading. Only one per page. Can also be edited from SEO → H1 Override field.
- **H2–H6** (blue badges): Sub-headings. You can change the text AND change the heading level (e.g. change an H3 to an H2).
- **Paragraph** (grey badge): Body text paragraphs. You can change the text.

**To edit:** Type your new text in the box. Leave empty to keep the original text.

**To reset:** Click "Reset to original" to remove your override and go back to the default text.

**Formatting in headings:** Use `<em>text</em>` to make text appear in the highlighted (red) color. Use `<br>` for a line break.

#### Section 3: Page Text Block
A large text area where you can add additional body text to the page. This text appears below the main page content. Useful for adding SEO-friendly content.

Supports:
- Plain text with blank lines between paragraphs
- HTML: `<p>`, `<h2>`–`<h6>`, lists (`<ul>`, `<ol>`), links (`<a>`)

#### Section 4: Related Pages (Internal Links)
Add up to 12 internal links that appear at the bottom of the page. Each link has:
- **Label**: The text shown for the link
- **URL**: The page URL (e.g. `/media/ooh`)

---

## 11. SEO — SEO Meta (Per-Page SEO)

**Location:** Sidebar → SEO → SEO Meta

This is where you edit the SEO settings for every page, category, campaign, and location.

### Tabs

| Tab | What It Shows |
|---|---|
| Pages | Home, About, Services, Contact, Our Work, Media pages, Keyword pages, etc. |
| Categories | All media categories |
| Case Studies | All campaigns |
| Locations | All location-specific pages |

### How to Edit SEO for a Page

1. Go to Sidebar → SEO → SEO Meta
2. Select the right tab
3. Find the page/item and click "Edit"

### SEO Edit Form — All Fields Explained

When you click "Edit" on any page, you will see these sections:

#### Search Result Preview
Shows how the page will appear in Google search results. Updates as you type.

#### SEO Checklist
Automatic checks that show green (✓) or red (✗):
- Meta title is 30–60 characters
- Meta description is 70–160 characters
- Focus keyword appears in the title
- Page is indexable
- Included in sitemap
- Share image available
- Schema JSON is valid

#### Basic SEO

| Field | Description |
|---|---|
| **Meta Title** | The title shown in Google search results and browser tab. Recommended ~60 characters. |
| **Meta Description** | The description shown below the title in Google results. Recommended ~160 characters. |
| **Meta Keywords** | Optional keywords for the page. Not used by Google but may be used by other search engines. |
| **Focus Keyword** | The main keyword you want this page to rank for. Used for the SEO checklist check. |
| **Canonical URL** | The preferred URL for this page. Set this to avoid duplicate content issues. Example: `https://krishnaoutdoor.in/about` |
| **H1 Override** | Override the main heading (H1) text on the page. If empty, the default heading from the code is used. |
| **Edit page content** | Button that opens the Page Content editor (see Section 10) for this page. |
| **Use Title As Written** | **ON**: The meta title is used exactly as you typed it. **OFF**: The title is placed into the template from SEO Settings (e.g. "Your Title \| Krishna Outdoor"). |
| **Robots Index** | **ON**: Search engines can show this page in search results. **OFF**: Page is hidden from search results. |
| **Robots Follow** | **ON**: Search engines can follow links on this page. **OFF**: Links on this page are not followed. |

#### Social Media (Open Graph & Twitter)

These fields control how the page looks when shared on Facebook, WhatsApp, LinkedIn, Twitter, etc.

| Field | Description |
|---|---|
| **OG Title** | Title shown when page is shared on social media. If empty, meta title is used. |
| **OG Type** | Usually "website" or "article". |
| **OG Description** | Description shown on social media. If empty, meta description is used. |
| **OG Image** | Image shown when page is shared. Upload a 1200×630 image for best results. If empty, the site-wide default OG image from SEO Settings is used. |
| **Twitter Card** | Usually "summary_large_image" for a large image card. |
| **Twitter Title** | Title for Twitter sharing. If empty, OG title or meta title is used. |
| **Twitter Description** | Description for Twitter. If empty, OG description or meta description is used. |
| **Twitter Image** | Image for Twitter. If empty, OG image is used. |

#### Schema / Structured Data

| Field | Description |
|---|---|
| **Schema JSON** | Advanced: Raw JSON-LD schema markup for this page. Must be valid JSON. Leave empty to use the automatic schema that the site generates. |

#### Sitemap

| Field | Description |
|---|---|
| **Exclude from Sitemap** | **ON**: This page will NOT appear in sitemap.xml. **OFF**: This page will appear in sitemap.xml (if Robots Index is also ON). |

#### Revision History

Every time you save SEO changes, the previous version is saved automatically. You can:
- See all previous versions with date, who saved it, and the meta title
- Click "Restore" to go back to any previous version

### Extra Features on the SEO List Page

| Button | What It Does |
|---|---|
| Content TODOs | Shows pages that need SEO attention |
| Export CSV | Download all SEO data as a CSV file |
| Import CSV | Upload a CSV file to update SEO data in bulk |

---

## 12. SEO — SEO Settings (Site-Wide)

**Location:** Sidebar → SEO → SEO Settings

These are **global settings** that apply to the entire website.

### Global Defaults

| Field | Description |
|---|---|
| **Site Name** | The name of the website (e.g. "Krishna Outdoor"). Used in title templates and schema. |
| **Title Template** | How page titles are formatted. Must contain `{page_title}`. Example: `{page_title} \| Krishna Outdoor` — this makes every page title end with "\| Krishna Outdoor". |
| **Description Template** | Fallback description for pages that have no meta description. Can use `{page_title}` and `{site_name}`. |
| **Default OG Image** | The default image used when a page is shared on social media and has no page-specific OG image. |
| **Favicon** | The small icon shown in browser tabs. Upload an .ico or .png file. |

### Tracking & Analytics

| Field | Description |
|---|---|
| **GSC Verification Code** | Google Search Console verification code. |
| **GA4 ID** | Google Analytics 4 measurement ID (e.g. G-XXXXXXXXXX). |
| **GTM ID** | Google Tag Manager container ID (e.g. GTM-XXXXXXX). |
| **WhatsApp Number** | WhatsApp number with country code (e.g. +91 98765 43210). Shows WhatsApp link in the header and on the free site list page. |
| **Facebook Pixel Code** | Full Facebook Pixel script code for tracking. |

### Custom Code

| Field | Description |
|---|---|
| **Head Custom Code** | Raw HTML/JS code injected into the `<head>` section of every page. Use for additional tracking scripts. |
| **Body Custom Code** | Raw HTML/JS code injected into the `<body>` section of every page. |
| **Organization Schema JSON** | Custom Organization schema. Leave empty to use the automatic one (name, logo, founding date 1985, social profiles). |
| **LocalBusiness Schema — Ahmedabad** | Custom LocalBusiness schema for the Ahmedabad office. Leave empty for automatic version. |
| **LocalBusiness Schema — Mumbai** | Custom LocalBusiness schema for the Mumbai office. Leave empty for automatic version. |

### Robots.txt

| Field | Description |
|---|---|
| **Robots.txt Content** | The content served at krishnaoutdoor.in/robots.txt. Controls which pages search engine crawlers can access. |

---

## 13. SEO — Redirects

**Location:** Sidebar → SEO → Redirects

Manage URL redirects. When you change a page URL or remove a page, set up a redirect so visitors and search engines are sent to the correct page.

**Fields:**

| Field | Required? | Description |
|---|---|---|
| Old URL | Yes | The old URL that visitors might still use (e.g. `/old-page`) |
| New URL | Yes | The new URL to redirect to (e.g. `/new-page`) |
| Type | Yes | 301 (permanent redirect) or 302 (temporary redirect). Use 301 for most cases. |
| Status | — | Toggle the redirect on or off |

**How to add a redirect:**
1. Go to Sidebar → SEO → Redirects
2. Click "Add Redirect"
3. Enter the old URL and new URL
4. Select 301 or 302
5. Click "Save"

---

## 14. SEO — 404 Logs

**Location:** Sidebar → SEO → 404 Logs

Shows all "Page Not Found" (404) errors that visitors encountered. Use this to find broken links and set up redirects for them.

Each entry shows:
- The URL that was not found
- When it happened
- How many times it happened

**Tip:** If you see a URL appearing many times in 404 logs, create a redirect for it (Section 13).

---

## 15. SEO — SEO Todos

**Location:** Sidebar → SEO → SEO Todos

Shows pages that need SEO attention — missing titles, missing descriptions, or other issues that should be fixed.

Also accessible from the SEO Meta list page via the "Content TODOs" button.

---

## 16. Settings

**Location:** Sidebar → Settings

Manage your admin account:

- **Account Settings** — Update your name and email
- **Password Settings** — Change your password
- **Role & Permissions** — Create roles and assign permissions to admin users

---

## 17. Quick Reference: What to Edit Where

Use this table to quickly find where to make a change:

### Page Content Changes

| What You Want to Change | Where to Go |
|---|---|
| H1 heading on any page | Sidebar → SEO → SEO Meta → find the page → Edit → "H1 Override" field |
| H1 heading on any page (alternative) | Sidebar → Page Content → find the page → Edit → change the H1 box |
| Any heading (H2–H6) text | Sidebar → Page Content → find the page → Edit → change the heading box |
| Any paragraph text | Sidebar → Page Content → find the page → Edit → change the paragraph box |
| Add extra text to a page | Sidebar → Page Content → find the page → Edit → "Page text block" section |
| Add internal links to a page | Sidebar → Page Content → find the page → Edit → "Related pages" section |

### SEO Changes

| What You Want to Change | Where to Go |
|---|---|
| Page title in Google results | Sidebar → SEO → SEO Meta → find the page → Edit → "Meta Title" |
| Page description in Google results | Sidebar → SEO → SEO Meta → find the page → Edit → "Meta Description" |
| Image when page is shared on WhatsApp/Facebook | Sidebar → SEO → SEO Meta → find the page → Edit → "OG Image" |
| Default share image for all pages | Sidebar → SEO → SEO Settings → "Default OG Image" |
| Title format (e.g. "Page \| Krishna Outdoor") | Sidebar → SEO → SEO Settings → "Title Template" |
| Hide a page from Google | Sidebar → SEO → SEO Meta → find the page → Edit → turn OFF "Robots Index" |
| Remove a page from sitemap | Sidebar → SEO → SEO Meta → find the page → Edit → turn ON "Exclude from Sitemap" |
| Google Analytics ID | Sidebar → SEO → SEO Settings → "GA4 ID" |
| Google Tag Manager ID | Sidebar → SEO → SEO Settings → "GTM ID" |
| Google Search Console verification | Sidebar → SEO → SEO Settings → "GSC Verification Code" |
| Facebook Pixel | Sidebar → SEO → SEO Settings → "Facebook Pixel Code" |
| WhatsApp number in header | Sidebar → SEO → SEO Settings → "WhatsApp Number" |
| robots.txt | Sidebar → SEO → SEO Settings → "Robots.txt Content" |
| URL redirects | Sidebar → SEO → Redirects → Add Redirect |
| Fix broken links (404 errors) | Sidebar → SEO → 404 Logs → check URLs → create redirects |

### Campaign / Our Work Changes

| What You Want to Change | Where to Go |
|---|---|
| Add a new campaign | Sidebar → Our Work → "Add Campaign +" |
| Edit campaign name, image, description | Sidebar → Our Work → Options → Edit Campaign |
| Campaign SEO (title, description, OG image) | Sidebar → Our Work → Options → SEO Settings |
| Campaign SEO (alternative path) | Sidebar → SEO → SEO Meta → "Case Studies" tab → Edit |
| Hide/show a campaign | Sidebar → Our Work → toggle the Status switch |
| Delete a campaign | Sidebar → Our Work → Options → Delete Campaign |

### Category Changes

| What You Want to Change | Where to Go |
|---|---|
| Add/edit/delete a category | Sidebar → Categories |
| Category SEO (title, description) | Sidebar → SEO → SEO Meta → "Categories" tab → Edit |
| Category page content (headings, text) | Sidebar → Page Content → "Categories" tab → Edit |

### Testimonials

| What You Want to Change | Where to Go |
|---|---|
| Add a testimonial | Sidebar → Testimonials → Add Testimonial |
| Edit/delete a testimonial | Sidebar → Testimonials → find it → Edit / Delete |

### Other

| What You Want to Change | Where to Go |
|---|---|
| Admin password | Sidebar → Settings → Password Settings |
| Add a new admin user | Sidebar → Admin Access |
| View enquiries from visitors | Sidebar → Enquiries |
| View chatbot conversations | Sidebar → Chats |
| View job applications | Sidebar → Career |

---

## Important Notes

1. **Changes are saved immediately.** When you click "Save", the change goes live on the website right away.

2. **SEO revision history.** Every time you save SEO changes, the previous version is saved. You can restore any old version from the "Revision History" section at the bottom of the SEO edit page.

3. **H1 heading.** Every page should have exactly one H1 heading. You can change it from two places:
   - SEO → SEO Meta → Edit → "H1 Override" field
   - Page Content → Edit → the H1 box at the top

4. **Title template.** When "Use Title As Written" is OFF (the default), your meta title is automatically formatted as "Your Title | Krishna Outdoor". Turn it ON only when you want the title to appear exactly as you typed it.

5. **OG Image (social sharing image).** When you share a page on WhatsApp or Facebook, the image shown is:
   - The page's OG Image (if uploaded), OR
   - The site-wide Default OG Image from SEO Settings

6. **Sitemap.** The sitemap at krishnaoutdoor.in/sitemap.xml updates automatically whenever you save SEO changes. You do not need to update it manually.

7. **Content changes are safe.** All your changes are stored in the database. Code updates and deployments will NOT remove your content changes.

---

*Last updated: 3 December 2026*
