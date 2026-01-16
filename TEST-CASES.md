# WARRANTY MANAGEMENT SYSTEM - TEST CASES

## Test Case Document
**Project:** Warranty Management System  
**Version:** 1.0.0  
**Date:** 2026-01-14  
**Test Environment:** Development/Staging  

---

## TEST SCOPE

### Components to Test
1. Frontend UI (HTML/CSS/JS)
2. Backend API Endpoints
3. Database Operations
4. Admin Dashboard
5. WhatsApp Integration
6. Security & Validation
7. File Upload System

---

## SECTION 1: FRONTEND TESTING

### TC-F-001: Homepage Display
**Priority:** High  
**Module:** Frontend - Homepage  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to index.html | Homepage loads within 3 seconds |
| 2 | Check navbar visibility | Logo, navigation links, and "Check Warranty" button visible |
| 3 | Verify hero section | Hero text, buttons, and image display correctly |
| 4 | Scroll to features | Feature cards visible with icons and descriptions |
| 5 | Check footer | Footer with company info, links, and social icons present |
| 6 | Test responsive design | Layout adapts correctly on mobile (375px), tablet (768px), desktop (1200px) |
| 7 | Click "Claims" button | Redirects to warranty-landing.html |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-F-002: Warranty Landing Page
**Priority:** High  
**Module:** Frontend - Navigation  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to warranty-landing.html | Page loads with centered card layout |
| 2 | Check logo display | Shield icon logo visible at top |
| 3 | Verify title | "Warranty Services" heading visible |
| 4 | Check button layout | Two large buttons: "Warranty Enrolment" and "Warranty Claim" |
| 5 | Test button styling | Buttons have icons, proper colors, hover effects |
| 6 | Click "Warranty Enrolment" | Redirects to enrolment.html |
| 7 | Click "Warranty Claim" | Redirects to claim-instructions.html |
| 8 | Check footer links | Privacy, Terms, Support links present |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-F-003: Enrolment Form Validation
**Priority:** Critical  
**Module:** Frontend - Enrolment  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to enrolment.html | Form displays with all fields |
| 2 | Click Submit (empty form) | Browser shows "Please fill out this field" |
| 3 | Enter invalid email format | Validation error appears |
| 4 | Enter mobile < 10 digits | Error: "Mobile number must be 10 digits" |
| 5 | Enter mobile > 10 digits | Error: "Mobile number must be 10 digits" |
| 6 | Leave consent unchecked | Submit button remains disabled |
| 7 | Check consent checkbox | Submit button becomes enabled |
| 8 | Fill all fields correctly | Form submits successfully |
| 9 | Check success message | Success card appears with Allot Number placeholder |
| 10 | Click "Back to Home" | Redirects to index.html |

**Test Data:**
```
Product Model: Turbo 65W
Serial Number: SN123456789
Purchase Date: 2026-01-10
Name: John Doe
Mobile: 9876543210
Email: john@example.com
Address: 123 Test Street, City
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-F-004: Video Instruction Page
**Priority:** High  
**Module:** Frontend - Claim Instructions  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to claim-instructions.html | Page loads with video player |
| 2 | Check "Continue" button state | Button is disabled initially |
| 3 | Play video | Video starts playing |
| 4 | Check progress bar | Progress bar fills as video plays |
| 5 | Skip to end of video | Progress reaches 100% |
| 6 | Check button state | "Continue to Claim" button becomes enabled |
| 7 | Click "Continue to Claim" | Redirects to claim-submission.html |
| 8 | Return and reload page | Button is disabled again (no session memory) |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-F-005: Claim Submission Form
**Priority:** Critical  
**Module:** Frontend - Claim Submission  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to claim-submission.html | Form displays with file upload area |
| 2 | Click Submit (no video) | Alert: "Please upload the issue video first" |
| 3 | Upload image file (.jpg) | Error: "Please upload a valid video file" |
| 4 | Upload large video (>50MB) | Error: "File size exceeds 50MB limit" |
| 5 | Upload valid video (.mp4) | File name appears with checkmark |
| 6 | Enter Allot Number | Field accepts input |
| 7 | Enter description < 20 chars | Validation error (min 20 characters) |
| 8 | Enter description ≥ 20 chars | Validation passes |
| 9 | Submit valid form | Loading spinner appears, then success message |
| 10 | Check success card | Shows Ticket ID placeholder and WhatsApp notice |

**Test Data:**
```
Allot Number: WAR-2026-123456
Description: The charger is not working properly. It does not charge my device.
Video: test-video.mp4 (< 50MB)
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-F-006: Cross-Browser Compatibility
**Priority:** Medium  
**Module:** Frontend - Compatibility  

| Browser | Version | Homepage | Forms | Video | Result |
|---------|---------|----------|-------|-------|--------|
| Chrome | Latest | [ ] | [ ] | [ ] | Pass/Fail |
| Firefox | Latest | [ ] | [ ] | [ ] | Pass/Fail |
| Safari | Latest | [ ] | [ ] | [ ] | Pass/Fail |
| Edge | Latest | [ ] | [ ] | [ ] | Pass/Fail |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 2: BACKEND API TESTING

### TC-B-001: Database Table Creation
**Priority:** Critical  
**Module:** Backend - Database  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Activate plugin | No PHP errors |
| 2 | Check wp_warranty_enrolments table | Table exists with correct schema |
| 3 | Check wp_warranty_claims table | Table exists with correct schema |
| 4 | Check wp_warranty_logs table | Table exists with correct schema |
| 5 | Verify foreign key constraint | allot_number in claims references enrolments |
| 6 | Check upload directory | /wp-content/uploads/warranty-videos/ exists |
| 7 | Check .htaccess file | Security rules present in upload directory |

**SQL Verification:**
```sql
SHOW TABLES LIKE 'wp_warranty%';
DESCRIBE wp_warranty_enrolments;
DESCRIBE wp_warranty_claims;
DESCRIBE wp_warranty_logs;
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-B-002: Allot Number Generation
**Priority:** Critical  
**Module:** Backend - ID Generation  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Call generate_allot_number() | Returns format: WAR-YYYY-XXXXXX |
| 2 | Check year component | Year matches current year (2026) |
| 3 | Check number component | 6-digit random number (000001-999999) |
| 4 | Generate 100 allot numbers | All numbers are unique |
| 5 | Verify database uniqueness | No duplicate allot_number in table |

**Test Code:**
```php
$allot = WMS_Database::generate_allot_number();
// Should return: WAR-2026-123456 (example)
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-B-003: Enrolment API Endpoint
**Priority:** Critical  
**Module:** Backend - API  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | POST to /admin-ajax.php (missing nonce) | 403 Error: Security verification failed |
| 2 | POST with invalid nonce | 403 Error |
| 3 | POST with missing required field | 400 Error: Missing required field |
| 4 | POST with invalid email | 400 Error: Invalid email address |
| 5 | POST with 9-digit mobile | 400 Error: Mobile number must be 10 digits |
| 6 | POST with 11-digit mobile | 400 Error: Mobile number must be 10 digits |
| 7 | POST with all valid data | 200 Success with allot_number |
| 8 | Check database record | New record inserted correctly |
| 9 | Verify allot_number uniqueness | Generated number is unique |
| 10 | Check activity log | Enrolment log entry created |

**Test Request:**
```javascript
POST /wp-admin/admin-ajax.php
{
  action: "wms_submit_enrolment",
  nonce: "valid_nonce",
  product_model: "Turbo 65W",
  serial_number: "SN987654321",
  purchase_date: "2026-01-10",
  user_name: "Jane Smith",
  user_mobile: "9123456789",
  user_email: "jane@example.com",
  user_address: "456 Test Ave, Town"
}
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "message": "Warranty enrolment successful",
    "allot_number": "WAR-2026-XXXXXX"
  }
}
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-B-004: Claim Submission API
**Priority:** Critical  
**Module:** Backend - Claims  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | POST claim (invalid allot_number) | 404 Error: Invalid Allot Number |
| 2 | POST claim (expired warranty) | 400 Error: Warranty is not active |
| 3 | Upload non-video file | 400 Error: Only video files allowed |
| 4 | Upload 60MB video | 400 Error: File exceeds 50MB limit |
| 5 | Upload valid video + data | 200 Success with ticket_id |
| 6 | Check database | Claim record created with OPEN status |
| 7 | Check video storage | Video file saved in warranty-videos/ |
| 8 | Verify ticket_id format | Matches TKT-YYYY-XXXXX pattern |
| 9 | Check activity log | "Claim Submitted" log entry exists |

**Test Request:**
```javascript
POST /wp-admin/admin-ajax.php
FormData:
  action: "wms_submit_claim"
  nonce: "valid_nonce"
  allot_number: "WAR-2026-123456"
  issue_description: "Charger stopped working after 2 months of use"
  video: [File: issue-video.mp4]
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "message": "Claim submitted successfully",
    "ticket_id": "TKT-2026-XXXXX"
  }
}
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-B-005: Video Reupload API
**Priority:** High  
**Module:** Backend - Reupload  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | POST reupload (OPEN claim) | 400 Error: Only rejected claims can be reuploaded |
| 2 | POST reupload (APPROVED claim) | 400 Error |
| 3 | POST reupload (REJECTED claim) | 200 Success |
| 4 | Check old video file | Old video deleted from server |
| 5 | Check new video file | New video saved successfully |
| 6 | Check claim status | Status updated to RESUBMITTED |
| 7 | Check admin_remark field | Set to NULL |
| 8 | Check activity log | "Video Reuploaded" entry created |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 3: ADMIN DASHBOARD TESTING

### TC-A-001: Admin Dashboard Access
**Priority:** High  
**Module:** Admin - Dashboard  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Login as Subscriber role | "Warranty" menu not visible |
| 2 | Login as Editor role | "Warranty" menu not visible |
| 3 | Login as Administrator | "Warranty" menu visible in sidebar |
| 4 | Click "Warranty" menu | Dashboard page loads |
| 5 | Check statistics cards | 4 cards: Total Enrolments, Active Warranties, Total Claims, Pending Review |
| 6 | Verify stat numbers | Numbers match database counts |
| 7 | Check quick actions | 3 buttons: Review Claims, View Enrolments, Settings |
| 8 | Check recent claims table | Shows last 10 claims with details |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-002: Enrolments List Page
**Priority:** Medium  
**Module:** Admin - Enrolments  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to Warranty → Enrolments | Table displays all enrolments |
| 2 | Check column headers | Allot Number, User, Product, Purchase Date, Status, Enrolled |
| 3 | Test search with allot number | Correct enrolment appears |
| 4 | Test search with user name | Matching records appear |
| 5 | Test search with mobile | Matching records appear |
| 6 | Verify status badges | ACTIVE badges are green |
| 7 | Check data accuracy | All fields match database |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-003: Claims List Page
**Priority:** High  
**Module:** Admin - Claims List  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to Warranty → Claims | Table displays all claims |
| 2 | Filter by status: OPEN | Only OPEN claims shown |
| 3 | Filter by status: APPROVED | Only APPROVED claims shown |
| 4 | Filter by status: REJECTED | Only REJECTED claims shown |
| 5 | Clear filter | All claims shown again |
| 6 | Search by ticket_id | Correct claim appears |
| 7 | Search by allot_number | Claims with that allot shown |
| 8 | Search by user name | Matching claims appear |
| 9 | Check status badges | Correct colors: OPEN=orange, APPROVED=green, REJECTED=red, RESUBMITTED=blue |
| 10 | Click "View" button | Redirects to claim detail page |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-004: Claim Detail Page
**Priority:** Critical  
**Module:** Admin - Claim Review  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Click "View" on OPEN claim | Detail page loads |
| 2 | Check video player | Video displays and plays correctly |
| 3 | Test video controls | Play, pause, volume, fullscreen work |
| 4 | Click "Download Video" | Video downloads successfully |
| 5 | Check issue description | Full description visible |
| 6 | Check user details card | Name, mobile, email displayed |
| 7 | Check product details card | Model, serial, purchase date shown |
| 8 | Check activity log table | All actions logged with timestamps |
| 9 | Verify admin actions visible | "Approve" and "Reject" buttons present |
| 10 | Check for APPROVED claim | No action buttons (claim closed) |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-005: Approve Claim Workflow
**Priority:** Critical  
**Module:** Admin - Approve  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Open OPEN claim detail | Approve button visible |
| 2 | Click "Approve Claim" button | Confirmation or immediate action |
| 3 | Check claim status | Status updated to APPROVED |
| 4 | Check database | status field = 'APPROVED' |
| 5 | Check activity log | "Status changed to APPROVED" entry added |
| 6 | Verify WhatsApp sent | Approval message logged/sent |
| 7 | Return to claims list | Claim shows green APPROVED badge |
| 8 | Open approved claim again | No action buttons visible |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-006: Reject Claim Workflow
**Priority:** Critical  
**Module:** Admin - Reject  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Open OPEN claim detail | Reject button visible |
| 2 | Click "Reject Claim" | Remark textarea appears |
| 3 | Click Confirm (empty remark) | Validation error: required field |
| 4 | Enter rejection reason | Text accepted |
| 5 | Click "Confirm Rejection" | Claim status changes |
| 6 | Check claim status | Status = REJECTED |
| 7 | Check admin_remark field | Remark saved in database |
| 8 | Check yellow remark box | Displays on detail page |
| 9 | Verify WhatsApp sent | Rejection message with remark sent |
| 10 | Check activity log | "Status changed to REJECTED" logged |

**Test Data:**
```
Admin Remark: "Video is too dark. Please record in better lighting and show the serial number clearly."
```

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-A-007: Settings Page
**Priority:** High  
**Module:** Admin - Settings  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Navigate to Warranty → Settings | Settings page loads |
| 2 | Check WhatsApp enable checkbox | Checkbox present and functional |
| 3 | Select provider: Twilio | Twilio fields appear |
| 4 | Select provider: Meta | Meta fields appear |
| 5 | Select provider: Custom | Custom webhook field appears |
| 6 | Enter Twilio credentials | Fields accept input |
| 7 | Set max video size to 100MB | Value saved |
| 8 | Uncheck MP4 format | Checkbox unchecked |
| 9 | Click "Save Settings" | Success message appears |
| 10 | Reload page | Settings persist correctly |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 4: WHATSAPP INTEGRATION TESTING

### TC-W-001: Twilio Integration
**Priority:** High  
**Module:** WhatsApp - Twilio  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Configure Twilio credentials | Settings saved |
| 2 | Submit enrolment | API call to Twilio made |
| 3 | Check Twilio logs | Message sent successfully |
| 4 | Verify mobile receives message | WhatsApp message received |
| 5 | Check message content | Contains correct Allot Number |
| 6 | Submit claim | Claim received message sent |
| 7 | Approve claim | Approval message sent |
| 8 | Reject claim | Rejection message with remark sent |

**Test Mobile:** +919876543210  

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-W-002: Meta WhatsApp Cloud API
**Priority:** High  
**Module:** WhatsApp - Meta  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Configure Meta credentials | Settings saved |
| 2 | Submit test enrolment | API call to Meta Graph API |
| 3 | Check Meta dashboard | Message delivery confirmed |
| 4 | Verify message format | Proper formatting maintained |
| 5 | Test with international number | Message sent successfully |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-W-003: Custom Webhook
**Priority:** Medium  
**Module:** WhatsApp - Custom  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Set webhook URL | URL saved in settings |
| 2 | Submit enrolment | POST request sent to webhook |
| 3 | Check webhook payload | JSON: {"mobile": "...", "message": "..."} |
| 4 | Verify content-type header | application/json |
| 5 | Check webhook response | 200 status code |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 5: SECURITY TESTING

### TC-S-001: SQL Injection Prevention
**Priority:** Critical  
**Module:** Security - Database  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Submit enrolment with `' OR '1'='1` as name | Data sanitized, no SQL injection |
| 2 | Submit claim with `'; DROP TABLE--` in description | Threat neutralized |
| 3 | Search with SQL keywords | Prepared statements prevent injection |
| 4 | Test all input fields | All inputs properly escaped |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-S-002: XSS Prevention
**Priority:** Critical  
**Module:** Security - XSS  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Submit `<script>alert('XSS')</script>` as name | Script not executed, displayed as text |
| 2 | Enter HTML tags in description | Tags escaped and rendered as text |
| 3 | Test admin remark with JS | Script sanitized |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-S-003: File Upload Security
**Priority:** Critical  
**Module:** Security - Upload  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Upload PHP file with .mp4 extension | Rejected based on MIME type |
| 2 | Upload malicious script as video | File type validation prevents upload |
| 3 | Access upload directory directly | .htaccess blocks directory listing |
| 4 | Attempt to execute PHP in uploads | Execution prevented by .htaccess |
| 5 | Upload 500MB file | Size limit enforced |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-S-004: Authentication & Authorization
**Priority:** Critical  
**Module:** Security - Access Control  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Access admin pages (logged out) | Redirect to login |
| 2 | Access as Subscriber | Menu not visible, direct URL blocked |
| 3 | Access as Editor | No access to warranty admin |
| 4 | Tamper with nonce | Request rejected with 403 |
| 5 | Replay old nonce | Request rejected |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 6: PERFORMANCE TESTING

### TC-P-001: Page Load Times
**Priority:** Medium  
**Module:** Performance  

| Page | Target | Actual | Result |
|------|--------|--------|--------|
| Homepage | < 3s | _____ | Pass/Fail |
| Enrolment Form | < 2s | _____ | Pass/Fail |
| Admin Dashboard | < 3s | _____ | Pass/Fail |
| Claims List (100 records) | < 4s | _____ | Pass/Fail |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-P-002: Database Query Performance
**Priority:** Medium  
**Module:** Performance - DB  

| Query | Records | Target | Actual | Result |
|-------|---------|--------|--------|--------|
| Get all enrolments | 1000 | < 500ms | _____ | Pass/Fail |
| Get all claims | 1000 | < 500ms | _____ | Pass/Fail |
| Search claims | 1000 | < 300ms | _____ | Pass/Fail |
| Filter by status | 1000 | < 200ms | _____ | Pass/Fail |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## SECTION 7: EDGE CASES & REGRESSION

### TC-E-001: Concurrent Submissions
**Priority:** Medium  
**Module:** Edge Cases  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Submit 10 enrolments simultaneously | All get unique allot numbers |
| 2 | Submit 10 claims simultaneously | All get unique ticket IDs |
| 3 | Check for collisions | No duplicate IDs generated |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

### TC-E-002: Special Characters Handling
**Priority:** Medium  
**Module:** Edge Cases  

| Step | Action | Expected Result |
|------|--------|----------------|
| 1 | Name with apostrophe: O'Brien | Stored and displayed correctly |
| 2 | Description with quotes | Properly escaped |
| 3 | Unicode characters in name | Stored correctly (UTF-8) |
| 4 | Emoji in description | Handled gracefully |

**Status:** [ ] Pass [ ] Fail [ ] Not Tested  
**Notes:** _________________________

---

## TEST EXECUTION SUMMARY

### Overall Statistics
- **Total Test Cases:** 35
- **Passed:** _____
- **Failed:** _____
- **Not Tested:** _____
- **Blocked:** _____

### Critical Issues Found
1. ________________________________
2. ________________________________
3. ________________________________

### Medium Issues Found
1. ________________________________
2. ________________________________

### Recommendations
1. ________________________________
2. ________________________________
3. ________________________________

---

## SIGN-OFF

**Tested By:** _____________________  
**Date:** _____________________  
**Status:** [ ] Approved for Production [ ] Needs Fixes [ ] Rejected  

**Notes:**
_______________________________________________________________
_______________________________________________________________
_______________________________________________________________
