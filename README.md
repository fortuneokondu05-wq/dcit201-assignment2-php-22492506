# DCIT 201 - Assignment 2 (PHP)

Name: Okondu Fortune Chibuikem
Student ID: 22492506
Repository: https://github.com/fortuneokondu05-wq/dcit201-assignment2-php-22492506

## How to run

You need PHP 8.1 or newer installed. From the main folder, open a terminal and run each question like this:

bash
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php


## Outputs

### Question 1
text
=== Question 1: Student Academic Record ===
Student: Okondu Fortune Chibuikem (ID: 22492506)

Add DCIT 201 (84): true
Add DCIT 203 (76): true
Add MATH 223 (68): true
Add DCIT 205 (105 - above 100): false
Add DCIT 201 (90 - duplicate): false
Add dcit209 (70 - bad format): false

Courses added: 3
Average score: 76
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C+
Grade for STAT 221 (not added): N/A

Empty name caught: Name cannot be empty.
Private $scores blocked: Cannot access private property StudentRecord::$scores
Readonly $studentId blocked: Cannot modify readonly property StudentRecord::$studentId


### Question 2
text
=== Question 2: Campus Shop Products ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-11-15
Electric Kettle (EL-101) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 3500.00 | Warranty: 24 months | Storage: 128GB

Is rice expired (today 2026-12-27)? No
Is milk expired (today 2026-12-27)? Yes

Phone after 10% discount:
Samsung Galaxy A55 (SP-201) - GHS 3150.00 | Warranty: 24 months | Storage: 128GB

phone instanceof SmartPhone: true
phone instanceof ElectronicItem: true
phone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


### Question 3
text
=== Question 3: Checkout Payment Methods ===
Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 9012 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid MoMo number caught: Phone number must be 10 digits starting with 0.


### Question 4
text
=== Question 4: Report Exporters ===

--- CSV Export ---
StudentID,Name,Course,Score
22492506,Okondu Fortune Chibuikem,DCIT 201,84
22491122,Ama Mensah,DCIT 201,78
22493344,Kojo Boateng,DCIT 201,91
Total records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| StudentID | Name | Course | Score |
| --- | --- | --- | --- |
| 22492506 | Okondu Fortune Chibuikem | DCIT 201 | 84 |
| 22491122 | Ama Mensah | DCIT 201 | 78 |
| 22493344 | Kojo Boateng | DCIT 201 | 91 |

Total records: 3 | Generated on 2026-12-28

Saved CSV to: output/scores.csv
Saved Markdown to: output/scores.md

Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter


## Questions

### Q1
private controls who can see a property. Only code inside the class can access it, so nothing outside can read or change it directly. readonly controls whether a property can be changed after it is set once in the constructor.

$studentId is public readonly because other parts of the program should be able to read a student's ID easily, just not change it later. $scores is private because scores have to be checked first (valid course code, between 0 and 100, and no duplicates), so they should only go through addScore().

### Q2
SmartPhone can use $this->name because $name is protected in Product, which means child classes like ElectronicItem and SmartPhone can access it. It cannot use $this->sku because $sku is private to Product, so child classes have to use getSku() instead.

When I tried overriding getSku() inside FoodItem, PHP gave this error:
text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php

Because getSku() is marked final in Product, no subclass is allowed to override or change how it works.

### Q3
checkout() takes a PaymentMethod parameter, so it does not care which exact class it gets. It just calls getName() and getFee() on whatever object is passed in, and PHP runs the version defined in that class. That is why the output changes for each payment method even though checkout() itself never changes.

To add a gift voucher later, I would only need to create a new GiftVoucher class that implements PaymentMethod with its own getName() and getFee(). I would not need to touch PaymentMethod, checkout(), or any of the existing payment classes.

### Q4
export() is final so every report follows the same order: header first, then the rows, then the footer. Subclasses are not allowed to break that structure. formatHeader() and formatRow() are abstract because CSV and Markdown format those lines differently, so each subclass has to write its own version.

In this solution:
- The interface (Exportable) sets the rules for what an exporter must have (export() and getFileExtension()), so saveReport() can accept any exporter.
- The abstract class (ReportExporter) holds the shared title and date, handles the main export() flow, and provides the default footer.
- The trait (Timestampable) just provides the stamp() method so timestamp formatting can be reused without needing another parent class.

## AI usage

I used Gemini to help me understand the OOP concepts, structure my PHP files step by step, and double-check my code and README answers. I created, saved, and ran all the files myself in VS Code.