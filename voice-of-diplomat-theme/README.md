# Voice of Diplomat - WordPress Elementor-Based Magazine Theme

Welcome to the **Voice of Diplomat** theme, a premium, high-caliber WordPress theme specifically designed for diplomatic magazines, international relations journals, foreign policy briefings, and global political news agencies.

This theme is optimized for seamless integration with the **Elementor Page Builder** while providing high-performance native fallback layouts for standard posts, pages, archives, and custom media formats.

---

## 🌟 Core Features

- 🏛️ **Diplomatic & Editorial Design**: Sophisticated styling using a professional Deep Blue (`#1a365d`) and Crimson Crimson Red (`#c53030`) color palette.
- 🎬 **Advanced Video Post Integration**: Native template rendering for Video Post Formats (`content-video.php`) that extracts and embeds YouTube/Vimeo/Self-Hosted video layers directly at the top of the article.
- ⚡ **Breaking News Ticker**: Built-in, fully-queryable sliding marquee to showcase hot topics, global breaking announcements, or live video reports.
- 🗂️ **Modern Three-Column Responsive Footer**: Widget-ready footer featuring a built-in "About Voice of Diplomat" bio, list of recent features, and a dedicated Video Hub redirection card.
- 🎨 **Elementor Page Builder Compatible**: Fully responsive, with clean support for custom page building, including 2 pre-packaged ready-to-import layout modules for the homepage and video broadcasts.

---

## 📂 File Structure

```text
voice-of-diplomat-theme/
├── elementor-layouts/
│   ├── homepage-editorial-block.json  <-- Elementor JSON section for the magazine grid
│   └── video-showcase-section.json    <-- Elementor JSON section for Dark video feeds
├── js/
│   └── navigation.js                  <-- Fully accessible mobile menu controller
├── template-parts/
│   ├── content-video.php              <-- Beautiful video loop card rendering
│   └── navigation.php                 <-- Navigation logic and dynamic fallbacks
├── archive.php                        <-- Category, Tag, Author list archive pages
├── footer.php                         <-- Professional global footer
├── functions.php                      <-- Theme configurations, sidebars, video extractor
├── header.php                         <-- Global head, navigation bar, and ad spaces
├── index.php                          <-- Standard fallback post feed layout
├── page.php                           <-- Static pages with Elementor layout support
├── sidebar.php                        <-- Dual main/video category widget fallback
├── single.php                         <-- Singular analysis & editorial pages
└── style.css                          <-- Main stylesheet with responsive grids
```

---

## ⚙️ Installation & Setup Guide

### 1. Installation
1. Compress the entire `voice-of-diplomat-theme/` folder into a `.zip` archive:
   ```bash
   zip -r voice-of-diplomat-theme.zip voice-of-diplomat-theme/
   ```
2. Log in to your WordPress Admin Dashboard.
3. Navigate to **Appearance > Themes > Add New > Upload Theme**.
4. Choose the `voice-of-diplomat-theme.zip` file and click **Install Now**.
5. Once uploaded, click **Activate**.

### 2. Plugin Dependencies
For a fully automated experience matching the design criteria, we recommend installing:
- **Elementor Page Builder**: For drag-and-drop editorial layout modifications.
- **FontAwesome / Bootstrap Icons**: Included natively, but plugins provide easy dashboard shortcode entry.

### 3. Video Post Setup
To create video posts that render in the specialized diplomatic dark-mode container:
1. When writing a post, set the **Post Format** inside the Gutenberg sidebar to **Video**.
2. Add a custom field named `video_url` with the YouTube or Vimeo link (e.g., `https://www.youtube.com/watch?v=XXXXXX`).
3. Alternatively, simply insert the video URL as the first item in the standard WordPress editor content block. The custom parser in `functions.php` will automatically detect, extract, and embed it!

### 4. Importing Elementor JSON Layouts
We have provided two custom layout blocks inside the `elementor-layouts/` directory to help you assemble your pages immediately:

#### A. Homepage Editorial Block (`homepage-editorial-block.json`)
- Displays a major 2/3 column layout: left-hand latest stories list and a right-hand sidebar highlighting global analysis pieces.
- Highly professional styling matching premium news agency setups.

#### B. Diplomatic Video Showcase Section (`video-showcase-section.json`)
- A beautiful Dark Mode grid section optimized for high-impact diplomatic videos.
- Includes image overlays, play icons, and subtle typography alignments.

**To Import:**
1. Navigate to **Templates > Saved Templates** in WordPress Admin.
2. Click **Import Templates** at the top of the screen and select one of the JSON files.
3. Edit any page with Elementor, open the Template Folder library, and insert your new section directly!

---

## 🛠️ Developer Customization
You can easily adjust the theme colors by overriding the following hex codes in `style.css`:
- **Primary Diplomatic Deep Blue**: `#1a365d`
- **Breaking News Crimson Red**: `#c53030`
- **Dark Broadcast Background**: `#0f1d3a`
- **Neutral Light Background**: `#f7f9fa`
