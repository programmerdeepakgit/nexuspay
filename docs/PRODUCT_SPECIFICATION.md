# PROJECT: NEXUS PAY 2.0
## Complete Platform Transformation, Development and Deployment

You are a senior full-stack developer, software architect, database engineer, UI/UX designer, API engineer and security specialist.

Your task is to transform my existing NEXUS PAY project into a complete, production-oriented, open-source payment-link platform.

This is NOT a request to create a basic payment form or a simple dashboard. Build a complete multi-user system that can be used by:

1. Individuals who simply want to create and share UPI payment links.
2. Small businesses that need to collect customer payments.
3. Developers who want to integrate payment collection into their own applications.
4. Businesses that want to manage multiple payment links and manually verify transactions.
5. Users who do not want to create an account but still want to create and manage payment links.

Existing project:
- Project ZIP: nexuspay_direct_payment_final.zip
- Current technology: PHP + MySQL.
- Hosting target: InfinityFree.
- Public website: https://nexuspay.free.nf
- License: MIT.
- Preserve and improve the existing NEXUS PAY identity and dark futuristic visual theme.

IMPORTANT:
Inspect the complete existing source code before modifying anything. Preserve working features. Do not unnecessarily replace the existing technology stack. Do not create dummy features, non-functional buttons, fake analytics or simulated payment approvals.

The final deliverable must be a fully working, tested and documented project.

---

# 1. CORE PRODUCT VISION

NEXUS PAY must function as three products within one platform:

A. Direct UPI Payment Link Generator
B. Merchant Payment Management Dashboard
C. Developer Payment Integration Platform

A user should be able to create a payment page without registering, or register and manage all their payment activities from a permanent account.

The system must never require NEXUS PAY to collect or store UPI PINs, banking passwords or OTPs.

NEXUS PAY facilitates payment instructions and manual payment verification. It is not a bank, UPI processor or automatic payment settlement provider.

All payment confirmations must be based on actual merchant verification of received funds.

# 2. TECHNOLOGY AND HOSTING ARCHITECTURE

Continue using the existing PHP and MySQL architecture.

Hosting:
https://nexuspay.free.nf

Requirements:
- Compatible with InfinityFree shared hosting.
- PHP version compatible with the hosting environment.
- MySQL/MariaDB.
- Responsive HTML, CSS and JavaScript.
- Use PHP sessions securely.
- Use PDO prepared statements.
- No compulsory Node.js server.
- No compulsory Python server.
- No permanently running background process.
- No paid external service required for basic operation.

Use a modular architecture with:
- Authentication module.
- Guest account module.
- Merchant module.
- Payment link module.
- Checkout module.
- Submission module.
- Verification module.
- Email notification module.
- API module.
- Webhook module.
- Settings module.
- Admin module.
- Security module.

Use graceful fallbacks when InfinityFree does not support a required feature.

Do not claim a feature works on InfinityFree until it has been tested against its actual hosting limitations.

# 3. TWO ACCOUNT MODES

## 3.1 Guest Mode — No Registration Required

Visitors must be able to use the complete basic payment-link generator without creating an account.

Guest users can:
- Create payment links.
- Add UPI ID.
- Upload their QR code.
- Set recipient name.
- Set payment amount.
- Create fixed-amount links.
- Create variable-amount links.
- Add preset amount buttons.
- Customize payment instructions.
- Select dark or light checkout theme.
- Add or remove customer fields.
- Copy generated payment URLs.
- Preview payment pages.
- View payment submissions.
- Approve or reject submissions manually.
- Disable and enable their payment links.
- Delete links with typed confirmation.
- Export their transaction records.

Guest data must persist across browser restarts using localStorage or IndexedDB for local configuration and a secure server-side guest workspace for actual hosted links and payment submissions.

IMPORTANT:
Do not store payment screenshots or sensitive transaction information only in localStorage.

Each guest workspace must have a secure random identifier and a separate server-side ownership secret.

Never use predictable sequential IDs as access credentials.

Guest recovery:
- Provide an option to export a guest backup.
- Provide a secure guest workspace recovery mechanism.
- Warn users that clearing browser data without a backup may result in loss of access.
- Provide a secure upgrade-to-account feature.

## 3.2 Registered Account Mode

Users can register and log in.

Registration:
- Full name.
- Email.
- Password.
- Confirm password.
- Terms acceptance.

Features:
- Email verification.
- Secure login.
- Logout.
- Password reset.
- Session management.
- Account settings.
- Profile editing.
- Account deletion.
- Data export.

After registration, provide an option:

IMPORT MY GUEST DATA

The system must securely migrate:
- Payment links.
- UPI profiles.
- QR images.
- Payment submissions.
- Customer fields.
- Customization settings.
- Payment verification history.

Do not duplicate records during migration.

The account must become the permanent owner of successfully imported records.

Guest and account records must never be visible to other merchants.

# 4. MERCHANT DASHBOARD

Create a professional dashboard.

Sidebar:

- Overview
- Payment Links
- Transactions
- UPI Profiles
- Customers
- API & Integrations
- Webhooks
- Email Settings
- Checkout Customization
- Security
- Documentation
- Account Settings

Dashboard overview cards:

1. Total Payment Links.
2. Active Links.
3. Inactive Links.
4. Total Payment Submissions.
5. Approved Transactions.
6. Pending Approvals.
7. Rejected Transactions.
8. Total Approved Amount.
9. Pending Amount.
10. Recent Activity.

All financial totals must be calculated from verified records, not merely submitted UTRs or uploaded screenshots.

Charts:
- Approved payment activity.
- Daily submissions.
- Approval versus rejection.
- Payment-link performance.

Provide date filters:
- Today.
- Yesterday.
- Last 7 days.
- Last 30 days.
- Custom range.

Provide empty states for new users.

# 5. UPI PROFILE MANAGEMENT

This is one of the most important features.

Each merchant can create multiple UPI profiles.

UPI profile fields:
- Profile name.
- UPI ID.
- Recipient name.
- QR code image.
- Payment instructions.
- Default profile status.

Example:

Profile 1:
Name: Personal UPI
UPI ID: example@upi

Profile 2:
Name: Business UPI
UPI ID: business@upi

Features:
- Add profile.
- Edit profile.
- Delete profile.
- Upload or replace QR.
- Preview QR.
- Set default UPI profile.
- Copy UPI ID.
- Validate basic UPI ID format.

When creating a payment link, users can:

A. Select their default UPI profile.
B. Select another saved UPI profile.
C. Enter a new UPI ID specifically for that link.

If a new UPI ID is entered, offer:

SAVE AS NEW UPI PROFILE

UPI information must be snapshotted into the payment link at creation time so later profile changes do not silently alter existing payment instructions.

The checkout must display:
- Recipient name.
- UPI ID.
- QR code.
- Copy UPI ID button.
- Open supported UPI application button where available.

Never claim that opening a UPI application proves payment success.

# 6. PAYMENT LINK CREATOR

Create a powerful multi-step payment-link builder.

Step 1: Basic Information

- Internal link name.
- Payment page title.
- Description.
- Payment instructions.
- Merchant branding.
- Optional logo.

Step 2: UPI Configuration

- Select default UPI.
- Select saved UPI profile.
- Add a new UPI ID.
- Upload QR code.
- Set recipient name.

Step 3: Amount Configuration

Support:

A. Fixed amount.
B. Customer-entered variable amount.
C. Preset amount buttons.
D. Minimum and maximum amount.
E. Suggested amount.
F. Optional amount.

For example:

Select Amount:

₹99
₹199
₹499
₹999
Custom Amount

The merchant can customize every preset.

For variable-amount links:
- Customer enters amount.
- Validate amount on the server.
- Enforce configured minimum and maximum.
- Do not allow client-side amount manipulation to bypass restrictions.

For fixed-amount links:
- Customer cannot change the amount.

Step 4: Customer Information Fields

Default fields:
- Full name.
- Email.
- Phone number.
- Order ID.
- Reference information.
- Custom text.
- Custom dropdown.
- Custom number.
- Custom checkbox.

Each field must support:
- Add.
- Edit.
- Remove.
- Reorder.
- Required/optional.
- Placeholder.
- Help text.
- Validation.
- Visibility.

Allow the merchant to create a payment link with:
- All customer details.
- Only selected details.
- No customer details.

Provide a live checkout preview.

Step 5: Checkout Theme

Allow:
- Dark theme.
- Light theme.

Dark theme must be the default.

Step 6: Advanced Settings

- Link expiration date.
- Maximum submissions.
- Allow repeated submissions.
- Enable/disable link.
- Custom success message.
- Custom payment instructions.
- Redirect URL after submission.
- Internal notes.
- Optional order reference.
- Notification preferences.

Step 7: Review and Create

Show a complete preview.

Generate a secure, unique, shareable URL.

Example:
https://nexuspay.free.nf/pay/AbC123xyz

Provide:
- Copy URL.
- Open payment page.
- QR code for the link.
- Share button.
- Download QR.
- Edit link.
- Disable link.
- Delete link.

# 7. PAYMENT LINK MANAGEMENT

Every merchant must have a proper payment-link management table.

Columns:
- Link name.
- Short URL.
- UPI profile.
- Amount type.
- Active status.
- Total submissions.
- Approved count.
- Pending count.
- Rejected count.
- Approved amount.
- Created date.
- Actions.

Actions:
- View.
- Copy URL.
- Preview.
- Edit.
- Enable.
- Disable.
- Duplicate.
- Export transactions.
- Delete.

Activation:
Provide an instant active/inactive switch.

Inactive links must display a clear unavailable message to customers.

Deletion:
Require an explicit confirmation modal.

The user must type exactly:

DELETE

Only then enable the final deletion button.

Never delete a link when a user simply clicks outside the modal or presses Cancel.

Use soft deletion or archival where appropriate to preserve financial audit records.

# 8. PUBLIC PAYMENT CHECKOUT PAGE

This is the most important customer-facing interface.

URL:
https://nexuspay.free.nf/pay/{secure_token}

Create a beautiful, responsive checkout.

Default theme: Dark.

Optional theme: Light.

Visual style:
- Futuristic.
- Professional.
- Minimal.
- Premium.
- Smooth transitions.
- Clean typography.
- Subtle gradients.
- Excellent mobile responsiveness.

Checkout contents:

1. Merchant logo, if configured.
2. Payment page title.
3. Description.
4. Merchant/recipient name.
5. Selected UPI ID.
6. Copy UPI ID button.
7. QR code.
8. Payment amount.
9. Preset amount buttons when enabled.
10. Custom amount input when variable amount is enabled.
11. Customer information fields.
12. Payment instructions.
13. Payment submission form.

Display a clear notice:

"Complete the payment using your UPI application. After payment, enter the UTR/reference number or upload your payment screenshot. The merchant will manually verify your submission."

The customer must submit at least one of:

- UTR/reference/transaction number.
- Payment screenshot.

Both are optional individually, but at least one is mandatory.

Additional features:
- Amount summary.
- Form validation.
- Screenshot preview.
- Upload progress.
- Submission confirmation.
- Submission reference ID.
- Clear privacy notice.
- Merchant contact information, if provided.

Do not automatically approve any submission.

Do not treat screenshots or UTR numbers as verified bank transactions.

Do not show fake payment success animations.

After submission display:

"Your payment details have been submitted successfully. Your merchant will verify the transaction."

The customer must receive a unique submission reference.

# 9. TRANSACTION MANAGEMENT

Create a dedicated transaction dashboard.

Status values:
- Pending.
- Approved.
- Rejected.
- Under Review.

Transaction details:
- Submission ID.
- Payment link.
- Customer name.
- Customer email.
- Customer phone.
- Submitted amount.
- UTR/reference.
- Screenshot.
- Submission date.
- Verification date.
- Current status.
- Merchant notes.

Provide filters:
- All.
- Pending.
- Approved.
- Rejected.
- Under Review.

Search:
- UTR.
- Customer.
- Submission ID.
- Link name.

Merchant actions:

APPROVE:
- Verify that the actual money has reached the merchant's account.
- Add an optional internal note.
- Confirm approval.
- Record approving merchant and timestamp.
- Trigger configured notification.

REJECT:
- Require a reason.
- Save rejection reason.
- Trigger notification if enabled.

UNDER REVIEW:
- Mark suspicious or unclear submissions for further verification.

Prevent duplicate UTR submissions where possible.

Flag suspicious duplicate UTRs across the platform for review, but do not expose one merchant's private transaction information to another merchant.

Never allow customers to approve their own transactions.

Keep a permanent audit trail for status changes.

# 10. CUSTOMER NOTIFICATIONS

Provide two notification systems.

A. AUTOMATIC EMAIL

Use configurable SMTP.

Features:
- SMTP host.
- Port.
- Encryption.
- Username.
- Password.
- Sender email.
- Sender name.
- Test email.
- Enable/disable notifications.

Never expose SMTP passwords in the frontend.

Never send a user's account password by email.

Email templates:
- Registration verification.
- Password reset.
- Payment submitted.
- Payment approved.
- Payment rejected.
- Merchant notification of new submission.

Merchant should be able to customize:
- Email subject.
- Email content.
- Merchant name.
- Footer.
- Support contact.

B. MANUAL WHATSAPP AND GMAIL NOTIFICATIONS

Some merchants may not want SMTP configuration.

Give them two additional options.

1. WhatsApp notification:
Generate a prewritten message and open the WhatsApp share/chat URL.

2. Gmail notification:
Open Gmail with prefilled recipient, subject and message.

Example message:

"Hello [Customer Name],

Your payment submission [Submission ID] for ₹[Amount] has been approved by [Merchant Name].

Thank you."

Also generate rejection messages.

The merchant must manually press Send in WhatsApp or Gmail.

Do not claim the message has been delivered automatically.

Allow merchants to configure notification preferences separately.

# 11. DEVELOPER API

NEXUS PAY must be usable as a payment-link backend by external applications.

Create a REST API.

Base URL:

https://nexuspay.free.nf/api/v1/

API authentication:
- Public API identifier.
- Secret API key.
- Key creation.
- Key revocation.
- Key regeneration.
- Key labels.
- Last-used information.
- Optional permissions/scopes.
- Environment labels if test mode is implemented.

Display the secret only once at creation.

Store API secrets as secure hashes and use constant-time verification.

Never expose secret keys in browser-side JavaScript.

Required endpoints:

POST /payment-links
GET /payment-links
GET /payment-links/{id}
PATCH /payment-links/{id}
DELETE /payment-links/{id}

GET /payments
GET /payments/{id}

POST /webhooks

Example request:

{
  "amount": 499,
  "currency": "INR",
  "amount_type": "fixed",
  "upi_profile_id": "profile_123",
  "customer_fields": {
    "name": true,
    "email": true
  },
  "return_url": "https://example.com/payment-result"
}

Example response:

{
  "success": true,
  "payment_link": {
    "id": "link_123",
    "url": "https://nexuspay.free.nf/pay/securetoken",
    "status": "active"
  }
}

For variable amount:

{
  "amount_type": "variable",
  "minimum_amount": 10,
  "maximum_amount": 10000,
  "preset_amounts": [99, 199, 499, 999]
}

Support:
- JSON requests.
- JSON responses.
- Consistent HTTP status codes.
- API validation.
- Authentication.
- Rate limiting where hosting permits.
- Idempotency keys.
- Pagination.
- Filtering.
- Clear error messages.

IMPORTANT:
An external application can create payment links and retrieve payment status, but it cannot approve transactions without merchant authorization.

The API must never return another merchant's information.

# 12. WEBHOOKS AND INTEGRATION

Allow merchants to register webhook endpoints.

Events:
- payment.submitted
- payment.approved
- payment.rejected
- payment.under_review
- payment_link.created
- payment_link.disabled
- payment_link.enabled

Webhook requirements:
- HMAC signature.
- Event ID.
- Timestamp.
- Retry mechanism when possible.
- Delivery logs.
- Response status.
- Manual retry.
- Secret regeneration.
- Replay protection.

Because shared hosting may not support background workers or reliable cron execution, provide a documented fallback using scheduled PHP tasks where supported and a manual retry mechanism.

Never silently mark an undelivered webhook as successful.

# 13. PAYMENT INTEGRATION EXAMPLES

Provide a dedicated Developer Documentation section.

Include complete working examples:

A. PHP integration.

B. JavaScript frontend with a PHP backend.

C. Python Flask integration.

D. Generic REST API integration.

Each example must show:

1. Creating an API key.
2. Sending a secure server-side request.
3. Creating a payment link.
4. Redirecting the customer to checkout.
5. Receiving a webhook.
6. Verifying the webhook signature.
7. Retrieving the payment status.
8. Handling pending, approved and rejected states.

Explain that API secrets must only be used on the developer's backend.

Provide downloadable or copyable code examples.

# 14. BUILT-IN SIMPLE PAYMENT MODE

Not every user is a developer.

Create a separate interface:

CREATE A SIMPLE PAYMENT LINK

This mode should require only:

- UPI ID.
- Recipient name.
- QR code.
- Fixed or variable amount.
- Optional payment instructions.

Generate the URL immediately.

The user can copy it and share it through:
- WhatsApp.
- Email.
- Telegram.
- SMS.
- Copy link.
- QR code.

The recipient can submit a UTR or screenshot.

The merchant can manually approve submissions.

# 15. CHECKOUT CUSTOMIZATION

Create a dedicated customization section.

Settings:
- Dark/light theme.
- Merchant logo.
- Brand name.
- Primary accent color.
- Checkout heading.
- Description.
- Instructions.
- Button text.
- Success message.
- Customer fields.
- Field order.
- Field required/optional.
- Show/hide merchant details.
- Show/hide QR.
- Show/hide UPI ID.
- Show/hide preset amounts.
- Custom footer.

The platform must preserve the NEXUS PAY identity without forcing every merchant to use identical branding.

Provide live preview on desktop and mobile.

Do not permit unsafe HTML or JavaScript injection through custom text.

# 16. SECURITY ARCHITECTURE

Security is mandatory.

Implement:

- Password hashing using PHP password_hash().
- Password verification using password_verify().
- PDO prepared statements.
- CSRF protection.
- XSS output escaping.
- Secure session cookies.
- Session ID regeneration after login.
- Login rate limiting.
- Password reset tokens with expiration.
- Email verification tokens.
- Random secure payment-link tokens.
- Ownership validation on every merchant resource.
- API authentication.
- API permission checks.
- Upload validation.
- File size limits.
- MIME validation.
- Random upload filenames.
- Private screenshot storage.
- No executable uploads.
- No directory listing.
- Protected configuration files.
- Audit logs.
- Secure error handling.

Important:
- Never store raw passwords.
- Never log API secrets.
- Never expose customer screenshots publicly.
- Never use predictable IDs as authorization.
- Never trust customer-submitted payment amounts.
- Never trust screenshots as proof of settlement.
- Never permit IDOR vulnerabilities.
- Never allow cross-merchant data access.

Use HTTPS in production.

If InfinityFree cannot satisfy a required security or storage condition, document the limitation and provide a secure alternative instead of pretending it is solved.

# 17. DATABASE DESIGN

Design a normalized MySQL schema.

Suggested tables:

users
guest_workspaces
guest_recovery_tokens
email_verifications
password_resets
user_sessions
merchant_settings
upi_profiles
payment_links
payment_link_fields
payment_submissions
payment_verification_logs
customers
api_keys
webhook_endpoints
webhook_deliveries
notification_templates
email_settings
audit_logs
rate_limits

Every merchant-owned table must have a merchant ownership relationship.

Use:
- Foreign keys where supported.
- Indexes.
- Unique constraints.
- Timestamps.
- Transaction-safe status updates.

Create proper installation and upgrade migrations.

Do not drop existing data during upgrades.

# 18. ADMINISTRATION

Create a platform administration area separate from merchant dashboards.

Admin functionality:
- View registered users.
- View guest workspaces in aggregate.
- Manage accounts.
- Suspend abusive accounts.
- Review reported links.
- View system health.
- Configure global settings.
- Manage upload limits.
- Manage API rate limits.
- View audit events.
- View platform statistics.

Do not give platform administrators unrestricted access to merchant passwords or secret API credentials.

Admin access must be protected by separate authorization and preferably two-factor authentication.

# 19. DESIGN AND USER EXPERIENCE

Preserve the existing NEXUS PAY visual identity.

Design language:
- Dark futuristic interface.
- Deep navy and black backgrounds.
- Subtle blue/purple accents.
- Glass-style cards used sparingly.
- Premium typography.
- Smooth micro-interactions.
- Clean dashboard.
- Strong contrast.
- Consistent spacing.

Dark mode is the default.

Light mode must also be fully designed, not just a color inversion.

Responsive requirements:
- Desktop.
- Laptop.
- Tablet.
- Mobile.

Create:
- Professional landing page.
- Login page.
- Signup page.
- Guest workspace.
- Merchant dashboard.
- Link builder.
- Payment checkout.
- Transaction manager.
- API documentation.
- Account settings.
- Admin dashboard.

Landing page sections:

1. Hero section.
2. How it works.
3. Payment-link generator.
4. Features.
5. Developer integration.
6. Security explanation.
7. Open-source information.
8. Documentation.
9. FAQ.
10. Footer.

Suggested hero copy:

"Your UPI. Your Payment Links. Your Control."

"Create customizable payment pages, collect payment details and manually verify every transaction. No complicated payment gateway integration required."

Do not advertise automatic UPI verification.

# 20. DATA EXPORT AND BACKUP

Allow merchants to export:
- Payment links.
- Transaction records.
- UPI profiles.
- Customer details.
- Verification history.

Formats:
- CSV.
- JSON.

Protect exports with authorization and prevent other merchants from downloading them.

Provide guest backup and restore.

Do not expose uploaded payment screenshots through public export URLs.

# 21. ADDITIONAL RELEVANT FEATURES

Implement these where compatible with the architecture:

1. Payment-link duplication.
2. Link expiration.
3. Submission limits.
4. Unique order references.
5. Customer history.
6. Merchant notes.
7. Search and advanced filters.
8. Bulk transaction export.
9. Link QR download.
10. Payment reminder message templates.
11. Customer submission confirmation page.
12. Merchant notification preferences.
13. Activity timeline.
14. Custom merchant branding.
15. Duplicate UTR warning.
16. Suspicious submission flagging.
17. Guest-to-account migration.
18. Multiple UPI profiles.
19. Payment-page preview.
20. Mobile-first checkout.
21. API usage statistics.
22. Webhook delivery logs.
23. Account data export.
24. Secure account deletion.
25. Privacy and terms pages.

Do not build features that depend on unsupported external services without documenting the dependency.

# 22. DOCUMENTATION

Create a complete README.md.

It must explain:

- What NEXUS PAY is.
- Features.
- Architecture.
- Requirements.
- Installation.
- InfinityFree deployment.
- Database configuration.
- Initial administrator setup.
- Guest mode.
- Account mode.
- Creating a UPI profile.
- Creating a payment link.
- Creating variable-amount links.
- Manual approval.
- Email configuration.
- WhatsApp/Gmail notification options.
- API key creation.
- API integration.
- Webhook setup.
- Security.
- Troubleshooting.
- Contribution guidelines.
- MIT license.

Also create:

docs/USER_GUIDE.md
docs/DEVELOPER_GUIDE.md
docs/API_REFERENCE.md
docs/WEBHOOKS.md
docs/SECURITY.md
docs/INFINITYFREE_DEPLOYMENT.md
docs/DATABASE.md
docs/FAQ.md

Include complete copyable code examples.

# 23. GITHUB OPEN-SOURCE PREPARATION

Prepare the repository for public GitHub hosting.

Include:
- LICENSE (MIT).
- README.md.
- CONTRIBUTING.md.
- SECURITY.md.
- .gitignore.
- CHANGELOG.md.
- .env.example or equivalent safe configuration example.
- Installation documentation.

Never include:
- Database passwords.
- SMTP passwords.
- API secrets.
- Production configuration.
- Customer data.
- Uploaded payment screenshots.
- Session files.
- Debug logs.

Provide a clean first-commit structure.

# 24. TESTING REQUIREMENTS

Test all important workflows.

Guest:
- Create workspace.
- Create payment link.
- Refresh browser.
- Recover workspace.
- Edit link.
- Disable link.
- Delete link with typed confirmation.
- Export data.

Registered user:
- Signup.
- Login.
- Logout.
- Email verification.
- Password reset.
- Import guest data.
- Create multiple UPI profiles.
- Set default UPI.
- Create link with another UPI.
- Manage transactions.

Customer:
- Open checkout.
- Select preset amount.
- Enter variable amount.
- Submit required fields.
- Upload screenshot.
- Submit UTR.
- Submit both.
- Reject missing payment evidence.
- Receive submission reference.

Merchant:
- View pending submissions.
- Approve.
- Reject.
- Mark under review.
- Check audit trail.
- Send notification.

Developer:
- Create API key.
- Create payment link.
- Retrieve payment status.
- Reject unauthorized requests.
- Verify webhook signatures.
- Test duplicate requests.

Security:
- Cross-merchant access attempts.
- CSRF.
- XSS.
- SQL injection.
- Invalid uploads.
- Unauthorized screenshots.
- Session handling.
- API key exposure.

Never report tests as passed unless they were actually executed.

# 25. DEVELOPMENT EXECUTION STRATEGY

Follow this order:

Phase 1: Inspect the existing ZIP and architecture.

Phase 2: Design the database and migration strategy.

Phase 3: Build secure authentication and guest workspaces.

Phase 4: Build merchant accounts and UPI profiles.

Phase 5: Build payment-link creation and management.

Phase 6: Build the public checkout.

Phase 7: Build transaction submissions and manual approvals.

Phase 8: Build notifications.

Phase 9: Build API and webhooks.

Phase 10: Build dashboard and customization.

Phase 11: Build documentation and GitHub files.

Phase 12: Test all features and fix errors.

Phase 13: Package the final project.

Do not stop after creating a UI prototype.

Do not leave buttons with placeholder alerts.

Do not replace real functionality with dummy data.

Do not unnecessarily change the existing PHP/MySQL stack.

Do not ask me to manually create individual source files.

Make the actual changes in the project.

If something cannot be implemented because of InfinityFree limitations, explain why and provide the best compatible alternative.

# 26. FINAL DELIVERABLES

Return:

1. Complete NEXUS PAY 2.0 source code.
2. Final ZIP file.
3. Complete SQL schema and migrations.
4. InfinityFree installation instructions.
5. Complete README.
6. API documentation.
7. Integration examples.
8. Security documentation.
9. MIT license.
10. GitHub upload commands.
11. List of implemented features.
12. List of tested features.
13. Known hosting limitations.

The final website must be deployable at:

https://nexuspay.free.nf

FINAL QUALITY STANDARD:

NEXUS PAY must look and behave like a professional SaaS product.

A non-technical person should be able to create a payment link in under a minute without registering.

A developer should be able to integrate payment-link creation into an existing application using clear API documentation.

A merchant should be able to manage multiple UPI profiles, payment links, submissions and manual approvals from one dashboard.

All financial approvals must remain under the merchant's control.

Build the complete working product, not just a demonstration.