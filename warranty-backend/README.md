# Warranty Management System - WordPress Plugin

## Overview
Complete warranty enrolment, claims management, and WhatsApp notification system for WordPress.

## Features

### Core Functionality
✅ **Warranty Enrolment**
- Auto-generated Allot Numbers (WAR-YYYY-XXXXXX)
- Product & user information storage
- Active/Expired warranty status tracking

✅ **Warranty Claims**
- Auto-generated Ticket IDs (TKT-YYYY-XXXXX)
- Video upload functionality
- Issue description tracking
- Status management (OPEN, APPROVED, REJECTED, RESUBMITTED)

✅ **Admin Dashboard**
- Real-time statistics
- Claims management with approve/reject workflow
- Video player for claim review
- Activity logging
- Search and filter capabilities

✅ **WhatsApp Integration**
- Enrolment confirmation messages
- Claim received notifications
- Approval/Rejection alerts
- Supports Twilio, Meta Cloud API, and Custom Webhooks

### Database Tables
1. **wp_warranty_enrolments** - Store warranty registrations
2. **wp_warranty_claims** - Manage claim tickets
3. **wp_warranty_logs** - Activity tracking

## Installation

### Method 1: WordPress Admin Upload
1. Zip the `warranty-backend` folder
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Choose the ZIP file and click "Install Now"
4. Activate the plugin

### Method 2: Manual FTP Upload
1. Upload the `warranty-backend` folder to `/wp-content/plugins/`
2. Go to WordPress Admin → Plugins
3. Activate "Warranty Management System"

## Configuration

### 1. WhatsApp Setup
Navigate to **Warranty → Settings**

#### Option A: Twilio
- Sign up at https://www.twilio.com
- Get WhatsApp sandbox or approved sender
- Enter Account SID, Auth Token, and From Number

#### Option B: Meta WhatsApp Cloud API
- Create a Meta Business Account
- Set up WhatsApp Business API
- Enter Access Token and Phone Number ID

#### Option C: Custom Webhook
- Enter your webhook URL
- Plugin will POST: `{"mobile": "...", "message": "..."}`

### 2. Video Settings
- Set maximum upload size (default: 50MB)
- Enable/disable allowed video formats
- Configure warranty duration

## API Endpoints

### Enrolment
```php
POST /wp-admin/admin-ajax.php
action: wms_submit_enrolment
nonce: [from wmsAjax.enrolmentNonce]
```

**Parameters:**
- product_model
- serial_number
- purchase_date
- user_name
- user_mobile (10 digits)
- user_email
- user_address

**Response:**
```json
{
  "success": true,
  "data": {
    "message": "Warranty enrolment successful",
    "allot_number": "WAR-2026-123456"
  }
}
```

### Claim Submission
```php
POST /wp-admin/admin-ajax.php
action: wms_submit_claim
nonce: [from wmsAjax.claimNonce]
```

**Parameters:**
- allot_number
- issue_description
- video (file upload, max 50MB)

**Response:**
```json
{
  "success": true,
  "data": {
    "message": "Claim submitted successfully",
    "ticket_id": "TKT-2026-12345"
  }
}
```

### Video Reupload
```php
POST /wp-admin/admin-ajax.php
action: wms_reupload_video
nonce: [from wmsAjax.reuploadNonce]
```

**Parameters:**
- ticket_id
- video (new file)

## Admin Workflow

### Reviewing Claims
1. Go to **Warranty → Claims**
2. Filter by status or search
3. Click "View" on any claim
4. Watch uploaded video
5. Choose **Approve** or **Reject**
6. If rejecting, enter admin remark (sent via WhatsApp)

### WhatsApp Automation
- **Enrolment**: User receives Allot Number immediately
- **Claim Submitted**: Confirmation with Ticket ID
- **Approved**: Success notification
- **Rejected**: User gets remark + re-upload instructions

## Frontend Integration

### Include AJAX Script
Add this to your warranty pages:
```php
<?php wp_enqueue_script('wms-ajax'); ?>
```

### Enrolment Form Example
```javascript
jQuery.ajax({
    url: wmsAjax.ajaxUrl,
    type: 'POST',
    data: {
        action: 'wms_submit_enrolment',
        nonce: wmsAjax.enrolmentNonce,
        product_model: 'Turbo 65W',
        serial_number: 'SN123456',
        purchase_date: '2026-01-01',
        user_name: 'John Doe',
        user_mobile: '9876543210',
        user_email: 'john@example.com',
        user_address: 'Street, City'
    },
    success: function(response) {
        if (response.success) {
            alert('Enrolment successful! Allot Number: ' + response.data.allot_number);
        }
    }
});
```

### Video Upload Example
```javascript
var formData = new FormData();
formData.append('action', 'wms_submit_claim');
formData.append('nonce', wmsAjax.claimNonce);
formData.append('allot_number', 'WAR-2026-123456');
formData.append('issue_description', 'Device not charging');
formData.append('video', videoFile); // File input

jQuery.ajax({
    url: wmsAjax.ajaxUrl,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(response) {
        if (response.success) {
            alert('Claim submitted! Ticket: ' + response.data.ticket_id);
        }
    }
});
```

## File Structure
```
warranty-backend/
├── warranty-management.php     # Main plugin file
├── includes/
│   ├── class-database.php      # DB management
│   ├── class-enrolment.php     # Enrolment handler
│   ├── class-claim.php         # Claim handler
│   ├── class-whatsapp.php      # WhatsApp integration
│   └── class-ajax-handler.php  # AJAX setup
├── admin/
│   ├── class-admin.php         # Admin dashboard
│   ├── class-admin-enrolments.php
│   ├── class-admin-claims.php  # Claims management
│   └── class-settings.php      # Settings page
└── README.md
```

## Security Features
- ✅ Nonce verification on all AJAX calls
- ✅ Capability checks (manage_options)
- ✅ Input sanitization & validation
- ✅ SQL injection protection (prepared statements)
- ✅ Video type & size validation
- ✅ Secure file upload directory (.htaccess protection)

## Support
For issues or feature requests, contact the development team.

## Version
1.0.0

## License
GPL v2 or later
