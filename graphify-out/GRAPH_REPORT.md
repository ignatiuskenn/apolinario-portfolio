# Graph Report - my-portfolio  (2026-11-29)

## Corpus Check
- 51 files · ~17,594 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 21 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)
- WARNING: 21 of 101 files seen (21%) have no supported extractor and are missing from this graph entirely. It may look complete while representing only part of the codebase.

## Summary
- 293 nodes · 327 edges · 42 communities (16 shown, 26 thin omitted)
- Extraction: 89% EXTRACTED · 11% INFERRED · 1% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.88)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `132c58e9`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Composer Dependencies & Autoload
- User Model & Core Config
- Coursera Technical Certifications
- Frontend Build & Vite Config
- Database Migrations & Tables
- Portfolio Resume & Projects
- Chatbot Controller & Bootstrap
- Desk Workstation & Gear
- Home Page & Section Views
- Composer Lifecycle Scripts
- Frontend Chat & Theme JS
- Urban & TOPS Cebu Gallery
- Application Service Provider
- Composer Plugin Config
- Waterfall & Coastal Gallery
- Feature Test Suite
- Personal Branding Portraits
- App Layout & Partials
- Unit Test Suite

## God Nodes (most connected - your core abstractions)
1. `Kenn Ignatius P. Apolinario` - 10 edges
2. `Laravel Framework` - 10 edges
3. `scripts` - 9 edges
4. `Introduction to Web Development with HTML, CSS, JavaScript (Course Certificate)` - 9 edges
5. `User` - 8 edges
6. `require-dev` - 8 edges
7. `Multi-Screen Desk Workstation Setup` - 8 edges
8. `Interfacing with the Arduino (Course Certificate)` - 7 edges
9. `The Arduino Platform and C Programming (Course Certificate)` - 7 edges
10. `Introduction to Data Analytics (Course Certificate)` - 6 edges

## Surprising Connections (you probably didn't know these)
- `ENVY: Athletic & Streetwear E-Commerce Store` --references--> `Laravel Framework`  [INFERRED]
  public/Kenn_Ignatius_Apolinario_Resume.pdf → README.md
- `Online Catering Ordering & Management System` --references--> `Laravel Framework`  [INFERRED]
  public/Kenn_Ignatius_Apolinario_Resume.pdf → README.md
- `Personal Portfolio Website` --references--> `Laravel Framework`  [INFERRED]
  public/Kenn_Ignatius_Apolinario_Resume.pdf → README.md
- `Wi-Fi-Controlled Multi-Mode Robotic Car` --conceptually_related_to--> `Real-Time Event Broadcasting`  [INFERRED]
  public/Kenn_Ignatius_Apolinario_Resume.pdf → README.md
- `Personal Portfolio Website` --references--> `Robots.txt Open Crawler Policy`  [INFERRED]
  public/Kenn_Ignatius_Apolinario_Resume.pdf → public/robots.txt

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Laravel Core Framework Capabilities** — readme_laravel_framework, readme_routing_engine, readme_di_container, readme_eloquent_orm, readme_queues, readme_broadcasting [EXTRACTED 1.00]
- **Kenn Ignatius Apolinario Coursera Certification Portfolio** — public_images_certifications_analysis_for_business_systems_kenn_ignatius_apolinario, public_images_certifications_analysis_for_business_systems_coursera, public_images_certifications_analysis_for_business_systems_certificate, public_images_certifications_arduino_platform_c_certificate, public_images_certifications_guided_website_development_certificate, public_images_certifications_interfacing_arduino_certificate, public_images_certifications_intro_data_analytics_certificate, public_images_certifications_intro_web_development_certificate [EXTRACTED 1.00]
- **Web Development Certification Track** — public_images_certifications_guided_website_development_certificate, public_images_certifications_intro_web_development_certificate, public_images_certifications_guided_website_development_web_development, public_images_certifications_intro_web_development_html_css_javascript [INFERRED 0.85]
- **JBL Wireless Audio Gear** — public_images_gear_headphone_jbl_wireless, public_images_gear_speaker_jbl_bluetooth, public_images_gear_headphone_brand_jbl [INFERRED 0.85]
- **Laravel-Powered Portfolio Projects** — public_kenn_ignatius_apolinario_resume_project_catering, public_kenn_ignatius_apolinario_resume_project_robotic_car, public_kenn_ignatius_apolinario_resume_project_envy, public_kenn_ignatius_apolinario_resume_project_portfolio, readme_laravel_framework [INFERRED 0.95]
- **UCI Arduino and Embedded Systems Track** — public_images_certifications_arduino_platform_c_certificate, public_images_certifications_interfacing_arduino_certificate, public_images_certifications_arduino_platform_c_university_of_california_irvine, public_images_certifications_arduino_platform_c_ian_harris, public_images_certifications_arduino_platform_c_arduino [INFERRED 0.95]
- **Waterfall Bamboo Bridge Photo Series** — public_images_gallery_1_photo, public_images_gallery_2_photo, public_images_gallery_1_waterfall_bridge [INFERRED 0.95]
- **Coastal Mint-Green Footbridge Photo Series** — public_images_gallery_3_photo, public_images_gallery_4_photo, public_images_gallery_5_photo, public_images_gallery_3_coastal_footbridge [INFERRED 0.95]
- **TOPS Cebu and City Streetwear Photo Series** — public_images_gallery_6_photo, public_images_gallery_7_photo, public_images_gallery_8_photo, public_images_gallery_9_photo, public_images_gallery_7_tops_cebu, public_images_gallery_6_monochrome_streetwear [INFERRED 0.95]
- **Multi-Screen Desk Workstation Hardware** — public_images_gear_full_setup_workstation, public_images_gear_laptop_acer_nitro, public_images_gear_monitor_skyworth_h24g30f, public_images_gear_keyboard_compact_mechanical, public_images_gear_mouse_fps_gaming, public_images_gear_tablet_keyboard_stylus [INFERRED 0.95]

## Communities (42 total, 26 thin omitted)

### Community 0 - "Composer Dependencies & Autoload"
Cohesion: 0.06
Nodes (30): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+22 more)

### Community 1 - "User Model & Core Config"
Cohesion: 0.11
Nodes (3): User, UserFactory, DatabaseSeeder

### Community 2 - "Coursera Technical Certifications"
Cohesion: 0.13
Nodes (24): Business Systems Analysis, Analysis for Business Systems (Course Certificate), Coursera, Ken Reily (Associate Professor, Carlson School of Management), Kenn Ignatius Apolinario, University of Minnesota, Arduino Platform, C Programming (+16 more)

### Community 3 - "Frontend Build & Vite Config"
Cohesion: 0.13
Nodes (19): devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7, private (+11 more)

### Community 4 - "Database Migrations & Tables"
Cohesion: 0.16
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 5 - "Portfolio Resume & Projects"
Cohesion: 0.12
Nodes (19): Kenn Ignatius P. Apolinario, Coursera Technical Certifications, ATLAS: Attendance Tracking, Logging & Analytics System, Online Catering Ordering & Management System, ENVY: Athletic & Streetwear E-Commerce Store, Ollie – Local Food Delivery App, Personal Portfolio Website, Wi-Fi-Controlled Multi-Mode Robotic Car (+11 more)

### Community 6 - "Chatbot Controller & Bootstrap"
Cohesion: 0.13
Nodes (4): ChatbotController, Controller, {closure#1}(), {closure#2}()

### Community 7 - "Desk Workstation & Gear"
Cohesion: 0.16
Nodes (15): Lavender Triple-Camera Smartphone, Samsung Galaxy A-Series Smartphone (Uncertain Model), Multi-Screen Desk Workstation Setup, JBL, JBL Wireless On-Ear Headphones, 96-Percent White and Teal Mechanical Keyboard, Acer Nitro Gaming Laptop, Acer Nitro (+7 more)

### Community 8 - "Home Page & Section Views"
Cohesion: 0.20
Nodes (9): layouts.app, sections.certifications, sections.education, sections.experience, sections.gallery, sections.gear, sections.hero, sections.projects (+1 more)

### Community 9 - "Composer Lifecycle Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 10 - "Frontend Chat & Theme JS"
Cohesion: 0.17
Nodes (7): addMessage(), addThinkingIndicator(), closeDrawer(), formatTime(), openAskModal(), removeThinkingIndicator(), sendPrompt()

### Community 11 - "Urban & TOPS Cebu Gallery"
Cohesion: 0.43
Nodes (8): Black Jacket and Charcoal Denim Streetwear, Gallery Photo 6: Golden Hour Rooftop Turf, Gallery Photo 7: TOPS Cebu Plaza Portrait, TOPS Cebu Overlook Complex, Panoramic Cebu City and Sea View, Gallery Photo 8: Cebu City Skyline Overlook, Gallery Photo 9: Tree-Lined Urban Sidewalk Walk, Tree-Lined Commercial District Streetscape

### Community 13 - "Composer Plugin Config"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 14 - "Waterfall & Coastal Gallery"
Cohesion: 0.43
Nodes (7): Gallery Photo 1: Waterfall Bamboo Bridge Pose, Tropical Waterfall and Bamboo Log Bridge, Gallery Photo 2: Waterfall Bridge Front Portrait, Coastal Mint-Green Footbridge and Island, Gallery Photo 3: Coastal Green Bridge Steps, Gallery Photo 4: Arched Light Tunnel Bridge, Gallery Photo 5: Turquoise Sea Pavilion Profile

### Community 16 - "Personal Branding Portraits"
Cohesion: 0.53
Nodes (6): Black Suit, White Dress Shirt, and Black Tie, Portfolio Owner Personal Branding (Kenn), Kenn Formal Headshot Portrait (kenn.png), Plain White Studio Background, Portfolio Profile Avatar Asset, Profile Formal Headshot Portrait (profile.png)

### Community 19 - "App Layout & Partials"
Cohesion: 0.50
Nodes (3): partials.chatbot, partials.footer, partials.navbar

## Ambiguous Edges - Review These
- `Samsung Galaxy A-Series Smartphone (Uncertain Model)` → `Lavender Triple-Camera Smartphone`  [AMBIGUOUS]
  public/images/gear/cellphone.jpg · relation: references
- `Huawei MatePad Series Tablet (Uncertain Model)` → `Tablet with White Keyboard Cover and Stylus`  [AMBIGUOUS]
  public/images/gear/tablet.jpg · relation: references

## Knowledge Gaps
- **40 isolated node(s):** `layouts.app`, `sections.hero`, `sections.projects`, `sections.experience`, `sections.tech-stack` (+35 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 144 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **26 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `scripts` connect `Composer Lifecycle Scripts` to `Composer Dependencies & Autoload`?**
  _High betweenness centrality (0.008) - this node is a cross-community bridge._
- **Are the 3 inferred relationships involving `Laravel Framework` (e.g. with `Online Catering Ordering & Management System` and `ENVY: Athletic & Streetwear E-Commerce Store`) actually correct?**
  _`Laravel Framework` has 3 INFERRED edges - model-reasoned connections that need verification._
- **What connects `layouts.app`, `sections.hero`, `sections.projects` to the rest of the system?**
  _40 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Composer Dependencies & Autoload` be split into smaller, more focused modules?**
  _Cohesion score 0.06451612903225806 - nodes in this community are weakly interconnected._
- **Why does `require-dev` connect `Composer Plugin Config` to `Composer Dependencies & Autoload`?**
  _High betweenness centrality (0.007) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Samsung Galaxy A-Series Smartphone (Uncertain Model)` and `Lavender Triple-Camera Smartphone`?**
  _Edge tagged AMBIGUOUS (relation: references) - confidence is low._
- **What is the exact relationship between `Huawei MatePad Series Tablet (Uncertain Model)` and `Tablet with White Keyboard Cover and Stylus`?**
  _Edge tagged AMBIGUOUS (relation: references) - confidence is low._