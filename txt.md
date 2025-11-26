Implementation Plan: Critical Bug Fixes & Enhancements
Overview
This plan addresses 6 critical issues reported by the user, focusing on recording access, admin dashboard layout, subscription management, Zoom meeting sync, and user registration.

Issue 1: Admin Recording Password Prompt ⚠️ CRITICAL
Problem
When admin clicks "Watch" on a recording, Zoom asks for a password instead of auto-playing.

Root Cause
The meeting password is stored in the zoom_meetings table but not being passed correctly to the iframe URL.

Solution
Modify the 
recordingsIndex
 method in 
ZoomMeetingController
 to include meeting password in the data
Update the admin recordings view to pass the password with the URL
Append password to iframe URL using ?pwd=PASSWORD parameter
Display password in a notice card as fallback
Files to Modify
app/Http/Controllers/Admin/ZoomMeetingController.php
 (lines 980-1016)
resources/views/admin/zoom-meetings/recordings.blade.php
 (already updated)
Issue 2: User Recording Access Error ⚠️ CRITICAL
Problem
When user clicks "Access Now" and confirms, they get error: "Failed to grant access. Please try again or contact support."

Root Cause Analysis
The RecordingAccessService::grantAccess() method calls 
deductSession()
 which only updates the subscription table but doesn't use the SubscriptionUsageService::consumeSessions() method that properly records session usage.

Solution
Inject 
SubscriptionUsageService
 into 
RecordingAccessService
Replace 
deductSession()
 call with 
consumeSessions()
 to properly track usage
Add better error logging to identify exact failure point
Add try-catch with specific error messages
Files to Modify
app/Services/RecordingAccessService.php
 (lines 64-117)
app/Http/Controllers/User/RecordingController.php
 (lines 67-84) - improve error handling
Issue 3: Admin Dashboard Layout Reorganization
Current Layout Issues
Cards are not organized logically
Unnecessary cards (Pending Requests, Total Revenue, Today's Sessions)
Poor visual hierarchy
Desired Layout
Row 1: Key Metrics (4 cards)

Total Users
Active Subscriptions
Total Meetings
Upcoming Meetings
Row 2: Actions & Schedule (2 cards - keep as is)

Quick Actions
Upcoming Zoom Meetings
Row 3: Requests & Subscriptions (2 cards)

Pending Plan Requests (REMOVE)
Recent Subscriptions
Row 4: Analytics (2 cards)

Attendance Trend
Meeting-wise Attendance
Cards to Remove:

Pending Requests Card
Total Revenue Card
Today's Sessions Card
Files to Modify
resources/views/admin/dashboard.blade.php
Issue 4: Subscription Edit & Status Auto-Update
Problem 1: Status Not Auto-Updating After Admin Edit
When admin assigns a new plan to an expired subscription, the status remains "expired" instead of updating to "active".

Problem 2: Admin Can Edit Plan Field
Admin should only be able to edit remaining_sessions and valid_until. The plan should be locked/read-only.

Solution
Lock Plan Field: Make plan dropdown disabled in edit mode, only allow changing in create mode
Auto-Update Status Logic:
If valid_until >= today → status = "active"
If valid_until < today → status = "expired"
If remaining_sessions = 0 → status = "expired"
Implement this logic in the 
update()
 method before saving
Files to Modify
app/Http/Controllers/Admin/SubscriptionController.php
 (update method)
resources/views/admin/subscriptions/edit.blade.php
 (disable plan field)
Issue 5: Zoom Meeting Sync & Exception Handling
Problem 1: Deleted Meetings on Zoom
If a meeting is deleted from Zoom dashboard but exists in our database, edit/delete operations fail with errors.

Problem 2: Incomplete Sync
The "Sync Meetings" button doesn't sync:

Attendance for completed meetings
Recording status and links
Updated meeting details
Deleted meetings
Solution
A. Exception Handling for Deleted Meetings

Wrap Zoom API calls in try-catch blocks
If meeting not found on Zoom (404 error), mark it as "deleted" in our database
Show user-friendly message: "This meeting was deleted from Zoom"
Add "Restore" or "Remove" option for deleted meetings
B. Enhanced Sync Functionality

Sync new meetings from Zoom
Sync updated meeting details (topic, time, duration)
Sync attendance for completed meetings (auto-call 
syncAttendance
)
Sync recordings for completed meetings (auto-call 
syncRecordings
)
Mark meetings deleted on Zoom as "deleted" status
Update participant counts (invited for upcoming, attended for completed)
C. Video Icon Functionality

Upcoming meetings: Show "Join Meeting" button → opens join_url
Completed meetings: Show "View Recording" button → opens recording modal
Hide icon if no join_url (upcoming) or no recording (completed)
Files to Modify
app/Http/Controllers/Admin/ZoomMeetingController.php
:
update()
 method - add exception handling
destroy()
 method - add exception handling
sync()
 method - enhance to sync everything
app/Services/ZoomService.php
 - add exception handling for 404 errors
resources/views/admin/zoom-meetings/index.blade.php
 - update video icon logic
Add status column to zoom_meetings table (migration)
Issue 6: User Registration Page Simplification
Current Issues
Too many fields during registration
Email verification not implemented properly
Desired Changes
Registration Form Fields (Only 5)

Name
Email
Phone
Password
Confirm Password
Remove:

Address fields
Date of birth
Any other extra fields
Email Verification

Send welcome email with "Verify Email" button
User must verify email before accessing dashboard
Update email template to be more welcoming
Files to Modify
resources/views/auth/register.blade.php
 - simplify form
app/Http/Controllers/Auth/RegisteredUserController.php
 - remove validation for removed fields
app/Models/User.php
 - update fillable fields if needed
resources/views/emails/welcome.blade.php - add verify email button
database/migrations/*_create_users_table.php - check if columns need to be nullable
Implementation Order (Priority)
Phase 1: Critical Bugs (Issues 1 & 2) - IMMEDIATE
✅ Fix admin recording password (Issue 1)
⏳ Fix user recording access error (Issue 2)
Phase 2: Admin Improvements (Issues 3 & 4) - HIGH PRIORITY
⏳ Reorganize admin dashboard layout (Issue 3)
⏳ Fix subscription edit & auto-status (Issue 4)
Phase 3: Zoom Integration (Issue 5) - MEDIUM PRIORITY
⏳ Add exception handling for deleted meetings
⏳ Enhance sync functionality
⏳ Update video icon logic
Phase 4: User Experience (Issue 6) - LOW PRIORITY
⏳ Simplify registration form
⏳ Implement email verification
Testing Checklist
Issue 1 - Admin Recording
 Click "Watch" on recording → should auto-play or show password
 Password should be visible in notice card
 Copy button should work
Issue 2 - User Recording Access
 User clicks "Access Now" → should succeed
 Session should be deducted
 "Watch Now" button should appear
 Video should play when clicked
Issue 3 - Dashboard Layout
 Row 1 has 4 metric cards
 Row 2 has Quick Actions + Upcoming Meetings
 Row 3 has Recent Subscriptions only
 Row 4 has 2 attendance charts
 Removed cards are gone
Issue 4 - Subscription Edit
 Plan field is disabled/read-only in edit mode
 Changing valid_until to future date → status becomes "active"
 Changing valid_until to past date → status becomes "expired"
 Setting remaining_sessions to 0 → status becomes "expired"
Issue 5 - Zoom Sync
 Editing deleted meeting shows friendly error
 Sync button updates all meetings
 Attendance syncs for completed meetings
 Recordings sync for completed meetings
 Video icon shows "Join" for upcoming
 Video icon shows "Recording" for completed
Issue 6 - Registration
 Only 5 fields visible
 Registration succeeds
 Welcome email sent with verify button
 Email verification works
Risk Assessment
High Risk:

Issue 2 (Recording Access) - Database transaction, session deduction
Issue 5 (Zoom Sync) - External API calls, data consistency
Medium Risk:

Issue 4 (Subscription Status) - Business logic changes
Issue 3 (Dashboard Layout) - UI changes only
Low Risk:

Issue 1 (Admin Recording) - UI enhancement only
Issue 6 (Registration) - Form simplification
Rollback Plan
If any issue arises:

All changes are tracked in version control
Database migrations can be rolled back
Each issue is independent and can be reverted separately
Keep backup of modified files before starting