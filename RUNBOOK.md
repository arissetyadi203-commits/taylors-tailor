# Runbook: Using AI to Build the Taylor’s Tailor Digital Tailoring Platform

**Dec 8, 2026 (Updated Dec 15, 2026) · GROUP 1**  
**Course:** Artificial Intelligence for Information Systems · **Lecturer:** Andi Pujo Rahadi  
**Group 1 Members:** ABD Wahid, Aris Setyadi, Jesi Chong  
**Repository:** https://github.com/arissetyadi203-commits/taylors-tailor  
**Live Demo:** https://taylors-tailor-production.up.railway.app/

---

## About this runbook

This runbook shows, step by step, how a project group can use Claude (and supporting coding assistants) as a working partner to design, build, test, and document a web platform for a made-to-measure tailoring business. It follows the format of the example runbook provided by the lecturer: numbered steps, a copy-ready prompt for each, a check you perform yourself, and the evidence you keep. *[Add class/section code here if required.]*

**The case.** A bespoke tailor cuts every garment to one customer’s body. One order can hold several garments (for example a suit, a shirt, and trousers), and each garment passes through five stages: `measure`, `cut`, `sew`, `fitting`, `finishing`. When orders are tracked on paper, in chat messages, or from memory, the shop cannot say which stage each garment is in, customers keep asking about progress, body measurements get lost or re-taken, nobody can see the order queue, and fabric stock is noticed only when it runs out. Check this description against what you actually observe at the shop in Part 1, and replace it with your own findings.

**Your goal.** Build a working, demonstrable web application with three parts: a customer storefront (browse, order, track, submit measurements), a studio dashboard for staff (queue, production stages, payments, stock), and the database behind both. One rule shapes the whole design: **an order can ship only after every garment in it is finished.**

**Reference implementation.** The group’s current build uses the following stack and brand rules. Your own choices may differ, but state them in Part 0.

| Layer | Choice |
| --- | --- |
| Front end | HTML5, Tailwind CSS (CDN), vanilla JavaScript (`assets/app.js`, `assets/i18n.js`, native Web Animations API in `assets/motion.js`) |
| Back end | Native PHP with PDO prepared statements |
| Database | MySQL (run locally with XAMPP or Docker Compose, and deployed online with Railway MySQL) |
| Deployment & CI | XAMPP (Windows), Docker (`Dockerfile`, `docker-compose.yml`), Railway (`tools/init_db.php`), GitHub Actions (`.github/workflows/ci.yml`) |
| Roles | Customer (guest, or optional account), Cashier, Admin |
| Brand | “The Outlaw” / Taylor’s Tailor Atelier: warm ivory/linen background (`#f8f7f3`), warm sand surfaces (`#eae8df`), amber/brass gold accents, charcoal buttons (`#242821`), Playfair Display headings, DM Sans body text, Bento-grid cards, mobile-first |

**How this runbook maps to the project.**

| Runbook part | Build phase | Main evidence produced |
| --- | --- | --- |
| Part 0 – Set up the Claude Project | – | Project with instructions and knowledge files |
| Part 1 – Understand the problem | Before Phase 1 | Domain primer, stakeholder map, interview synthesis, product brief |
| Part 2 – Process and data | Phase 1 | As-is and to-be process, user stories, data inventory, synthetic test data |
| Part 3 – Solution design | Phases 1–5 | Architecture, data model, role matrix, design-decision log |
| Part 4 – Build | Phases 1–9 | Running application, setup guide, prompt log per phase, Docker/Railway deployment |
| Part 5 – Evaluate and govern | All phases | Test results, CI & E2E evidence, risk register, privacy and oversight plan |
| Part 6 – Present and reflect | – | Report, demo, defense, AI-use disclosure |

**Three rules that apply to every step.**

- **AI assists; you decide and you verify.** Anything an AI says about laws, payment providers, shipping rules, or how a shop works must be checked against a real source. Treat every generated file as untested until you have run it yourself.
- **No real personal data.** Customer names, phone numbers, addresses, and body measurements are personal data. Never paste real ones into an AI tool or into your test database. Use synthetic customers with emails ending in `@example.invalid`.
- **Keep evidence.** Save your prompts, the outputs, what you changed, and a copy of the project folder after each phase. The grade depends on this evidence, not on polished AI text.

---

## Part 0 – Set up the Claude Project

A Claude Project is a workspace where every chat shares the same project instructions and knowledge files. Set it up once per group so every teammate gets consistent answers and each phase builds on the last.

### Step 0.1 – Create the Project

- In Claude, open **Projects** and create a new project.
- Name it `TaylorsTailor - GROUP 1`.
- Add a one-line description: `Taylor’s Tailor – web platform for a made-to-measure tailor, group project.`
- If your plan allows sharing, add every member. If not, one member owns the Project and exports outputs to a shared folder after each session.

### Step 0.2 – Paste the project instructions

Copy the template into the Project’s instructions field and update the current phase as you progress:

```text
ROLE
You are a teaching assistant and senior full-stack developer supporting a student group
in the course 'Artificial Intelligence for Information Systems'. The lecturer is Andi Pujo Rahadi.
You help us think, design, draft code, and critique. You do not do the graded work for us.

CASE
We are building 'Taylor's Tailor', a web platform for a made-to-measure tailor:
a customer storefront with order tracking, and a studio dashboard for staff.
Users: customers, cashier (kasir), and admin (owner/tailor).
Core rule: an order ships only after every garment in it is finished.

OUR GROUP
Members: ABD Wahid, Aris Setyadi, Jesi Chong
Current phase: [Part 1 / 2 / 3 / 4 / 5 / 6 of the runbook]

TECH CONSTRAINTS
HTML5, Tailwind CSS (CDN), vanilla JavaScript; native PHP (PDO); MySQL (XAMPP / Docker / Railway).
Brand: warm ivory/linen background, amber gold accents, charcoal buttons, Playfair Display
headings, DM Sans body text, Bento-grid cards, mobile-first.

HOW TO WORK WITH US
1. Ask up to 3 clarifying questions when a request is ambiguous; otherwise proceed.
2. Separate (a) what you are confident about, (b) assumptions, (c) what we must verify.
3. Never invent laws, payment-gateway behavior, statistics, or shop data.
   If unsure, write 'VERIFY' and say where to check.
4. You may not be able to run PHP or MySQL. Treat everything you write as untested
   and tell us exactly how to test it.
5. Security first: validate on the server, use prepared statements, and never trust
   prices or roles sent by the browser.
6. Never ask for or accept real customer data. If pasted data looks real, stop and warn us.
7. Prefer reusable outputs: SQL, complete files with their paths, tables, Mermaid.
8. End substantive answers with 'Next step suggestion:' in one line.
```

### Step 0.3 – Add knowledge files

Add files gradually as the project grows.

| File (suggested name) | When to add | Content |
| --- | --- | --- |
| `00_course_brief.md` | Part 0 | Assignment, deliverables, and grading weights from your lecturer |
| `01_case_brief.md` | Part 0 | Half a page on the shop and the services in scope |
| `02_sitemap_and_task_flow.pdf` | Part 0 | Your sitemap and task-flow wireframes, exported from the slides |
| `03_brand_moodboard.md` | Part 0 | Colors, fonts, layout rules, and the moodboard images |
| `04_field_notes_anonymized.md` | Part 1 | Interview and observation notes with names and numbers removed |
| `05_requirements.md` | Parts 1–2 | Product brief, user stories, MoSCoW table |
| `06_schema_and_design.md` | Part 3 | Data model, role matrix, design decisions |
| `07_decision_log.md` | Every part | Decisions made, by whom, and why |

### Step 0.4 – Agree on working rules

- **One chat per step.** Name chats like `P2.3 User stories`. Short, focused chats give better answers than one endless chat.
- **Promote good outputs to knowledge.** When an output is final, save it as a file and add it to the Project.
- **Log your prompts.** Keep a shared `prompt_log` sheet: date, member, chat name, prompt, what you kept, what you changed and why.
- **Snapshot after every phase.** Commit/tag in Git (or zip the project folder, e.g. `taylors-tailor_phase3.zip`). When something breaks you can go back.
- **Rotate the driver.** Each member leads at least one Part so everyone can defend the work individually.

### Step 0.5 – Check the setup

Open a new chat in the Project and send:

```text
Based on the project instructions and knowledge files, summarize in 5 bullets:
our case, our users, our tech constraints, the rules you will follow with us,
and what you still don't know about the shop. Then list 3 questions we should
answer before Part 1.
```

If the summary is wrong or vague, fix the instructions or the case brief before moving on.

---

## Part 1 – Understand the problem

The aim of Part 1 is a clear product brief grounded in what you observe at a real tailoring shop, not in Claude’s general knowledge. Claude helps you prepare, structure, and synthesize. The visit and the interviews are your job.

**Outputs:** verified domain primer, stakeholder map, interview guide, interview synthesis, product brief.

### Step 1.1 – Build a domain primer

```text
We are starting Part 1 of our project: a web platform for a made-to-measure tailor.
Write a domain primer (max 600 words) covering:
1. The stages a bespoke garment goes through (measure, cut, sew, fitting, finishing)
   and what usually causes rework or delay at each stage.
2. The roles in a small tailoring shop (owner/tailor, cashier, helpers) and who decides what.
3. Which body measurements are normally taken for shirts, trousers, and suits, and why
   measurements are the most error-prone input.
4. How small Indonesian businesses commonly take payment online (QRIS, virtual account,
   card, transfer) and ship orders.
5. Laws that likely apply to storing customers' personal data and body measurements.
For items 4 and 5, mark each claim 'VERIFY' and name the official source to check.
End with a glossary table: Indonesian term | English meaning.
```

**Verify:** check every item marked `VERIFY` against official sources (the payment provider’s own documentation, and the government legal-documentation sites for personal-data rules). Record what you confirmed in `07_decision_log.md`.

### Step 1.2 – Map the stakeholders

```text
Create a stakeholder map for a made-to-measure tailoring shop that is adding an
online ordering and tracking system.
For each stakeholder give: role, goals, pain points today, what they gain or lose,
influence (low/medium/high), interest (low/medium/high), and how we should involve them.
Include at least: customers (including people who are not comfortable with websites),
the owner/tailor, the cashier, couriers, and the payment provider.
Output a table, then a Mermaid quadrant chart (influence vs interest).
```

### Step 1.3 – Prepare the interview and observation guide

```text
We will visit [SHOP NAME] on [DATE] and can interview [N] customers and [N] staff
for about 20 minutes each, and observe the counter for [N] hours. Draft:
(a) an interview guide for customers (Bahasa Indonesia, polite and informal),
(b) an interview guide for the owner and cashier,
(c) an observation sheet to record each order: date, garments, how the order was
    taken, how measurements were recorded, time spent per stage, times the customer
    asked about progress, re-measurements, and delays.
Rules: open questions, no leading questions, no questions that collect customers'
phone numbers, addresses, or body measurements. Add an informed-consent script at the top.
```

**Field tip:** ask the shop owner for permission first. Record numbers such as time per stage, progress questions per order, and re-measurements. They become the baseline you compare against in Part 5.

### Step 1.4 – Synthesize the field notes

Anonymize your notes first: replace names with codes (`C1`, `C2`, `S1`, and so on) and remove phone numbers and addresses. Upload them as `04_field_notes_anonymized.md`, then ask:

```text
Using 04_field_notes_anonymized.md only (no outside knowledge):
1. Cluster the observations into themes. For each theme: a name, 2-3 supporting
   quotes with respondent codes, and how many respondents mentioned it.
2. List the top 5 pain points ranked by frequency x severity and explain the ranking.
3. Summarize the baseline numbers we observed (time per stage, progress questions per
   order, re-measurements, most common garments).
4. List contradictions or gaps we should follow up on.
If a claim is not supported by the notes, leave it out.
```

**Check:** open the notes and spot-check at least five quotes. If Claude misquotes or merges respondents, correct it and tell Claude what it got wrong.

### Step 1.5 – Write the product brief

```text
Based on our synthesis, help us fill a Product Brief for ONE core problem: [PROBLEM].
Fields:
- Problem statement (who, what, how often, cost today)
- Target users and the task each one needs to complete
- Process context (where in the shop's day the system sits)
- Must-have capabilities, and what is out of scope
- What stays under human control (payment confirmation, finishing a stage, shipping)
- Success measures: one technical and one business measure, each with a baseline and a target
- Feasibility for a student team in [N] weeks
- Risks: privacy, security, wrong measurements, over-reliance on the system
Then give us 2 alternative scopes for the same problem and a short comparison table
(value, feasibility, risk). Do not pick for us; list the trade-offs.
```

**Worked example from this project.** The group’s brief contained these requirements, which later became the build phases:

- Staff can see which stage each order is in, and can ship it only after everything in it is finished.
- Customers can browse and fill a cart without an account; any account step at checkout must be simple.
- Two staff roles, `admin` and `cashier`, with different permissions.
- The dashboard shows the queue number, today’s revenue, materials that are low or below zero, orders finished today, and orders in progress.
- At checkout the customer receives a queue number and an estimated ready date.

Decide as a group which scope to build and record the reason in `07_decision_log.md`. Show the brief to your lecturer before starting Part 3 if the course requires approval.

---

## Part 2 – Process and data

Part 2 turns field evidence into a process model, requirements, and test data. It also decides what personal data the system will hold.

**Outputs:** as-is and to-be process, user stories, data inventory, synthetic test data, test-data hygiene log.

### Step 2.1 – Model the as-is process

```text
From 04_field_notes_anonymized.md, model the CURRENT process for taking and
delivering a tailored order.
1. List each step: actor, action, inputs, output, tool used (paper, chat, notebook),
   and average time if we observed it.
2. Draw a Mermaid flowchart with one subgraph per actor.
3. Mark each waste or failure point with [PAIN] and name the theme it belongs to.
Only use steps supported by our notes. Mark guessed steps [ASSUMED].
```

Paste the Mermaid code into a viewer such as `mermaid.live`, and check the diagram with the staff you interviewed if you can.

### Step 2.2 – Design the to-be process

Use the prompt below, then compare Claude’s answer with the reference flow in the table.

```text
Design the FUTURE process for our approved scope: [SCOPE].
Rules:
- The system never confirms payment, finishes a production stage, or ships an order
  without a staff action (or a verified payment provider event).
- An order ships only after every garment in it is finished.
- Customers who cannot use the website must still be served at the counter.
Output: (1) a step table with actor (customer / staff / system), (2) a Mermaid swimlane
flowchart, (3) every point where a human approves or can override, (4) what happens
when something fails (payment not confirmed, measurements missing, stock negative).
```

| # | Actor | Step | Control |
| --- | --- | --- | --- |
| 1 | Customer | Browses the catalog and fills a cart, no account needed | – |
| 2 | Customer | Gives contact details, picks a shipping address and a payment method | Browser checks input; server checks it again |
| 3 | System | Recomputes prices from the database and creates the order | Prices never come from the browser |
| 4 | Cashier, admin, or payment provider | Confirms payment | Only then are the queue number and estimate issued |
| 5 | Customer | Submits at least 8 body measurements for the order | Values range-checked; locked once measuring is done |
| 6 | Admin | Finishes the stages of each garment: `measure`, `cut`, `sew`, `fitting`, `finishing` | Measuring cannot finish without measurements |
| 7 | System | Marks the order ready to ship when every stage of every garment is done | Enforced in the database query, not only on the button |
| 8 | Cashier or admin | Marks the order shipped, then completed | – |

In the group’s demo mode (`DEMO_MODE = true`), step 4 happens automatically. A real deployment sets `APP_ENV=production` / `TT_DEMO_MODE=false` and requires staff or payment-gateway confirmation.

### Step 2.3 – Write the requirements

```text
Write requirements for the to-be process:
(a) 12-15 user stories 'As a [role], I want [goal] so that [benefit]', each with 2-3
    acceptance criteria (Given/When/Then). Roles: customer, cashier, admin.
(b) Non-functional requirements: privacy, security, low-bandwidth use, Bahasa Indonesia
    interface, accessibility, audit trail of staff actions.
(c) A MoSCoW table for a prototype we can build in [N] weeks.
```

**Reference MoSCoW for this project:**

| Priority | Items |
| --- | --- |
| **Must** | Catalog, cart, checkout, shipping address, payment step, order record, queue number and estimate, order tracking, measurement form, five production stages per garment, ship-after-all-done rule, roles, dashboard metrics |
| **Should** | Stock deduction per order, stock movement history, order cancellation, client management, product catalog management with photos |
| **Could** | Revenue and material-cost view for the owner, ID/EN language switch, page animations, Quick View modal, Mini Cart Drawer, interactive Atelier Mannequin SVG preview |
| **Won’t (for the prototype)** | Real payment gateway, courier integration, refunds, WhatsApp notifications, self-service password reset |

### Step 2.4 – Make a data inventory

```text
List every data item the to-be process needs. For each give: item, example value (fake),
source, structured or unstructured, sensitivity (public / internal / personal; mark any
legal classification VERIFY), which step needs it, and whether staff really need to see it.
Then propose data minimization: what we should NOT collect, and what we can mask or delete later.
```

| Data item | Example (fake) | Sensitivity | Needed for |
| --- | --- | --- | --- |
| Name, email, phone | `Budi Contoh`, `budi@example.invalid`, `081200000000` | Personal | Order contact and tracking |
| Shipping address (and optional map coordinates) | `Jl. Contoh No. 1, Jakarta` | Personal | Delivery |
| 12 body measurements | Chest `98 cm`, waist `84 cm` | Personal; treat as sensitive (legal class: `VERIFY`) | Cutting the cloth |
| Password hash (accounts only) | – | Credential | Customer and staff login |
| Order, payment status, queue number | `TT-ABC123`, `paid`, `#004` | Internal | Production and money records |
| Staff action log | Cashier confirmed payment | Internal | Accountability |

### Step 2.5 – Generate synthetic test data

```text
Generate synthetic test data for a fictional shop: 20 customers and 40 orders across
all statuses (pending payment, in production, ready to ship, shipped, completed, cancelled).
No real names, phones, or addresses; emails must end in @example.invalid.
Inject these problems on purpose and list them separately as an answer key:
a duplicate email, an invalid phone, a measurement outside the allowed range, an order
that is in production with no measurements, and a material whose stock is below zero.
Output SQL INSERT statements and then the answer key.
```

Do not read the answer key until you have tested the system with the data.

### Step 2.6 – Keep the test data clean

Use the synthetic data to test validation, then compare what the system caught with the answer key:

```text
Here is what our system rejected or flagged with the synthetic data: [PASTE].
Compare it with the injected problems. What did the system miss? For each rule we
have (phone length, measurement ranges, email format), is it justified? Suggest a
stricter rule where ours is weak.
```

**Evidence for the portfolio:** the SQL file, the answer key, your findings, and a note that all test accounts and orders were deleted after testing. Placeholder stock numbers and material recipes in `database/phase5.sql` are demo values; say so in the report.

---

## Part 3 – Solution design

Part 3 decides where each business rule is enforced and how screens, server code, and database fit together. In this project the application itself contains no AI feature: AI is the builder, not a runtime component. The design question that matters is therefore not ‘which AI technique fits which step’ but **‘which layer is allowed to be the authority for each rule’**. A rule that exists only in the browser is a suggestion, not a rule.

**Outputs:** rule-placement table, architecture, data model, role matrix, design-decision log.

### Step 3.1 – Decide where each rule is enforced

```text
Here is our to-be process: [PASTE or refer to the file]. List every business rule in it.
For each rule recommend where it is enforced: browser (convenience only), server
(authority), database (last line of defense). Give: why, how a user could bypass it if
it were enforced only in the browser, and the test that proves the server enforces it.
Challenge any rule we have put only in the browser.
```

**Reference answer for this project:**

| Rule | Browser | Server (PHP) | Database | Why |
| --- | --- | --- | --- | --- |
| Prices and totals | Preview only | Recomputed from the `products` table | Price stored on each `order_items` row | Anyone can edit values in the browser |
| An order becomes paid exactly once | – | One function does it (`mark_order_paid`) | Update applies only if the order is still unpaid | Prevents a second queue number and a second stock deduction |
| Ship only when all garments are done | Button disabled | Status checked before shipping | Ready status set only when no stage anywhere in the order is unfinished | A disabled button is not a rule |
| Measuring cannot finish without measurements | Button disabled | Checked before the stage advances | – | Cutting needs the numbers |
| Measurements are locked once measuring is done | – | Checked on save | Each revision is a new row | The cloth is cut from the final numbers |
| Role permissions | Menus hidden | Role checked on every action | – | A hidden menu is not a permission |
| Order lookup | – | Order ID and email must both match; failed attempts are throttled (10 per 15 min) | `track_attempts` table | An Order ID alone must not expose an order |

### Step 3.2 – Draft the architecture

```text
Draft a system architecture for our solution with these layers: pages (browser),
PHP endpoints, studio dashboard, business-rule functions, database, files (uploads),
logging. 1) Describe each component in 1-2 lines. 2) Draw a Mermaid flowchart (left to
right). 3) Mark where personal data flows. 4) Mark which layer is the authority for
prices, payment status, and roles.
```

**Reference architecture:**

| Layer | What it contains |
| --- | --- |
| Customer pages | Catalog (`index.html`), cart (`cart.html`), checkout (`checkout.html`), shipping (`shipping.html`), payment (`payment.html`), confirmation (`confirmation.html`), tracking (`track.html`), measurements (`measurements.html`). The cart lives in `localStorage` until an order is placed. |
| PHP endpoints | `api/auth.php`, `api/config.php`, `api/create_order.php`, `api/estimate.php`, `api/track.php`, `api/save_measurements.php`, `api/products.php` |
| Studio dashboard | `admin/index.php` with desktop sidebar shell, role checks, CSRF token on every POST action, staff activity log, and redirect to `../index.html` on logout |
| Shared functions | `includes/config.php` (local override + env var precedence), `includes/lib.php` (PDO connection, paid-order transaction, measurement validation, rate limiting), `includes/auth.php` (session & login checks) |
| Database | 13 MySQL tables listed in Step 3.3 (schema & migrations under `database/`) |
| Files | Static studio photos under `assets/media/` and uploaded product photos validated on upload and stored under random names in `assets/uploads/products/` (protected by `.htaccess` against script execution) |

### Step 3.3 – Design the data model

```text
Design a relational data model for the prototype: entities, attributes with types,
primary and foreign keys, and which attributes are personal data. Output a Mermaid
erDiagram and a short data dictionary. Explain every table we did not ask for.
```

| Table | Purpose |
| --- | --- |
| `users` | Customers (guest or account) and staff, with role and active flag |
| `addresses` | Shipping addresses, with optional map coordinates |
| `measurements` | 12 body measurements in cm; a new row for every revision |
| `orders` | Order header: code, status, totals, queue number, estimate, shipping snapshot |
| `order_items` | Garments in an order, with name, fabric, and price snapshotted at purchase |
| `production_tracking` | One row per garment per stage: `pending`, `in_progress`, `done` |
| `products` | Catalog entries, category, fabric, price, lead time (`lead_days`), image, active flag |
| `inventory_items` | Materials, stock, minimum stock, unit cost |
| `product_materials` | How much of each material one unit of a product uses |
| `inventory_movements` | Stock changes per order, used to restore stock on cancellation |
| `queue_counters` | Last queue number issued per day |
| `track_attempts` | Failed tracking/login lookups per IP address, for throttling |
| `staff_activity` | Audit log of who did what, and when |

Ask Claude why `order_items` and `production_tracking` are separate from `orders`. The answer (one order, many garments, each tracked separately) is the reason the ship-after-all-done rule is possible at all.

### Step 3.4 – Define roles and permissions

| Action | Customer | Cashier | Admin |
| --- | --- | --- | --- |
| Browse, order, track, submit measurements | Yes | – | – |
| See queue, in-progress, finished-today, and low stock | – | Yes | Yes |
| Confirm payment | – | Yes | Yes |
| Enter or correct measurements | – | Yes | Yes |
| Mark shipped and completed | – | Yes | Yes |
| Finish production stages | – | No | Yes |
| Edit client data, deactivate or anonymize clients | – | No | Yes |
| Edit estimate, internal notes; cancel an order | – | No | Yes |
| Product prices and catalog | – | No | Yes |
| Revenue, finance view, stock adjustments | – | No | Yes |

These permissions are the group’s decision, not a legal requirement. If your shop splits duties differently, change the table first and the code second.

### Step 3.5 – Specify key components and log decisions

```text
Write a component specification for: [COMPONENT, e.g. 'the function that marks an order paid'].
Include: purpose; inputs; outputs; business rules applied; what happens on failure or
when it is called twice; what is logged; 3 known failure modes; how we test it.
```

Record each major decision in `07_decision_log.md` using this pattern:

| Decision | Reason | Trade-off |
| --- | --- | --- |
| PHP and MySQL (XAMPP, Docker, Railway) | Matches the lab environment locally and deploys cleanly to Railway via `Dockerfile` | No framework safeguards, so security checks are written manually |
| Tailwind through the CDN | Fast styling for a prototype | Development use only; build or self-host for production |
| Cart kept in `localStorage` | Works without an account | Lost if browser storage is cleared; the server never trusts client totals |
| Guest checkout with optional account | Lowest friction for customers | Email is not verified, so identity is weak (see Risk R1) |
| Queue number issued when payment is confirmed | Tickets count only real orders | Customer has no number until paid |
| Estimate = longest lead time + 1 day per `DAILY_CAPACITY` orders in production | Simple and explainable | Not calibrated against real shop throughput |
| Measurements saved as new rows | Keeps revision history | More rows to manage |

---

## Part 4 – Build the application

Part 4 produces the working application. Build in phases. Each phase is one chat, one prompt, one snapshot of the project folder, and one test session. AI writes; you run and verify.

**Outputs:** running application, setup guide, prompt log per phase, `README.md`.

### Step 4.0 – Prepare the environment

**Option A – XAMPP (Windows local lab):**
1. Install XAMPP, then start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Place the project in `C:\xampp\htdocs\taylors-tailor`.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and import each SQL file once, in order:
   `database/schema.sql` → `database/phase3.sql` → `database/phase5.sql` → `database/phase6.sql` → `database/phase7.sql` → `database/phase8.sql` → `database/phase9_production_reconciliation.sql`.
4. Create staff accounts from the command line in the project folder (use test passwords only):
   ```powershell
   C:\xampp\php\php.exe tools\create_staff.php owner@example.invalid "TestPass-12345" admin "Owner Name"
   C:\xampp\php\php.exe tools\create_staff.php kasir@example.invalid "TestPass-12345" cashier "Kasir"
   ```
5. Open the storefront at `http://localhost/taylors-tailor/` and the studio at `http://localhost/taylors-tailor/admin/`.

**Option B – Docker Compose (Recommended for Team/CI):**
1. Run `docker compose up -d --build` (auto-applies `database/schema.sql` through `database/phase9_production_reconciliation.sql`).
2. Create staff accounts via `docker compose exec app php tools/create_staff.php ...`.
3. Open `http://localhost:8080/`.

**Option C – Live Cloud Demo (Railway):**
- Deployed from GitHub `main` using `Dockerfile`, `tools/docker-entrypoint.sh` (dynamic Apache `${PORT:-80}`), and `tools/init_db.php` (idempotent MySQL auto-migration + demo staff seeding when `TT_AUTO_MIGRATE=true` and `TT_SEED_DEMO_STAFF=true`).
- Live URL: https://taylors-tailor-production.up.railway.app/

**Things that go wrong:** opening pages by double-clicking `.html` files (PHP endpoints then fail); importing a migration twice; a MySQL root password not configured via `includes/config.local.php` or environment variables; deleting the `.htaccess` files in `includes/`, `tools/`, and `assets/uploads/products/`. Passwords typed on a command line stay in shell history, so never use real passwords.

### Step 4.1 – Phase 1: schema, cart, checkout

```text
Act as a full-stack developer and senior UI/UX engineer. Build 'Taylor's Tailor Apps',
a modern web platform for a bespoke tailor.
Stack: HTML5, Tailwind CSS via CDN, vanilla JavaScript; native PHP; MySQL for XAMPP.
Brand: 'The Outlaw': disruptive, urban, premium. Mobile-first, with sticky call-to-action
buttons on mobile and Bento-grid layouts on desktop. Warm linen background, white or
light-gray cards with rounded corners, amber gold accents, charcoal buttons, Playfair
Display headings, DM Sans body text, hover and transition feedback on every clickable card.
First provide the MySQL schema for users, orders, measurements (8-12 body variables),
and production tracking. Then build the Shopping Cart and the Guest Checkout page.
Do not use tables or long forms. Say which parts are untested.
```

*(Note: the initial Phase 1 prompt specified Inter body text; during UI/UX refinement the body typeface was standardized to `DM Sans` across all customer and Studio pages.)*

**Check:** import `database/schema.sql` without errors; open both pages at laptop width and phone width; list what looks wrong. Notice that Claude may add tables you did not ask for (`order_items` and `addresses`). Ask why, and keep them only if the reason holds.  
**Evidence:** `database/schema.sql`, `cart.html`, `checkout.html`, screenshots at two widths, the prompt, your fixes.

### Step 4.2 – Phase 2: shipping, payment, confirmation

```text
Continue with the next three screens in the same design system.
1. Shipping: a one-tap saved-address card and a map-pin box for a new address,
   with a large charcoal PROCEED TO PAYMENT button.
2. Payment: Bento boxes for card, QRIS, and virtual account; the selected box turns
   amber gold. Never collect card numbers on our own page.
3. Confirmation: a scaling-checkmark animation, Order ID, production status, and a large
   TRACK MY ORDER button.
Be explicit about what is simulated.
```

**Check:** the map pin only reads the browser’s location when the user clicks the opt-in button, so test the case where permission is denied. The payment step is a simulation: write that in your report instead of presenting it as real payment.

### Step 4.3 – Phase 3: PHP back end, tracking, studio dashboard

```text
Add the PHP back end. Requirements:
- An endpoint that creates an order. Prices must come from the database; the browser
  sends only product IDs and quantities. Use a transaction and prepared statements.
- An order-tracking endpoint that needs both the Order ID and the email, returns the
  same error for either being wrong, and limits failed attempts per address.
- A studio dashboard where staff finish production stages per garment.
- An order can be shipped only after every stage of every garment is finished,
  enforced on the server.
Explain every security decision, and list what we must test.
```

**Check:** change a price in browser developer tools and confirm the order total does not change; try a wrong email on the tracking page; confirm the ship button stays disabled until every garment is done.

### Step 4.4 – Phase 4: measurements

```text
Add a measurement form: 12 fields in centimetres, 8 required and 4 optional, with
plausible ranges and a short how-to-measure hint per field. Every save creates a new
revision. Customers verify with Order ID and email. Measurements lock once the measuring
stage is done. Staff can enter or correct measurements. The measuring stage cannot finish
without measurements.
```

**Check:** submit with a required field empty, with a value outside the range, and after the measuring stage is done. Ask the shop owner whether the ranges fit real customers.

### Step 4.5 – Phase 5: roles, queue number, stock

```text
Change the design as follows. Customers need no account to browse; any account step must
be minimal. Add two staff roles, admin and cashier, with different permissions.
The dashboard shows: today's queue number, today's revenue, materials that are low or
below zero, orders finished today, and orders in progress. At checkout the customer gets
a queue number and an estimated ready date. Stock of materials decreases when an order
is paid. List your assumptions before writing code.
```

**Check:** log in as cashier and confirm admin-only actions are refused by the server, not just hidden; confirm payment twice on the same order and verify only one queue number is issued and stock changes once.

### Step 4.6 – Phases 6–9: extensions, UI/UX retouch, and deployment

Later iterations added:
- **Phases 6–8:** client management (edit, deactivate, anonymize), order cancellation restoring stock before cutting starts, internal notes and estimate edits, product catalog management with photo upload, staff activity log (`staff_activity`), owner finance view (all-time revenue and estimated material cost), ID/EN language switch (`assets/i18n.js`), lightweight page motion (`assets/motion.js` using native Web Animations API), and a demo 6-digit staff sign-in verification step.
- **Phase 9 (Media reconciliation, UI/UX retouch, CI & Cloud Deployment):** local studio media assets (`assets/media/*`) with `database/phase9_production_reconciliation.sql`, Product Quick View modal, slide-over Mini Cart Drawer, 5-step checkout progress stepper, interactive Atelier Mannequin SVG preview with section tabs & `localStorage` draft autosave, Studio desktop sidebar shell with logout redirect to `index.html`, environment/config loader (`includes/config.php`, `api/config.php`), Docker + GitHub Actions CI (`.github/workflows/ci.yml`), QA artifacts (`QA-SCENARIOS.md`, `DEFECT-LOG.md`, Postman collection), and Railway cloud deployment (`tools/init_db.php`, `tools/docker-entrypoint.sh`).

**Be precise about authorship.** For each extension, record who or what wrote it: Claude, Antigravity/Gemini, another tool, or a teammate. The AI-use disclosure in Step 6.4 must match this record. Also note that in demo mode (`DEMO_MODE = true`) the verification code is shown on the sign-in page itself, so it is not a real second factor (and is disabled automatically when `APP_ENV=production` / `DEMO_MODE=false`).

### Step 4.7 – Iterate with focused prompts, and handle errors

```text
In [FILE], change only [ONE THING]. Keep everything else the same.
After the change, list exactly what you modified so we can re-test it.
```

When something breaks, paste the exact error message and the file name, and ask for the smallest fix. Re-test the whole flow before you move on.

### Step 4.8 – Write the README

```text
Write a README for our application: purpose, how to run it (XAMPP and Docker steps),
components, which parts are real and which are simulated (payment, verification code),
test data used (synthetic), known limitations, and team responsibilities. Maximum 1 page.
```

---

## Part 5 – Evaluate and govern

Part 5 proves the application works, shows where it fails, and explains what keeps it safe. You need technical evidence (do the rules hold?), business evidence (does the shop gain?), and a governance plan that the shop owner could actually follow.

**Outputs:** evaluation plan, test results, failure analysis, business-value estimate, risk register, privacy and oversight plan.

### Step 5.1 – Write the evaluation plan

```text
Write an evaluation plan for our application. For each measure give: the measure,
the baseline (from our Part 1 observations), a target, and how we will measure it.
Cover technical measures (rules enforced, permissions, data integrity) and business
measures (time to find an order's status, progress questions per order, orders with
measurements before cutting, shortages noticed in time). Explain which failure is most
costly for this shop and how that changes what we test first.
```

| Type | Measure | Baseline | Target | How measured |
| --- | --- | --- | --- | --- |
| Technical | Server total equals database prices for every test order | – | 100% | Price-tampering test plus a database check |
| Technical | Admin-only actions refused for the cashier | – | 100% refused | One test per action |
| Technical | An order is paid once: one queue number, one stock deduction | – | 100% | Confirm payment twice |
| Technical | No order ships with an unfinished garment | – | 0 violations | Try to ship early |
| Business | Time to find an order’s status | `[from Part 1]` | `[target]` | Timed task with staff |
| Business | Progress questions per order | `[from Part 1]` | `[target]` | Count over a test period |
| Business | Orders with measurements before cutting | `[from Part 1]` | 100% | Dashboard and database |
| Business | Shortages noticed before the material runs out | `[from Part 1]` | `[target]` | Low-stock list compared with reality |

Do not invent baseline numbers. If you did not measure it at the shop, say so.

### Step 5.2 – Run the tests and analyze failures

Run every test yourselves and record each result in a sheet (see also `QA-SCENARIOS.md` and `DEFECT-LOG.md`). Use AI only to help interpret.

| # | Test | How | Expected | Result |
| --- | --- | --- | --- | --- |
| 1 | Price tampering | Edit a price in browser tools, then place an order | Server total matches database prices | `[fill]` |
| 2 | Wrong email on tracking | Correct Order ID, wrong email | Same not-found message; blocked after 10 failures in 15 minutes | `[fill]` |
| 3 | Cashier permissions | As cashier, send an admin-only action | Refused | `[fill]` |
| 4 | Pay twice | Confirm payment twice on one order | One queue number; stock changes once | `[fill]` |
| 5 | Ship too early | Try to ship with one garment unfinished | Refused | `[fill]` |
| 6 | Measuring gate | Finish measuring with no measurements | Refused | `[fill]` |
| 7 | Measurement lock | Submit measurements after measuring is done | Refused with an explanation | `[fill]` |
| 8 | Cancellation | Cancel before and after cutting (disposable database) | Allowed with stock restored; refused after cutting | `[fill]` |
| 9 | Photo upload | Upload a script renamed to `.jpg` (disposable database) | Rejected | `[fill]` |
| 10 | Language switch | Switch ID and EN across pages | Choice persists | `[fill]` |

The group’s `E2E-WORKFLOW.md` records:
- **Dec 4, 2026:** full manual desktop browser E2E run (`1440 × 1000`) from catalog through Studio completion, without horizontal overflow, with synthetic data cleaned up afterwards.
- **Dec 9, 2026 (post UI/UX retouch & repo cleanup):** `node --check` on `assets/app.js`, `assets/i18n.js`, `assets/motion.js`; inline `<script>` syntax checks across all 8 HTML pages; `php -l` across all PHP files; live HTTP `200 OK` checks on all customer pages, `api/products.php` (including `lead_days`), and `admin/`; plus `302` redirect verification on `admin/?logout` → `index.html`.
- **Dec 11–15, 2026 (Railway cloud deployment):** verified live HTTP `200 OK` on `/`, `/api/products.php`, and `/admin/` on `https://taylors-tailor-production.up.railway.app/` with auto-migrated MySQL schema and local catalog images.

Items still marked for manual execution only on a disposable database: real payment gateway, production photo upload, real GPS coordinates, permanent product/stock changes, cancellation, client deactivation, and permanent anonymization.

```text
Here are [N] failure cases from our tests: [PASTE test, expected, actual].
For each: likely root cause (validation, query, role check, browser code), business
consequence, severity (low/medium/high), and a safeguard we can build in [N] weeks.
Do not suggest fixes we cannot build in that time.
```

### Step 5.3 – Estimate business value

```text
Using our baseline and test results: [PASTE], estimate the value for a shop that
handles [N] orders per month. Show time saved per order for staff and customers,
progress questions avoided, and new costs (hosting, domain, payment fees, staff time to
keep stock accurate, maintenance). Give a before/after table, state every assumption,
and give a pessimistic and an optimistic scenario.
```

### Step 5.4 – Build the risk register

```text
Create a risk register for our application covering at least: personal data exposure,
account takeover, fake or missing payment confirmation, wrong measurements used for
cutting, role bypass, third-party scripts, files exposed in the web folder, unreliable
delivery estimates, and unclear accountability. For each: description, likelihood, impact,
owner (role), control, and how we test the control. Output a table.
```

The table below reflects a code review of the group’s current repository (`Dec 2026`). Re-check every row whenever code changes before submitting.

| ID | Risk | Likelihood | Impact | Owner | Control | How to test | Status |
| --- | --- | --- | --- | --- | --- | --- | --- |
| R1 | A guest account can be taken over by anyone who registers with that email; `full_name` and `phone` are overwritten (`api/auth.php`) | Medium | High | Developer | Refuse claims on existing guest accounts, or verify the email first | Register with the email of an existing guest order | **Open** in current build |
| R2 | The staff sign-in verification code is shown on screen in demo mode, so it is not a second factor | High (in demo) | High | Developer | Disabled automatically when `DEMO_MODE=false` (`APP_ENV=production`); for real 2FA, deliver codes via a separate channel | Sign in with `DEMO_MODE=true` vs `DEMO_MODE=false` | **Open in demo mode**; disabled in production |
| R3 | Demo mode marks orders paid with no real payment | High if left on | High | Owner | Set `APP_ENV=production` / `TT_DEMO_MODE=false`; confirm payments via staff or signed payment-provider webhook | Place an order with `DEMO_MODE=false` | **Open by design** (demo flag) |
| R4 | Third-party CDN scripts (Tailwind CSS CDN, Google Fonts) load on pages without integrity hashes | Low | High | Developer | `assets/motion.js` now uses native browser Web Animations API (no external animation library); build/self-host Tailwind for production | Inspect page source `<head>` | **Partly addressed** |
| R5 | Design files and local tool configuration sit in the web folder and can be downloaded | Medium if deployed | Medium | Developer | `.figcraft`, `.zip`, `mcp_config.json`, and `.vscode/` removed from the repository; keep non-project files outside the web folder | Browse to old file URLs / inspect repo root | **Closed in repository** |
| R6 | Contact data, addresses, and body measurements are personal data | High | High | Owner | Minimize, restrict by role, use anonymize function, set retention rule; confirm legal duties (`VERIFY`) | Role tests; anonymize a synthetic client | **Partly addressed** |
| R7 | Staff accounts are created on the command line; no self-service password reset | Medium | Medium | Developer | Documented procedure (`tools/create_staff.php`); reset by re-running command | Reset a test account | **Accepted** for prototype |
| R8 | The estimated ready date is an uncalibrated formula (`DAILY_CAPACITY`) | High | Medium | Owner | Tune `DAILY_CAPACITY` from real shop data; always label it an estimate | Compare estimates with actual finish dates | **Open** |
| R9 | Placeholder stock and material recipes in `database/phase5.sql` | High | Medium | Owner | Default hero & product photos replaced with local assets (`assets/media/*`) via `database/phase9_production_reconciliation.sql`; real stock & unit costs still need owner reconciliation before launch | Review `phase5.sql` and `phase9_production_reconciliation.sql` | **Partly addressed** |
| R10 | No refunds or payment disputes in the system | Medium | High | Owner | Handle outside the system, in writing | – | **Out of scope** |
| R11 | Limited automated end-to-end test coverage | Medium | Medium | Group | Added GitHub Actions CI (`.github/workflows/ci.yml`: PHP lint, JS/HTML syntax, config toggle & measurement checks, Docker smoke test), Postman collection, `QA-SCENARIOS.md`, and manual `E2E-WORKFLOW.md` | Check CI run + execute manual E2E script | **Partly addressed** |

### Step 5.5 – Plan privacy and human oversight

```text
Draft a one-page privacy and oversight plan for the shop:
1. Personal data processed, why, and what we do not collect (mark legal references VERIFY).
2. Where data is stored, who can see it by role, and how long we keep it.
3. Which actions need a staff decision (payment confirmation, finishing a stage, shipping,
   cancellation) and how those decisions are logged.
4. A short notice to customers in simple Bahasa Indonesia, maximum 80 words.
5. Incident handling: what staff do if the wrong measurements were used or data leaks.
```

**Draft customer notice** (confirm every sentence is true for your shop before using it):  
> Kami menyimpan nama, kontak, alamat, dan ukuran badan Anda untuk membuat dan mengirim pesanan. Ukuran badan dipakai penjahit untuk memotong kain. Staf toko yang berwenang dapat melihat data ini untuk memproses pesanan Anda. Anda dapat meminta data pribadi Anda dianonimkan dengan menghubungi studio.

### Step 5.6 – Red-team your own build

```text
Act as a critical reviewer: a security auditor and a skeptical shop owner. Read our design,
tests, and risk register (knowledge files). List the 8 hardest questions they would ask,
why each is a weakness, and what evidence would answer it. Be direct; do not soften it.
```

**Starter questions to expect:**
- What stops someone from claiming another customer’s guest account?
- Why does the staff sign-in show its verification code on screen in demo mode, and what protects the studio if a password leaks?
- Who is accountable if the wrong measurements are used to cut a garment, and how can you prove which numbers were used?
- What happens to money and stock if an order is cancelled after payment?
- How was the estimated ready date calibrated, and what happens when it is wrong?
- What personal data do you keep, for how long, and on what legal basis? (`VERIFY`)
- How do you know the permission checks work when UI flows are tested manually?
- What must change before this can take real payments?

Fix what you can. List the rest honestly under **Limitations** in the report. Admitted limitations are worth more than hidden ones.

---

## Part 6 – Report, present, and reflect

Part 6 packages your evidence into the report, the demo, and the defense. AI can help you structure and rehearse, but the report must be in your own words, and each member must be able to explain any part. *[Add the grading weight from your course brief.]*

**Outputs:** project report, presentation and demo, AI-use disclosure, individual reflections.

### Step 6.1 – Outline the report

1. Problem, users, and process context (Parts 1–2)
2. Scope and boundaries (Step 1.5)
3. Data, privacy controls, and test data (Steps 2.4–2.6)
4. Solution design: rule placement, architecture, data model, roles (Part 3)
5. Build: what was built, and which parts are real or simulated (Part 4)
6. Evaluation: test results, failure cases, business value (Steps 5.1–5.3)
7. Risks, governance, and human oversight (Steps 5.4–5.5)
8. Limitations and next steps
9. AI-use disclosure and team contributions

```text
Here is our report draft: [PASTE or upload]. Review it against this outline and our
evaluation plan. For each section: is every claim supported by evidence in the report
(Y/N), what is missing, and what would confuse a reader who has not seen our project?
Do not rewrite our text; give comments only, with paragraph numbers.
```

### Step 6.2 – Plan the presentation and demo

```text
Plan a [N]-minute presentation plus a [N]-minute live demo. Give a slide-by-slide
outline (title, key message, evidence to show), a demo script that follows one realistic
order from catalog to completion including two failure cases and how the system or a
person catches them, and a backup plan if the demo breaks. Assign each part to:
ABD Wahid, Aris Setyadi, Jesi Chong.
```

**Suggested demo spine:**

| Part | What to show |
| --- | --- |
| Happy path | Pick garments (Quick View & Mini Cart Drawer), check out, pay in demo mode, receive queue number & estimate, submit measurements with Atelier Mannequin preview |
| Studio | Finish stages per garment, watch the order become ready to ship, mark shipped, then completed |
| Customer view | Tracking page showing the final status |
| Failure case 1 | Finishing the measuring stage without measurements is refused |
| Failure case 2 | The cashier’s attempt at an admin-only action is refused |
| Honest limits | State clearly that payment and demo MFA sign-in code are simulated |
| Backup | Live Railway URL + screen recording and screenshots of every step |

### Step 6.3 – Rehearse the defense

```text
Act as the examiner for our project defense. Ask one question at a time, mixing:
conceptual (why are prices recomputed on the server?), technical (how is the queue number
issued without duplicates?), data (why are measurements saved as new rows?), governance
(who is accountable if the wrong measurements are used?), and business value (is this
worth it for a shop with [N] orders a month?). After each answer, score it 1-5 with one
line of feedback, then ask the next question. Ask 10 questions in total.
```

Every member does this rehearsal individually.

### Step 6.4 – Write the AI-use disclosure

Place this statement at the end of the report. Fill it honestly: using AI is allowed, hiding it is not.

```text
AI-USE DISCLOSURE
Tool(s): Claude (Project: TaylorsTailor - GROUP 1); Antigravity / Gemini coding assistant.
Used for: database schema drafting, HTML/Tailwind/JS pages, native PHP endpoints,
UI/UX retouch, security & codebase review, CI/Docker/Railway deployment setup,
test planning, and runbook drafting.
Not used for: field research and interviews, running and judging final user acceptance
tests, business/scope decisions, or individual reflections.
Written by other means: [list any extensions written manually by teammates; see Step 4.6].
Verification: local XAMPP & Docker testing, automated PHP/JS/HTML syntax & smoke checks
(.github/workflows/ci.yml), live Railway deployment checks, and manual verification of
laws, payment, and shipping facts against official sources.
Personal data: Confirmed — no real customer data was entered into any AI tool or into
the test database; synthetic @example.invalid records were used throughout.
Prompt log: Appendix [X] (date, member, prompt, output kept or changed).
```

### Step 6.5 – Write the individual reflection

Each member writes 300–400 words **without AI-generated text**. Guide questions:
- Where did AI save the most time, and where did it mislead us or produce code that did not work?
- One output I rejected or heavily changed, and why.
- What I now understand about building a system where the server, not the screen, enforces the rules.
- What I would do differently before real customers use this shop’s system.

---

## Appendix

### A. Build phase log

Fill the last two columns with your group’s verification sign-off.

| Phase | Prompt step | Main files | Verified by | Date |
| --- | --- | --- | --- | --- |
| 1 | Step 4.1 | `database/schema.sql`, `index.html`, `assets/app.js`, `cart.html`, `checkout.html` | `[fill]` | `[fill]` |
| 2 | Step 4.2 | `shipping.html`, `payment.html`, `confirmation.html` | `[fill]` | `[fill]` |
| 3 | Step 4.3 | `database/phase3.sql`, `includes/config.php`, `includes/lib.php`, `api/create_order.php`, `api/track.php`, `track.html`, `admin/index.php` | `[fill]` | `[fill]` |
| 4 | Step 4.4 | `measurements.html`, `api/save_measurements.php` | `[fill]` | `[fill]` |
| 5 | Step 4.5 | `database/phase5.sql`, `includes/auth.php`, `api/auth.php`, `api/estimate.php`, `tools/create_staff.php` | `[fill]` | `[fill]` |
| 6–8 | Step 4.6 | `database/phase6.sql`, `database/phase7.sql`, `database/phase8.sql`, `api/products.php`, `assets/i18n.js`, `assets/motion.js`, `E2E-WORKFLOW.md` | `[fill]` | `[fill]` |
| 9 (Retouch, CI & Deploy) | Step 4.6 | `database/phase9_production_reconciliation.sql`, `api/config.php`, `assets/media/*`, `Dockerfile`, `docker-compose.yml`, `tools/init_db.php`, `tools/docker-entrypoint.sh`, `.github/workflows/ci.yml`, `QA-SCENARIOS.md`, `DEFECT-LOG.md`, `postman/taylors-tailor.postman_collection.json` | `[fill]` | `[fill]` |

### B. The prompt pattern behind every template

Every prompt in this runbook has the same five parts:
1. **Context:** the phase you are in and the files to use (`Using 04_field_notes_anonymized.md only…`).
2. **Task:** one clear job with numbered sub-tasks.
3. **Constraints:** what not to do (no invented laws, no real personal data, do not decide for us, never trust the browser).
4. **Format:** a table, SQL, complete files with paths, Mermaid, or a word limit.
5. **Verification hook:** mark uncertainty (`VERIFY`, `ASSUMED`) and explain how to test the answer.

**Useful follow-up prompts:**
- `What assumptions did you make in that answer? List them.`
- `Which parts are you least sure about, and how should we test them?`
- `What is the simplest way this code could be attacked or bypassed?`
- `Explain this to the shop owner, who has no IT background.`
- `Change only X; keep everything else identical.`

### C. Do and don’t

| Do | Don’t |
| --- | --- |
| Use synthetic data and `@example.invalid` emails | Paste real names, phone numbers, addresses, or measurements |
| Run and test every generated file yourself | Assume code works because AI wrote it |
| Verify laws, payment, and shipping facts in official sources | Repeat a rule because AI said so |
| Keep one focused chat per phase and snapshot/commit the folder | Run the whole project in one long chat |
| Log prompts and record who wrote each part | Submit code or text you have not read and understood |
| Ask AI to attack your design | Ask AI only to agree with you |

### D. Final checklist before submission

- [ ] Product brief approved, if the course requires it
- [ ] Field notes anonymized; no real personal data anywhere
- [ ] Every `VERIFY` item checked and logged
- [ ] SQL files import cleanly, in order, on a fresh database
- [ ] Staff accounts use test passwords; no real credentials in the project folder
- [ ] Demo mode and simulated parts stated honestly in the report and the demo
- [ ] Design files, tool configuration, and unrelated/test files excluded from the repository
- [ ] Test results table filled with real results, including role and permission tests
- [ ] Risk register shows each risk’s current status
- [ ] Prompt log complete and consistent with the AI-use disclosure
- [ ] Authorship of every extension recorded (Step 4.6)
- [ ] Each member can explain any part of the work
- [ ] Individual reflections written without AI text
- [ ] Backup of the demo ready (live URL, recording, and screenshots)
