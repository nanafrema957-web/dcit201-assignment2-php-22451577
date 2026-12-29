# DCIT 201 – Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** Nana Abena Frema Agyemang  
**Student ID:** 22451577  
**Course:** DCIT 201 – Programming I  
**Semester:** First Semester, 2026/2027 Academic Year

**GitHub Repository:**  
https://github.com/nanafrema957-web/dcit201-assignment2-php-22451577

## Project Description

This assignment demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is organised into its own folder and includes PHP classes and an `index.php` file for testing the required functionality.

## Repository Structure

```text
dcit201-assignment2-php-22451577/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── index.php
│   └── output/
│
└── README.md
```

## Requirements

- PHP installed on the computer.
- A command-line terminal such as PowerShell.
- PHP version supporting enums, readonly properties and the other language features used in the assignment.

## How to Run the Programs

Open PowerShell in the main repository folder.

### Question 1: Encapsulation

```powershell
cd q1-encapsulation
C:\php\php.exe index.php
```

### Question 2: Inheritance

```powershell
cd q2-inheritance
C:\php\php.exe index.php
```

### Question 3: Polymorphism

```powershell
cd q3-polymorphism
C:\php\php.exe index.php
```

### Question 4: Abstraction

```powershell
cd q4-abstraction
C:\php\php.exe index.php
```

## Test Outputs

### Question 1: Encapsulation

**Concept demonstrated:** Protecting student academic records using private properties, readonly properties and controlled access methods.

**Program output:**

```text
STUDENT RECORD TEST

Student Name: Nana Abena Frema Agyemang
Student ID: 22451577

Updated Name: Nana Frema Agyemang

Adding DCIT 201: true
Adding DCIT 202: true
Adding MATH 201: true
Adding STAT 201: true

Adding score above 100: false
Adding duplicate course: false
Adding badly formatted course code: false

RESULTS
DCIT 201 Score: 85
DCIT 201 Grade: A
DCIT 202 Grade: B+
MATH 201 Grade: C
STAT 201 Grade: F
Missing Course Grade: N/A
Number of Courses: 4
Average Score: 66.50

===== ENCAPSULATION TESTS =====
Empty name rejected: Name cannot be empty.
array(4) {
  ["DCIT 201"]=>
  float(85)
  ["DCIT 202"]=>
  float(76)
  ["MATH 201"]=>
  float(63)
  ["STAT 201"]=>
  float(42)
}
Readonly student ID protected: Cannot change student ID.

TEST COMPLETE
```

### Question 2: Inheritance

**Concept demonstrated:** Code reuse through inheritance, parent and child classes, method overriding and protected properties.

**Program output:**

```text
CAMPUS SHOP PRODUCT TEST

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-12-01
Breakfast Cereal (FD-002) - GHS 65.00 | Expiry Date: 2027-06-30
Wireless Headphones (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy (PH-001) - GHS 2,500.00 | Warranty: 24 months | Storage: 256 GB

FOOD EXPIRY CHECK
Jasmine Rice expired: true
Breakfast Cereal expired: false

SMARTPHONE DISCOUNT
After 10% discount:
Samsung Galaxy (PH-001) - GHS 2,250.00 | Warranty: 24 months | Storage: 256 GB

INHERITANCE TEST
Is SmartPhone a Product? true
Is SmartPhone an ElectronicItem? true
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product

TEST COMPLETE
```

### Question 3: Polymorphism

**Concept demonstrated:** Using a common interface to process different payment methods through the same checkout function.

**Program output:**

```text
CHECKOUT PAYMENT TEST

Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50


Total Fees: GHS 10.50

INVALID PHONE NUMBER TEST
Error caught: Phone number must be 10 digits starting with 0.
```

### Question 4: Abstraction

**Concept demonstrated:** Using interfaces, abstract classes and traits to create different report exporters with shared functionality.

**Program output:**

```text
===== REPORT EXPORTER TEST =====

===== CSV REPORT =====
Name,Student ID,Score
"Ama","1001","85"
"Kwame","1002","78"
"Abena","1003","92"

Number of records: 3
Generated on 2026-12-29
===== MARKDOWN REPORT =====
# Student Lab Scores

| Name | Student ID | Score |
| --- | --- | --- |
| Ama | 1001 | 85 |
| Kwame | 1002 | 78 |
| Abena | 1003 | 92 |

Number of records: 3
Generated on 2026-12-29

===== SAVED REPORTS =====
CSV saved to: C:\Users\nanaf\PhpstormProjects\dcit201-assignment2-php-22451577\q4-abstraction/output/student_scores.csv
Markdown saved to: C:\Users\nanaf\PhpstormProjects\dcit201-assignment2-php-22451577\q4-abstraction/output/student_scores.md

===== ABSTRACT CLASS TEST =====
Error caught: Cannot instantiate an abstract class.
```

## Answers to the README Questions

### Question 1: Encapsulation

**Difference between private and readonly:**

Private controls the visibility of a property, meaning it can only be accessed within the class where it is declared. Readonly means a property can only be assigned once after initialisation and cannot be changed afterwards.

The `$studentId` property is public readonly because it needs to be accessible outside the class but must not be changed after the student record is created. The `$scores` property is private to prevent direct external modification and ensure scores are added through methods that validate them.

### Question 2: Inheritance

**Why can SmartPhone access `$this->name` but not `$this->sku`?**

The `$name` property is protected, so it can be accessed by the parent class and its child classes. The `$sku` property is private, meaning it can only be accessed directly inside the Product class where it was declared.

**Overriding getSku():**

[Paste the actual error message produced when attempting to override the final getSku() method.]

The error occurs because `getSku()` is declared final in the Product class. A final method cannot be overridden by a child class. This prevents subclasses from changing the implementation of that method.

### Question 3: Polymorphism

**How does checkout() produce different results for each payment object?**

The checkout() function accepts objects that implement the PaymentMethod interface. Each payment class provides its own implementation of getName() and getFee(). Through polymorphism, the same checkout() function can work with different payment objects and obtain their individual names and fees without checking their specific classes.

To support a new payment type such as a gift voucher, I would add a new class that implements PaymentMethod and defines its required methods. The existing checkout() function would not need to be changed.

### Question 4: Abstraction

**Why is export() final while formatHeader() and formatRow() are abstract?**

The export() method is final to ensure that all exporters follow the same overall export process. The formatHeader() and formatRow() methods are abstract because different exporters need to provide their own formatting implementations.

**Comparison of the interface, abstract class and trait:**

- **Interface:** Defines the methods that implementing classes must provide.
- **Abstract class:** Provides shared properties and methods while requiring child classes to implement specific abstract methods.
- **Trait:** Allows reusable methods to be shared across classes without requiring inheritance.

## AI Tool Usage Declaration

AI tools were used to explain PHP concepts, clarify error messages and assist with understanding the assignment requirements. The code was reviewed and tested as part of my own work.

## Conclusion

This assignment demonstrates my understanding of the four fundamental Object-Oriented Programming principles in PHP. It also demonstrates the use of classes, objects, interfaces, inheritance, encapsulation, abstraction, polymorphism and exception handling.