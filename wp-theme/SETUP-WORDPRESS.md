# Aakam WordPress theme — setup and daily use

The file to upload is **`aakam-theme.zip`** (in this folder).

## 1. One-time setup on Hostinger

The domain is in one Hostinger account and the Premium hosting is in another.

**In the hosting account (Premium):**

1. hPanel → **Websites → Add website → WordPress**.
2. Choose **Use an existing domain** and type `aakamworkforcesolution.com`.
3. Finish the installer. Pick a strong admin password and keep it in a password manager.
4. Note the server **IP address** shown on the website's dashboard.

**In the domain account:**

5. **Domains → aakamworkforcesolution.com → DNS / Nameservers → DNS records**.
6. Set the **A** record `@` to the IP from step 4. Make sure `www` is a **CNAME** to `aakamworkforcesolution.com`.
7. Do **not** change nameservers, and do **not** touch the **MX, SPF (TXT), DKIM or DMARC** records — they keep the info@ email working.

**Back in the hosting account (after 1–4 hours):**

8. **Security → SSL** → install the free SSL. Turn on **Force HTTPS**.

## 2. Install the theme

1. Log in at `https://aakamworkforcesolution.com/wp-admin`.
2. **Appearance → Themes → Add New Theme → Upload Theme** → choose `aakam-theme.zip` → **Install Now** → **Activate**.
3. That's it. On activation the theme creates:
   - Pages: Home, Services, Gallery, About Us, Blog, Contact, Sign In, Privacy Policy
   - The main menu and footer menu
   - 6 services, 7 FAQs, 4 gallery photos and 3 starter blog posts
   - Short post addresses (`/post-name/`), and sets Home as the front page and Blog as the posts page

## 3. Recommended plugins

**Plugins → Add New**, install and activate:

| Plugin | Why |
|---|---|
| **WP Mail SMTP** | So contact-form emails reliably reach info@. Connect it to the Hostinger email account. |
| **Rank Math SEO** | Page titles, meta descriptions, sitemap, Google Search Console. |
| **LiteSpeed Cache** | Speed (Hostinger runs LiteSpeed). |
| **Wordfence Security** | Login protection and firewall. |
| **UpdraftPlus** | Automatic backups (connect Google Drive). |

## 4. What the client edits, and where

| To change… | Go to… |
|---|---|
| **Write a blog post** | **Posts → Add New Post**. Type the title and text, set a **Featured image** (right side), pick a **Category**, write a short **Excerpt**, then **Publish**. It appears on the Blog page and in "Latest from our blog" on the Home page. |
| **Schedule a post for later** | In the post, click the date next to **Publish** and pick a future date. |
| Phone, WhatsApp, email, office, LinkedIn, Instagram | **Appearance → Customize → Aakam settings → Contact details** |
| Home page top section (heading, gold word, buttons, picture in the circle, "5+ yrs" box) | **Appearance → Customize → Aakam settings → Home page top section** |
| "Why Aakam Workforce Solution?" points on Home | **Pages → Home** |
| Services (Home and Services pages, footer, contact form list) | **Services** in the left menu. "Order" (Page Attributes box) sets the order. |
| FAQs (bottom of Home page) | **FAQs** in the left menu. Choose the group (General / Job seekers / Contact) on the right. |
| About Us, Gallery, Privacy Policy text and photos | **Pages → (page name)** |
| Big heading, small label and intro text on any page banner | Open the page → right side: **Page banner** box (heading, label) and **Excerpt** (intro text) |
| Menu items | **Appearance → Menus** |
| Logo / site icon | **Appearance → Customize → Site Identity** |
| Google Analytics ID | **Appearance → Customize → Aakam settings → Google Analytics** |

**Contact form messages** are emailed to the email in Customizer **and** saved under **Enquiries** in the left menu, so nothing is lost even if an email fails.

### Card styles in the editor

On pages like About Us, select a **Group** block, then **Block → Styles** to switch between **White card, Wine card, Deep wine card, Gold card**. Paragraphs have **Small gold label** and **Big number** styles. The Gallery block has a **Bento gallery** style.

## 5. Daily blog routine (2 minutes)

1. **Posts → Add New Post**
2. Title → write → add one image inside the post if needed
3. Right side: **Featured image**, **Category**, **Excerpt** (1–2 sentences)
4. **Publish** (or schedule)

Tip: give a busy client an **Author** account (**Users → Add New → Role: Author**) so they can post blogs but cannot change the design or settings.
