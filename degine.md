<!-- FRONTEND MARKUP PROMPT (WORDPRESS)
📌 Project Title

Warranty Enrolment & Warranty Claim – Frontend (User Interface Only)

🎯 Frontend Goal

Design and build a mobile-first, QR-friendly WordPress frontend that allows users to:

Enroll a product for warranty

Submit a warranty claim with mandatory video validation

Receive clear guidance and confirmations (UI-level only)

Backend logic, APIs, WhatsApp, and admin panels are out of scope for this phase.

🏗️ FRONTEND TECHNOLOGY

WordPress (Pages + Templates or Gutenberg/Elementor)

HTML5, CSS3, JavaScript

Responsive (Mobile First)

Accessibility friendly

🔁 GLOBAL USER ENTRY FLOW
User scans QR Code
↓
Warranty Landing Page
↓
User selects:
[ Warranty Enrolment ] or [ Warranty Claim ]

🖥️ PAGE 1 – WARRANTY LANDING PAGE
PURPOSE

Act as the entry point for all users coming via QR code.

UI COMPONENTS

Company Logo (top)

Page Title: “Warranty Services”

Short description text:

“Register your product or submit a warranty claim in a few simple steps.”

Two Primary CTA Buttons:

🔵 Warranty Enrolment

🟢 Warranty Claim

Footer:

Privacy Policy

Terms & Conditions

Contact Support link

UX NOTES

Buttons must be large & thumb-friendly

Clean, distraction-free layout

Fast load on low internet

🖥️ PAGE 2 – WARRANTY ENROLMENT PAGE
PURPOSE

Collect user & product details for first-time warranty activation.

FORM SECTIONS & FIELDS
🔹 Product Information

Product Model (Text)

Serial Number (Text)

Purchase Date (Date Picker)

🔹 User Information

Full Name (Text)

Mobile Number (Numeric)

Email Address (Email)

Address (Textarea)

🔹 Consent

Checkbox:

“I agree to the Terms & Privacy Policy”

FORM BEHAVIOR (FRONTEND ONLY)

Required field validation

Email format validation

Mobile number length check

Disable submit until consent checked

Inline error messages

CTA

Submit & Activate Warranty

SUCCESS STATE (UI ONLY)

Success message screen:

“Your warranty enrolment has been submitted successfully.”

Placeholder text:

“Your Allot Number will be shared via WhatsApp.”

🖥️ PAGE 3 – WARRANTY CLAIM INSTRUCTION PAGE
PURPOSE

Force users to watch an instructional video before submitting a claim.

UI COMPONENTS

Page Title: “Warranty Claim Instructions”

Embedded Instructional Video

Disabled CTA button initially:

Continue to Claim

VIDEO VALIDATION (FRONTEND)

Continue button disabled by default

Enable button only when:

Video playback reaches 100%

Show progress indicator

🖥️ PAGE 4 – WARRANTY CLAIM SUBMISSION PAGE
PURPOSE

Allow users to submit warranty claim details.

FORM SECTIONS & FIELDS
🔹 Upload Issue Video

File Upload (Video only)

Supported formats note

Max size note

🔹 Claim Details

Allot Number (Text)

Issue Description (Textarea)

FORM VALIDATION (FRONTEND)

Video upload mandatory

Only video file types allowed

Allot Number required

Description minimum character count

CTA

Submit Warranty Claim

SUCCESS STATE (UI ONLY)

Confirmation message:

“Your warranty claim has been submitted.”

Info note:

“You will receive updates via WhatsApp.”

🎨 UI / UX DESIGN GUIDELINES

Mobile-first layout

Minimal color palette

Large readable fonts

Clear section spacing

Sticky footer CTA on mobile

Loader animation on submit

Friendly error & success messages

♿ ACCESSIBILITY & USABILITY

Labels for all form fields

High contrast buttons

Tap-friendly spacing

Clear instructions in simple language

📦 FRONTEND DELIVERABLE EXPECTATION

AI agent should deliver:

Page layout structure

HTML/CSS/JS logic

WordPress page templates or blocks

Responsive design

Form validation (frontend only) -->



BACKEND MARKUP PROMPT (WORDPRESS)
📌 Project Title

Warranty Enrolment & Warranty Claim System – Backend & Admin (WordPress)

🎯 Backend Goal

Build a secure, scalable backend system in WordPress to:

Store warranty enrolments

Generate & manage Allot Numbers

Handle warranty claim tickets

Manage video uploads

Enable admin approval/rejection workflows

Trigger WhatsApp notifications automatically

Frontend UI is already completed and must connect to this backend via forms.

🏗️ BACKEND ARCHITECTURE
PLATFORM

WordPress

Custom Plugin (mandatory)

REST API / AJAX endpoints

Custom Database Tables (recommended)

📦 WORDPRESS PLUGIN REQUIREMENT
Plugin Name (Example)

warranty-management-system

Plugin Responsibilities

Enrolment handling

Claim ticket creation

Video storage & replacement

Admin dashboard

WhatsApp API integration

Status tracking & logs

🗄️ DATABASE DESIGN (CUSTOM TABLES)
1️⃣ Warranty Enrolment Table

wp_warranty_enrolments

id (PK)

allot_number (unique)

product_model

serial_number

purchase_date

user_name

user_mobile

user_email

user_address

warranty_status (ACTIVE / EXPIRED)

created_at

2️⃣ Warranty Claims Table

wp_warranty_claims

id (PK)

ticket_id (unique)

allot_number (FK)

issue_description

video_url

status (OPEN / APPROVED / REJECTED / RESUBMITTED)

admin_remark

created_at

updated_at

3️⃣ Activity Logs (Optional but Recommended)

wp_warranty_logs

id

ticket_id

action

actor (system/admin)

timestamp

🔢 ALLOT NUMBER & TICKET ID LOGIC
Allot Number

Auto-generated on enrolment

Format example:

WAR-YYYY-XXXXXX


Must be unique & non-editable

Ticket ID

Auto-generated on claim

Format:

TKT-YYYY-XXXXX

🔁 BACKEND FLOW – WARRANTY ENROLMENT
API / AJAX ENDPOINT

POST /warranty/enrol

LOGIC

Validate submitted form data

Generate unique Allot Number

Store enrolment data

Mark warranty as ACTIVE

Trigger WhatsApp message

RESPONSE

Success / Failure JSON response

🔁 BACKEND FLOW – WARRANTY CLAIM SUBMISSION
API / AJAX ENDPOINT

POST /warranty/claim

LOGIC

Validate Allot Number exists

Validate video file (type, size)

Upload & securely store video

Create warranty ticket

Status = OPEN

Trigger WhatsApp confirmation

🔄 RE-UPLOAD FLOW (REJECTED CLAIM)
API / AJAX ENDPOINT

POST /warranty/reupload

LOGIC

Verify ticket status = REJECTED

Replace old video

Update status = RESUBMITTED

Log action

Notify admin

🧑‍💻 ADMIN DASHBOARD (WORDPRESS)
MENU

Warranty Dashboard

Enrolments

Warranty Claims

Settings

Logs

🧾 ADMIN – WARRANTY CLAIM LIST
FEATURES

Table view

Filters:

Status

Date

Allot Number

Search functionality

🧾 ADMIN – CLAIM DETAIL PAGE
DISPLAY

User details

Product details

Issue description

Embedded video player

Previous rejection history

ADMIN ACTIONS

APPROVE

REJECT (mandatory remark)

🔔 ADMIN ACTION AUTOMATION
APPROVED

Update status = APPROVED

Close ticket

Send WhatsApp approval message

REJECTED

Update status = REJECTED

Save admin remark

Send WhatsApp re-upload request

📲 WHATSAPP API INTEGRATION
SUPPORTED PROVIDERS

Twilio

Meta WhatsApp Cloud API

Third-party gateway

TRIGGERS

Enrolment success

Claim submitted

Claim approved

Claim rejected

Re-upload request

MESSAGE TEMPLATE EXAMPLES

Enrolment

Your warranty is activated.
Allot No: {{allot_number}}

Claim Received

Warranty claim received.
Ticket ID: {{ticket_id}}

Approved

Your warranty claim has been approved.

Rejected

Your claim requires re-upload.
Reason: {{admin_remark}}

🔐 SECURITY & VALIDATION

Nonce verification

File type validation (mp4, mov, webm)

Max upload size

Role-based admin access

Sanitization & escaping

Rate limiting on form submits

⚙️ SETTINGS PANEL
CONFIGURABLE

WhatsApp API credentials

Max video size

Allowed formats

Instructional video URL

Warranty validity duration

📈 SCALABILITY & MAINTENANCE

Modular plugin structure

REST-ready architecture

Easy future mobile app integration

Logging & error monitoring

📦 BACKEND DELIVERABLE EXPECTATION

AI agent must deliver:

WordPress plugin structure

Database schema & migrations

API endpoints

Admin UI screens

WhatsApp integration logic

Security & validation layer