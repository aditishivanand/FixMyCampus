# Verification report
Executed in the creation environment: PHP 8.4 CLI syntax checks, JavaScript syntax check using the available Node CLI (testing only, not a project dependency), PHP pure-function tests, JavaScript CSV/calculator tests, local PHP server HTTP smoke tests.

Not executed: actual MySQL schema import, seeding, registration/login, complaint persistence, three-role end-to-end workflow, real image upload, AJAX against live database, browser visual/responsive checks, production deployment or security audit. The runtime had no MySQL server or PDO MySQL driver. Use the README setup and test the workflow in XAMPP before submission.

## Manual acceptance checklist
- Import schema and run seed; verify all three demo logins.
- Register a student; reject duplicate email/USN and invalid passwords.
- Submit a complaint with valid image; reject invalid type and >5 MB.
- Verify, assign, start, resolve, rate; observe live timeline and notifications.
- Try an unauthorized task ID in another account; expect denial.
- Upvote twice (second toggles off), confirm one vote per user.
- Check evidence hash; modify a test copy on disk and confirm Modified.
- Export CSV/JSON; import new campus category; confirm actual database changes.
- Check heatmap, visitor count, priority override, sorting, dark mode and mobile layout.
- Verify protected file paths return 403 and replace demo credentials before hosting.

## Executed unit checks
```
PASS critical hazard
PASS priority formula
PASS critical override protection
PASS priority band
PASS complaint ID
PASS selection sort ascending
PASS selection sort descending
PASS staff access denied
PASS community verified access
PASS empty analytics
PASS HTML escape
PASS CSV quoted commas, quotes and newlines
PASS CSV roundtrip
PASS Sum
PASS Product
PASS Difference
PASS Remainder
PASS Quotient
PASS Power
PASS Square root
PASS Square
PASS divide by zero rejected
PASS negative square root rejected
```
