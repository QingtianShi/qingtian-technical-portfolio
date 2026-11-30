# AirAsia Rewards Redemption

HW4 extends the PHP, PDO, and SQLite gift card catalog with login, role-based access, customer accounts, and rewards redemption.

## Run in Codespaces

From the project root, check for PHP 8.1+ with mbstring and PDO SQLite backed by SQLite 3.35+, then start the development server.

```sh
php -v
php -m | grep -i pdo_sqlite
php -S 0.0.0.0:8000 router.php
```

Open forwarded port 8000 in the browser. Keep the forwarded port private. The project includes a seeded database. To build a fresh copy in a different file:

```sh
sqlite3 /tmp/airasia-hw4-rebuilt.db < database/schema.sql
sqlite3 /tmp/airasia-hw4-rebuilt.db < database/seed.sql
sqlite3 database/rewards.db 'PRAGMA integrity_check; SELECT COUNT(*) FROM ACCOUNT; SELECT COUNT(*) FROM GIFTCARD;'
```

Run the validation harness with `php tests/validation-tests.php`.

## Requirements and implementation decisions

The Air Asia Web Application Requirements Document (updated February 13, 2019) defines ACCOUNT as `accountId`, `userId`, `accountType`, and `points`, and GIFTCARD as `cardId`, `cardName`, `cardType`, `cardValue`, and `points`. USER stores the login identity and hashed password. ACCOUNT belongs to USER, and REDEMPTION records the date, card, account and points spent. The bundled database preserves the HW3 accounts and cards.

The grading logins are Admin `bsmith` / `mysecret` and Customer `pjones` / `acrobat`. These are local classroom fixtures. Both open the gift card list after signing in.

The requirements document lists both Admin and Customer under “Redeem gift cards,” so both roles may redeem against their own Rewards account. My Profile stays Customer-only. A gift card with a redemption history is retained to preserve the foreign-key relationship. New customers receive a zero-point Rewards account.

The requirements define `cardType` as required text of up to 100 characters and provide no list of allowed values. The HW3 handout requires an allowlist, so this implementation uses Dining, Shopping, and Travel as demo categories. It uses shared placeholder gift card artwork because the HW2 files were unavailable. The HW3-specific workflow displays the detail page after update and requires a confirmation page and POST for deletion.

## Use Case Traceability

| Use case | PHP page | Database table | Test evidence |
|---|---|---|---|
| View a List of Gift Cards | card-list.php | GIFTCARD | T02 checks the seeded card list and its details links. |
| View Details of One Gift Card | card-details.php | GIFTCARD | T03 checks the fields and links on a selected card. |
| Add data for a new gift card | card-add.php | GIFTCARD | T04 checks that a valid submission appears on the list. |
| Update data for one gift card | card-update.php | GIFTCARD | T05 checks prepopulation and confirms the edited data after saving. |
| Delete a card | card-delete.php | GIFTCARD | T06 checks that the confirmation page preserves the row and that confirmed deletion removes it. |

| Login | login.php, authenticate.php | USER | T09–T12 |
| Log out of the system | logout.php | Session only | Logout and protected-route redirect verified. |
| Add a customer | cust-add.php | USER, ACCOUNT | T13–T14 |
| View customer profile and points | customer-profile.php | USER, ACCOUNT | T10 verifies profile ownership. |
| Redeem gift cards | redeem.php, process-redemption.php | ACCOUNT, GIFTCARD, REDEMPTION | T15–T16 verify balance and redemption row changes. |

See [test-report.md](test-report.md) for steps, observations, and verification status.
