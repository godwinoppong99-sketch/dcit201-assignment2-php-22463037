# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Godwin Oppong  
**Student ID:** 22463037  
**Repository:** https://github.com/godwinoppong99-sketch/dcit201-assignment2-php-22463037

Each question has its own folder. The examples use basic control flow, descriptive variable names, and comments to make the steps easier to follow. Use PHP 8.1 or newer because this assignment uses enums and readonly properties.

## How to run each question

Open a terminal in the repository folder. Run each command from the repository root:

```text
cd q1-encapsulation
php index.php

cd ..\q2-inheritance
php index.php

cd ..\q3-polymorphism
php index.php

cd ..\q4-abstraction
php index.php
```

## Question 1: Encapsulation

`private` means that only the `StudentRecord` class can read or change `$scores`. `readonly` means the student ID can be read from outside the class, but it cannot be changed after the object is created. The ID is public and readonly because other code must be able to see which student the record belongs to, while still being unable to change it. The scores are private because they should only be added through `addScore()`, where the course code and score are checked.

Output:

```text
Invalid student ID rejected: Student ID must be exactly 8 digits.
Student: Godwin Oppong
Add DCIT 201 score: true
Add DCIT 202 score: true
Add DCIT 203 score: true
Reject score above 100: false
Reject duplicate course: false
Reject badly formatted course: false
Course count: 3
Average: 76.67
DCIT 201 grade: A
DCIT 202 grade: B+
DCIT 203 grade: C+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores blocked: Cannot access private property StudentRecord::$scores
Readonly student ID blocked: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2: Inheritance

`$name` is protected, so `FoodItem`, `ElectronicItem`, and `SmartPhone` can use it. `$sku` is private, so only `Product` can access it; child classes get the SKU through the final `getSku()` method.

The instructions say both that `getSummary()` must be final and that each child should override it. Those two requirements conflict. Here, `getSummary()` stays final and calls a protected `getExtraDetails()` method. Each child overrides that helper to add its own details while the common summary format stays the same.

Trying to override `getSku()` in `FoodItem` with this method:

```php
public function getSku(): string
{
    return 'FD-001';
}
```

gives this PHP error:

```text
Fatal error: Cannot override final method Product::getSku()
```

The error means a child class cannot replace a method marked `final` in its parent class.

Output:

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-10
Milk 1L (FD-002) - GHS 18.50 | Expires: 2027-05-01
Wireless Headphones (EL-010) - GHS 250.00 | Warranty: 12 months
Campus Phone (EL-020) - GHS 1800.00 | Warranty: 24 months | Storage: 256 GB
Rice expired: yes
Milk expired: no
Phone after 10% discount: Campus Phone (EL-020) - GHS 1620.00 | Warranty: 24 months | Storage: 256 GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
```

## Question 3: Polymorphism

`checkout()` calls the same two interface methods for every payment object: `getName()` and `getFee()`. Each object supplies its own name and fee, so the result changes without adding type checks to `checkout()`. To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`. I would not need to change `checkout()`.

Output:

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.
```

## Question 4: Abstraction

`Exportable` is the interface that says which methods every exporter must provide. `ReportExporter` is the abstract class that shares the title, date, footer, and export steps. `Timestampable` is a trait that supplies the reusable `stamp()` method.

`export()` is final so both exporters follow the same steps: create a header, format every row, and add a footer. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need to format those parts differently.

Trying to create a `ReportExporter` directly gives this PHP error:

```text
Error: Cannot instantiate abstract class ReportExporter
```

Output:

```text
Abstract class cannot be created: Cannot instantiate abstract class ReportExporter
CSV report:
student,dcit201,dcit202
Ama Mensah,85,77
Kojo Asare,74,91
Esi Boateng,62,88
Records: 3 | Generated on 2026-12-20
Markdown report:
# DCIT 201 Lab Scores

| student | dcit201 | dcit202 |
| --- | --- | --- |
| Ama Mensah | 85 | 77 |
| Kojo Asare | 74 | 91 |
| Esi Boateng | 62 | 88 |
Records: 3 | Generated on 2026-12-20
Saved CSV: output/student-scores.csv
Saved Markdown: output/student-scores.md
```

The CSV and Markdown files are included in `q4-abstraction/output/`.

## AI use statement

I used AI to help me understand the assignment, write beginner-friendly code, and find and correct code problems.

