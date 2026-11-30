# HW3 Test Report

I ran the validation harness and tested the gift card workflows in GitHub Codespaces using PHP 8.3.33 with PDO SQLite. Before the CRUD tests, SQLite reported `ok` for `PRAGMA integrity_check`. The foreign key check returned no violations. The database contained 5 ACCOUNT rows and 20 GIFTCARD rows.

| ID | Steps and input | Expected result | Actual result | Status |
|---|---|---|---|---|
| T01 | Run `php tests/validation-tests.php`. | All seven cases print PASS. | All seven validation checks printed PASS in Codespaces. | Pass |
| T02 | Open the seeded gift card list. | The list displays card images, linked names, and points. | The list loaded the seeded cards with images, linked names, and points. SQLite reported 20 gift cards before testing. | Pass |
| T03 | Open Bookshop 75 from the list. | The details page shows card ID 19, its image and attributes, and navigation links. | The page displayed Bookshop 75, ID 19, Shopping, value 75, 7,500 points, and links to update, delete, and return to the list. | Pass |
| T04 | Add QA Demo Card, Shopping, value 12.50, and 1,250 points. | Return to the list with the new card visible. | The list displayed QA Demo Card with Shopping and 1,250 required points after submission. | Pass |
| T05 | Change QA Demo Card to QA Updated Card and save. | Display the revised name and preserve the other values. | The detail page displayed QA Updated Card (ID 21), Shopping, value 12.5, and 1,250 points. | Pass |
| T06 | Open the deletion confirmation for QA Updated Card (ID 21) and confirm. | The confirmation identifies the card. After confirmation the list no longer shows it. | The confirmation named QA Updated Card (ID 21). After confirmation the app returned to the list, where the test card was gone. | Pass |
| T07 | Submit a card name containing only spaces with Shopping, value 12.50, and 1,250 points. | The server rejects the submission and explains the name error. | The form displayed “Enter a card name of 1 to 100 characters” and retained the other values. | Pass |
| T08 | Open details with `card_id=abc`, then with `card_id=999999`. | Show distinct messages for a malformed ID and a missing record. | The app displayed “Invalid card ID” for `abc` and “Gift card not found” for `999999`. | Pass |

## Validation harness output

```text
PASS Valid Gift Card data
PASS Blank Card Name
PASS Invalid Card Type
PASS Zero Card Value
PASS Negative Card Value
PASS Invalid Points Required
PASS Malformed card ID
```

## HW4 test results

Executed through the PHP development server with independent HTTP cookie jars and a disposable copy of the bundled SQLite database. The submitted database retains the original seed balances.

| ID | Steps and input | Expected | Actual | Status |
|---|---|---|---|---|
| T09 | Log in as bsmith with the grading password. | Card list with Admin actions. | Card list opened and Add Customer was visible. | Pass |
| T10 | Log in as pjones with the grading password and open My Profile with another user ID in the URL. | Card list opens and profile stays scoped to pjones. | Login redirected to the card list and the profile still displayed pjones. | Pass |
| T11 | Submit a wrong password for bsmith, then try an unknown username. | Both failures produce the same generic error. | Both displayed “Invalid username or password.” | Pass |
| T12 | Open the card list with no authenticated session. | Redirect to login. | Login page opened. | Pass |
| T13 | As pjones, open Add Card, Update Card, Delete Card, and Add Customer URLs directly. | HTTP 403 for each. | All four returned HTTP 403. | Pass |
| T14 | As bsmith, create a test customer and repeat the same username. Verify the record and log in as the new user. | One customer with a hash and a zero-point account. Duplicate rejected. | First request confirmed creation, duplicate returned HTTP 422, the stored value was a password hash, the account had zero points, and the new customer logged in. | Pass |
| T15 | As pjones with 5,000 points, redeem Cafe 25 for 2,500 points. | Confirmation, one redemption row, and 2,500 remaining points. | Confirmation opened, row count increased from zero to one, and the balance fell to 2,500. | Pass |
| T16 | With 2,500 points remaining, attempt to redeem Cafe 100 for 10,000 points. | Helpful error and no change to balance or redemption count. | HTTP 422 with the points error, balance stayed at 2,500, and redemption count stayed at one. | Pass |
| Additional | Log out as pjones and reopen the profile. | Redirect to login after both requests. | Both requests ended at login. | Pass |
| Regression | As Admin, add, update, and confirm deletion of a new gift card. | Existing CRUD remains functional. | New card added, updated name appeared, and confirmed deletion removed the row. | Pass |

PHP syntax checks and all seven existing validation cases also passed.
