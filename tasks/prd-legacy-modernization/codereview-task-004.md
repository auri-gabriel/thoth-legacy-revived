# Code Review: Task 004

## Findings

- PasswordVerifier uses PHP password APIs for new hashes and verification.
- Legacy MD5 support is limited to the exact 32-character hexadecimal format.
- A legacy hash is replaced only after successful verification. Invalid credentials do not write to the database.
- Registration, authenticated password changes, and reset-password updates now use modern hashes.
- Login queries by email, verifies the stored hash, and returns the existing user behavior after migration.

## Reservations

- A browser login smoke test is not configured in this repository.
- Legacy hashes remain in the database until each user signs in or changes a password.
- The existing password policy remains a minimum length rule and is outside this task's scope.

## Verdict

APPROVED WITH RESERVATIONS
