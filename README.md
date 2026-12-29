# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Student name:** Adjei Damien Ntiamoah  
**Student ID:** 22465189  
**GitHub username:** Cediborn  
**Repository:** https://github.com/Cediborn/dcit201-assignment2-php-22465189

## Project structure

- `q1-encapsulation/index.php` – Student academic record
- `q2-inheritance/index.php` – Campus shop products
- `q3-polymorphism/index.php` – Checkout payment methods
- `q4-abstraction/index.php` – CSV and Markdown report exporters
- `q4-abstraction/output/` – Generated report files

## Requirements

PHP 8.1 or later is required because the project uses enums, readonly properties and constructor property promotion.

## How to run

Open a terminal in the relevant question folder and run:

```bash
php index.php
```

For example:

```bash
cd q1-encapsulation
php index.php
```

Repeat with `q2-inheritance`, `q3-polymorphism` and `q4-abstraction`.

## Question 1 – Encapsulation

### Output

```text
=== STUDENT ACADEMIC RECORD ===
Student: Adjei Damien Ntiamoah
Student ID: 22465189

Adding scores:
true - DCIT 201
true - MATH 121
true - STAT 111

Rejected entries:
false - score above 100
false - duplicate course
false - badly formatted course code

Course count: 3
Average: 76.33
DCIT 201 grade: A
MATH 121 grade: B+
STAT 111 grade: C+
Unknown course grade: N/A

Exception demonstrations:
Empty name rejected: Name cannot be empty.
Private scores access denied: ...
Readonly student ID cannot be changed: ...
```

The exact PHP wording after the final three labels may vary by PHP version.

### In your README

A `private` property can only be accessed from within the class that declares it. This protects the internal scores array from direct changes and ensures that scores are added through the validation in `addScore()`.

A `readonly` property can be assigned once during object construction and cannot subsequently be changed. The student ID is public so code outside the class can read it, but it is readonly to prevent reassignment. The scores array is private because it should not be directly read or modified from outside; its contents are controlled through methods such as `addScore()` and `getScore()`.

## Question 2 – Inheritance

### Output

```text
=== CAMPUS SHOP PRODUCTS ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-12-01
Milk 1L (FD-002) - GHS 18.50 | Expires: 2027-06-30
Bluetooth Speaker (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy (EL-002) - GHS 3500.00 | Warranty: 24 months | Storage: 256GB

Food expiry checks (today: 2026-12-29):
Jasmine Rice expired: Yes
Milk expired: No

Applying 10% discount to phone:
Samsung Galaxy (EL-002) - GHS 3150.00 | Warranty: 24 months | Storage: 256GB

Inheritance checks:
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
```

### In your README

`SmartPhone` can access `$this->name` because `name` is protected in `Product`. A protected property is accessible inside the class and its subclasses. It cannot directly access `$this->sku` because `sku` is private, meaning it is accessible only inside `Product`. A subclass can obtain the SKU through the public `getSku()` method.

`getSku()` is declared `final`, so a child class cannot override it. The following attempted override is invalid:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return "replacement";
    }
}
```

PHP reports a fatal error similar to:

```text
Cannot override final method Product::getSku()
```

The exact wording can vary slightly by PHP version. The `final` keyword protects the original SKU-access method from being replaced by subclasses.

## Question 3 – Polymorphism

### Output

```text
=== CHECKOUT PAYMENT METHODS ===
MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ending 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

### In your README

The `checkout()` function accepts any object implementing `PaymentMethod`. It calls `getName()` and `getFee()` on that object. Each payment class supplies its own implementation, so the same checkout function produces different names and fees without checking the object's class. This is polymorphism: one common interface, with different behaviour supplied by the implementing objects.

To support a gift voucher, I would add a `GiftVoucherPayment` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I would add an instance to the payments array. The existing `checkout()` function would not need to change.

## Question 4 – Abstraction

### Output

```text
=== REPORT EXPORTERS ===

CSV REPORT:
"Student","DCIT 201","MATH 121"
"Ama Mensah","85","78"
"Kojo Asare","72","81"
"Esi Owusu","90","88"
Records: 3 | Generated on 2026-12-29

MARKDOWN REPORT:
# Student Scores
| Student | DCIT 201 | MATH 121 |
| --- | --- | --- |
| Ama Mensah | 85 | 78 |
| Kojo Asare | 72 | 81 |
| Esi Owusu | 90 | 88 |
Records: 3 | Generated on 2026-12-29
```

The program also prints the paths of the saved CSV and Markdown files. The files are saved in `q4-abstraction/output/`.

### In your README

`export()` is final because it defines the common sequence of exporting a report: create the header, format each row, and add the footer. Making it final prevents subclasses from changing that sequence and keeps the overall export process consistent.

`formatHeader()` and `formatRow()` are abstract because different formats need different representations. A CSV exporter uses comma-separated values, while a Markdown exporter uses headings and table syntax. Each concrete exporter must implement those formatting details.

The interface `Exportable` defines the public contract: an exporter must provide `export()` and `getFileExtension()`. The abstract class `ReportExporter` provides shared state and the common export algorithm, while requiring subclasses to supply format-specific methods. The `Timestampable` trait provides reusable timestamp functionality that can be included in a class without requiring inheritance from another parent class.

## AI tool declaration

AI assistance was used to explain PHP concepts and error messages, help interpret the assignment requirements, and support debugging and understanding of object-oriented programming principles. The code should be reviewed and understood by the student, who is responsible for explaining the implementation during any demonstration.

## Git commit history

The repository should contain at least five meaningful commits. Example commit messages:

1. `Q1: implement StudentRecord encapsulation`
2. `Q2: implement product inheritance hierarchy`
3. `Q3: implement polymorphic payment methods`
4. `Q4: implement report exporters`
5. `Docs: add README and project instructions`
