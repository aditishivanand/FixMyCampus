# FixMyCampus — Project report
## Abstract
FixMyCampus centralizes infrastructure reports, assignment, repairs and feedback through three role-based web interfaces. It demonstrates full-stack web programming without external APIs or frameworks.
## Problem and existing system
Verbal reports and informal messages are difficult to track; maintenance teams may lack location, urgency and evidence. A centralized complaint record provides traceability.
## Objectives
Report issues, assign technicians, track status, calculate priority, maintain evidence, collect feedback and visualize maintenance data.
## Requirements
PHP 8.1+, PDO MySQL, fileinfo, MySQL/MariaDB, Apache or local PHP server, browser and writable private file storage. HTML/CSS/JS/jQuery are the presentation layer.
## Modules and data model
Student reports and votes; admin verifies and assigns; staff updates and resolves; notifications and analytics read persistent records. The users table relates to complaints as reporter and technician; buildings relate to rooms; categories classify complaints; complaint history, evidence, votes, feedback, reopening requests and notifications link to complaints. Visits and login attempts support metrics and security. Contact messages store public contact form submissions.
## Algorithms
Priority = min(100, severity × 20 + votes × 2 + unresolved days × 3); critical severity always yields 100. Manual PHP selection sort orders users by name or code. SHA-256 checks file integrity against a saved digest, not authenticity. AJAX polls live complaint details and notifications every 12 seconds while visible.
## Security
Prepared statements, session regeneration, CSRF, role/ownership checks, password hashing, MIME/size checks, randomized upload names and protected storage. The prototype still requires deployment-specific security review.
## Results and limitations
Source is implemented and syntax checked; database execution and end-to-end workflows are not verified in the creation environment. See TESTING.md and README.md for precise limitations.
## Conclusion
The system demonstrates an integrated web programming solution for campus maintenance and supports future real campus deployment after security review and operational testing.
