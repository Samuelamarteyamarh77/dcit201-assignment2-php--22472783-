# DCIT 201 Assignment 2
Samuel Amartey-Amarh 22472783
https://github.com/Samuelamarteyamarh77/dcit201-assignment2-php--22472783-
## Question 1: Encapsulation
Run: `cd q1-encapsulation` then `php index.php`

### Output
```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 12345678
Student Name: Samuel

ADDING SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

AVERAGE: 73.67
COURSE COUNT: 3

GRADES
DCIT 201: A
DCIT 203: B
DCIT 205: C
DCIT 209: N/A

TESTING EMPTY NAME
Error: Name cannot be empty.

TESTING PRIVATE SCORES
Cannot access private scores.

TESTING READONLY STUDENT ID
Cannot change readonly student ID.
```

### Answer
A private property can only be accessed directly inside its class, while a readonly property cannot be changed after initialization.

The studentId is public readonly so it can be viewed but not changed. The scores property is private to prevent direct access and ensure scores are added through the addScore() method.

## Question 2: Inheritance
Run: `cd q2-inheritance` then `php index.php`

### Output
CAMPUS SHOP PRODUCTS
--------------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-10
Milk Powder (FD-002) - GHS 80.00 | Expiry Date: 2027-06-15
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Phone (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256GB

EXPIRY CHECK
bool(true)
bool(false)

PHONE AFTER 10% DISCOUNT
Samsung Phone (SP-001) - GHS 2,700.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE CHECK
bool(true)
Parent class of SmartPhone: ElectronicItem

### Answer

**1. Why can SmartPhone use $this->name but not $this->sku?**

The name property is protected, so child classes can access it. The sku property is private, meaning it can only be accessed directly inside the Product class.

**2. What happens when you try to override getSku() in FoodItem?**

PHP produces a fatal error because getSku() is declared final in Product. A final method cannot be overridden by a child class.

## Question 3: Polymorphism
Run: `cd q3-polymorphism` then `php index.php`

### Output
CHECKOUT PAYMENT METHODS
------------------------
Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
------------------------
Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
------------------------
Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
------------------------
TOTAL FEES: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER
Error: Invalid mobile money number.

### Answer

**1. How does checkout() produce different results for each object?**

Each payment class implements the PaymentMethod interface but calculates its fee differently. The checkout() function calls the same methods, and each object provides its own result. This is polymorphism.

**2. How would you add a gift voucher payment method?**

I would create a new GiftVoucher class that implements the PaymentMethod interface and defines getName() and getFee(). I would not need to change the existing checkout() function or the other payment classes.

## Question 4: Abstraction
Run: `cd q4-abstraction` then `php index.php`

### Output
CSV REPORT
----------
Name,Course,Score
Samuel,DCIT 201,85
John,DCIT 203,72
Mary,DCIT 205,90
Records: 3
Generated on 2026-12-29

MARKDOWN REPORT
---------------
# Student Lab Scores
| Name | Course | Score |
| --- | --- | --- |
| Samuel | DCIT 201 | 85 |
| John | DCIT 203 | 72 |
| Mary | DCIT 205 | 90 |
Records: 3
Generated on 2026-12-29

SAVING REPORTS
output/student_scores.csv
output/student_scores.md

TESTING ABSTRACT CLASS
Error: Cannot create an object from an abstract class.

### Answer

**1. Why is export() final while formatHeader() and formatRow() are abstract?**

The export() method is final to ensure that all exporters follow the same export process. The formatHeader() and formatRow() methods are abstract because each exporter needs its own formatting.

**2. Compare the interface, abstract class and trait.**

The interface defines the methods every exporter must have. The abstract class provides shared properties and methods for the exporters. The trait provides a reusable timestamp method.

## AI use
I used claude to understand the assignment requirements, learn PHP concepts and troubleshoot errors.