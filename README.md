# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

## GitHub Repository

Repository link: https://github.com/Vick-y913/dcit201-assignment2-php-22461089

- **Full name:** ADZINYO VICTORIA
- **Student ID:** 22461089

## Folder structure

```
dcit201-assignment2-php-22461089/
├── README.md
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    ├── saveReport.php
    ├── index.php
    └── output/
        ├── lab_scores.csv
        └── lab_scores.md
```

## How to run each question

You need PHP 8.1 or newer (the code uses `readonly` properties and enums). Run each question from inside its own folder:

```bash
cd q1-encapsulation && php index.php
cd q2-inheritance && php index.php
cd q3-polymorphism && php index.php
cd q4-abstraction && php index.php
```

Each `index.php` prints its results to the command line. `q4-abstraction/index.php` also writes `output/lab_scores.csv` and `output/lab_scores.md` (it creates the `output` folder if it is missing).

---

## Question 1: Encapsulation (Student Academic Record)

### Output of `php index.php`

```text
=== Q1: Encapsulation - StudentRecord ===

Record created: Adzinyo Victoria (22461089)

--- Valid scores ---
DCIT 201 = 85.0 -> accepted
DCIT 203 = 78.0 -> accepted
DCIT 205 = 72.0 -> accepted
DCIT 207 = 64.0 -> accepted
DCIT 209 = 49.0 -> accepted

--- Invalid scores ---
DCIT 211 = 120.0 (score above 100) -> rejected
DCIT 213 = -5.0 (score below 0) -> rejected
DCIT 201 = 90.0 (duplicate course) -> rejected
dcit 201 = 70.0 (lowercase course code) -> rejected
DCIT201 = 70.0 (missing space in course code) -> rejected
DCIT 20 = 70.0 (too few digits in course code) -> rejected

--- Summary ---
Course count: 5
Score for DCIT 201: 85
Score for DCIT 299 (not added): null
Average: 69.60

--- Grades ---
DCIT 201: A
DCIT 203: B+
DCIT 205: B
DCIT 207: C
DCIT 209: E
DCIT 299: N/A

--- try/catch tests ---
Empty name rejected: Name cannot be empty.
Bad student ID rejected: Student ID must be exactly 8 digits. Got: '12345'
Private scores blocked: Cannot access private property StudentRecord::$scores
studentId change blocked: Cannot modify readonly property StudentRecord::$studentId

Name after all tests: Adzinyo Victoria
Student ID after all tests: 22461089
```

### In your README: private vs readonly, and why `$studentId` is public readonly while `$scores` is private

`private` and `readonly` control two different things.

- **`private`** controls **who can see and change** a property. A private property can only be read and written by code inside the same class. Code outside the class cannot touch it at all.
- **`readonly`** controls **when** a property can be changed. A readonly property can be given a value only once (inside the class where it is declared). After that, no code can change it, not even code inside the class. A readonly property can still be `public`, so other code can read it but cannot write it.

So the two words are independent: `private` is about access, `readonly` is about one-time writing.

- **`$studentId` is `public readonly`** because the student ID is safe to show to everyone (public read), but it must never change after the record is created (readonly). The faculty office and other classes can read `$record->studentId`, but the try/catch test shows that `$record->studentId = '11111111';` fails with `Cannot modify readonly property StudentRecord::$studentId`.
- **`$scores` is `private`** because the scores array must be changed **only** through `addScore()`, which checks the course code, the 0 to 100 range and duplicates. If `$scores` were public, any code could add an invalid score or edit a score directly and skip all the checks. It is not `readonly`, because the class itself must still add scores to it. Outside code that tries to read `$record->scores` gets the error `Cannot access private property StudentRecord::$scores`.

---

## Question 2: Inheritance (Campus Shop Products)

### Output of `php index.php`

```text
=== Q2: Inheritance - Campus Shop Products ===

--- Product summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Ghana Fresh Yoghurt 500ml (FD-002) - GHS 25.50 | Expires: 2026-11-30
Wireless Mouse (EL-101) - GHS 150.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-205) - GHS 2199.00 | Warranty: 24 months | Storage: 128 GB

--- Expiry check (today = 2026-12-28) ---
FD-001 (expires 2027-06-30) expired? No
FD-002 (expires 2026-11-30) expired? Yes

--- Discount: inherited applyDiscount(), 10% off the phone ---
Before: Samsung Galaxy A15 (EL-205) - GHS 2199.00 | Warranty: 24 months | Storage: 128 GB
After:  Samsung Galaxy A15 (EL-205) - GHS 1979.10 | Warranty: 24 months | Storage: 128 GB

--- Inheritance checks ---
SmartPhone instanceof Product: Yes
SmartPhone instanceof ElectronicItem: Yes
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product
get_parent_class(Product): false
```

`applyDiscount()` is written only in `Product`. `SmartPhone` inherits it through `ElectronicItem` and does not rewrite it. `isExpired()` compares the expiry date with today's date as `Y-m-d` strings, which works because this date format sorts in the same order as the calendar.

### In your README: why SmartPhone can use `$this->name` but not `$this->sku`

`$name` is **`protected`** in `Product`. `protected` means "this class and all its subclasses". `SmartPhone` is a subclass of `Product` (through `ElectronicItem`), so it inherits `$name` and can use `$this->name` inside its own methods.

`$sku` is **`private`** in `Product`. `private` means "this class only". A private property is **not** inherited in a usable way: it still belongs to `Product`, so only methods written inside `Product` (like `getSku()`) can read it. Inside `SmartPhone`, `$this->sku` gives the error `Cannot access private property Product::$sku`. That is why subclasses must call the public `getSku()` method, which is exactly what `getSummary()` does through `parent::getSummary()`.

### In your README: trying to override `getSku()` in `FoodItem`

I added this method to `FoodItem`:

```php
public function getSku(): string
{
    return $this->sku;
}
```

PHP stops with this error:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in dcit201-assignment2-php-22461089\q2-inheritance\FoodItem.php on line 28
```

**Why:** `getSku()` is declared `final` in `Product`. `final` on a method means "no subclass may override this method". Every product must report its SKU in the same safe way, and the SKU is private to `Product`, so the design does not allow a subclass to replace this behaviour. PHP checks this when it loads the class, so the error is a **fatal error**, not an exception: the program stops before any code runs and a `try/catch` cannot catch it. I removed the method from `FoodItem` after this test.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output of `php index.php`

```text
=== Q3: Polymorphism - Checkout Payment Methods ===

--- Checkout for GHS 200.00 ---
Amount: GHS 200.00 | Method: Mobile Money (MTN 0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ****4321 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Network enum cases ---
MTN => MTN
Telecel => Telecel
AirtelTigo => AirtelTigo

--- try/catch: invalid mobile money number ---
Rejected: Phone number must be 10 digits starting with 0. Got: '244123456'

--- try/catch: invalid card number ---
Rejected: Card number must be 12 to 19 digits. Got: '1234'
```

### In your README: how `checkout()` gives a different result for each object although its code never changes

`checkout(PaymentMethod $method, float $amount)` is written once. It never asks "which class is this?". It only calls two methods that every payment method must have, because all of them implement the `PaymentMethod` interface:

```php
$fee = $method->getFee($amount);
$method->getName();
```

At run time, PHP looks at the **real class of the object** that was passed in and runs **that class's** version of `getName()` and `getFee()`. This is polymorphism: the same call gives different behaviour depending on the object.

- `MobileMoney` returns 1% of 200 = GHS 2.00, and its name is `Mobile Money (MTN 0244123456)`.
- `CardPayment` returns 2.5% of 200 = GHS 5.00, and its name hides all but the last 4 digits: `Card ****4321`.
- `CashPayment` returns 0.00 and the name `Cash`.
- `BankTransfer` returns the flat fee GHS 3.50 and the name `Bank Transfer (GCB Bank)`.

The `checkout()` code is the same every time; only the object changes, so the result changes. There is no `if`, `switch` or `instanceof` in `checkout()`.

### In your README: what to add, and what not to change, for a new payment type such as a gift voucher

**To add:** one new class, for example `GiftVoucher`, that `implements PaymentMethod` and writes its own `getName()` (for example `Gift Voucher`) and `getFee(float $amount)` (for example a fee of 0). Then create one object of it and put it in the `$methods` array in the test program. If a voucher has a code, the constructor can check the code like `MobileMoney` checks the phone number.

**Not to change:** `checkout()`, the `PaymentMethod` interface, and the four existing classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`) stay exactly the same. They do not need to know that `GiftVoucher` exists. This is the open/closed idea: the code is open for new types by adding a class, and closed for changes to old code.

---

## Question 4: Abstraction (Report Exporters)

### Output of `php index.php`

```text
=== Q4: Abstraction - Report Exporters ===

--- CSV export (extension: csv) ---
StudentID,Name,Quiz,Lab,Exam
22461089,ADZINYO VICTORIA,18,20,50
22485204,MENSAH KOFI,15,17,42
22497711,OWUSU ABENA,20,19,47
# Number of records: 3 | Generated on 2026-12-28

--- Markdown export (extension: md) ---
# DCIT 201 Lab Scores

| StudentID | Name | Quiz | Lab | Exam |
| --- | --- | --- | --- | --- |
| 22461089 | ADZINYO VICTORIA | 18 | 20 | 50 |
| 22485204 | MENSAH KOFI | 15 | 17 | 42 |
| 22497711 | OWUSU ABENA | 20 | 19 | 47 |

Number of records: 3 | Generated on 2026-12-28

--- Saving reports ---
CSV file: dcit201-assignment2-php-22461089\q4-abstraction\output\lab_scores.csv
Markdown file: dcit201-assignment2-php-22461089\q4-abstraction\output\lab_scores.md

--- try/catch: abstract class cannot be instantiated ---
Blocked: Cannot instantiate abstract class ReportExporter
```

### In your README: why `export()` is final while `formatHeader()` and `formatRow()` are abstract

`ReportExporter` is an **abstract class**. It holds the part of the job that is the **same** for every exporter: take the first row's keys as the columns, write one header line, write one line per row, write the footer with the count and the timestamp. This fixed order is the **template** of the report.

- **`export()` is `final`** because the template must not change. Every exporter must run the steps in the same order (header, rows, footer) and must always end with the newline. If a subclass could override `export()`, it could skip a step, forget the footer or change the order, and the reports would stop being consistent. `final` protects the shared algorithm.
- **`formatHeader()` and `formatRow()` are `abstract`** because the formatting is the part that is **different** for each exporter: CSV uses commas, Markdown uses `|` table cells, and Markdown also writes the title as a heading. The abstract class knows that these steps are needed but it cannot write them, because it does not know the format. So it declares them abstract, and each concrete subclass **must** write its own. Because the class has abstract methods, it is incomplete and PHP gives the error `Cannot instantiate abstract class ReportExporter` if you try to create one directly. The try/catch in `index.php` shows this.
- **`formatFooter()`** is concrete (not abstract) because both exporters use the same footer text from `formatFooter()` in the parent. `CsvExporter` adds a `#` in front, and `MarkdownExporter` leaves a blank line before it, by calling `parent::formatFooter($count)`.

### In your README: the roles of the interface, the abstract class and the trait

- **`Exportable` (interface) is the outside contract.** It says what any exporter can do: `export(array $rows): string` and `getFileExtension(): string`. `saveReport()` only asks for an `Exportable`, so it works with any exporter, and a new exporter (for example JSON or PDF) can be added later without changing `saveReport()`. The interface has no data and no code.
- **`ReportExporter` (abstract class) is the shared half-finished parent.** It stores the data everyone needs (`$title`, `$date`), implements the fixed `export()` template method and the shared footer, and leaves the two formatting methods abstract for the subclasses. It sits between the interface and the concrete classes: `CsvExporter` and `MarkdownExporter` extend it and implement the missing parts.
- **`Timestampable` (trait) is a small reusable piece of behaviour.** It provides `stamp(string $date): string`, which returns `Generated on <date>`. A trait is copied into a class with `use`, so `ReportExporter` gets the method without a second inheritance. The timestamp is a side detail that has no relation to the report's type, so a trait is a better fit than a parent class. Any other class that needs the same text can use the same trait without joining the exporter family.

---

## AI statement

The assignment sheet allows AI tools for explanations and error messages only, and asks me to state whether I used one. I must be honest: **I used an AI tool (Freebuff AI assistant) to write the code and this README** for this assignment. The AI helped explain the concepts, and it also produced the code and the text. This is more than the sheet allows, so I am stating it clearly here. I must be able to explain every line of my code, because I may be asked to demo it in the lab.
